<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Listing;
use App\Models\GameItem;
use App\Models\Notification;
use App\Models\SellerProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(): View
    {
        $cart = Cart::with(['listings.game'])
            ->where('user_id', Auth::user()->user_id)
            ->first();

        return view('pages.checkout', compact('cart'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'payment_method' => ['required', 'in:Credit Card,MBWay,PayPal'],
        ]);

        $user = Auth::user();
        $cart = Cart::with(['listings' => function ($query) {
            $query->select('listing.listing_id', 'listing.status', 'listing.price', 'listing.discount_percent', 'listing.game_id', 'listing.seller_id');
        }, 'listings.game'])->where('user_id', $user->user_id)->first();

        if (!$cart || $cart->listings->isEmpty()) {
            return redirect()->route('cart.index')->withErrors([
                'cart' => 'Your cart is empty.',
            ]);
        }

        $unavailable = $cart->listings->filter(fn ($listing) => $listing->status !== 'Ongoing');

        if ($unavailable->isNotEmpty()) {
            $titles = $unavailable->map(fn ($listing) => optional($listing->game)->title ?? 'Listing #' . $listing->listing_id)->join(', ');

            return redirect()->route('cart.index')->withErrors([
                'cart' => 'Some listings are no longer available: ' . $titles,
            ]);
        }

        $sellerProfile = $user->sellerProfile;
        if ($sellerProfile) {
            $ownListings = $cart->listings->filter(fn ($listing) => $listing->seller_id === $sellerProfile->seller_id);
            if ($ownListings->isNotEmpty()) {
                $titles = $ownListings->map(fn ($listing) => optional($listing->game)->title ?? 'Listing #' . $listing->listing_id)->join(', ');
                return redirect()->route('cart.index')->withErrors([
                    'cart' => 'You cannot buy your own listings: ' . $titles,
                ]);
            }
        }

        $outOfStock = $cart->listings->filter(function ($listing) {
            return !GameItem::where('listing_id', $listing->listing_id)->exists();
        });

        if ($outOfStock->isNotEmpty()) {
            $titles = $outOfStock->map(fn ($listing) => optional($listing->game)->title ?? 'Listing #' . $listing->listing_id)->join(', ');

            return redirect()->route('cart.index')->withErrors([
                'checkout' => 'No keys available for: ' . $titles,
            ]);
        }

        $total = $cart->listings->sum(fn ($listing) => $listing->effective_price);

        DB::beginTransaction();

        try {
            $now = now();
            $dbNow = DB::raw('NOW()');

            // Create order
            $order = Order::create([
                'status'      => 'Pending',
                'created_at'  => $dbNow,
                'updated_at'  => $dbNow,
                'total_price' => $total,
                'user_id'     => $user->user_id,
            ]);

            // Create order_listing entries
            foreach ($cart->listings as $listing) {
                DB::table('order_listing')->insert([
                    'order_id'         => $order->order_id,
                    'listing_id'       => $listing->listing_id,
                    'price_at_purchase'=> $listing->effective_price,
                ]);
            }

            // Create payment with Completed status
            Payment::create([
                'date'           => $dbNow,
                'payment_method' => $request->input('payment_method'),
                'payment_status' => 'Completed',
                'order_id'       => $order->order_id,
            ]);
            // Triggers will:
            // - validate order (stock, status)
            // - transfer game_item ownership
            // - set orders.status = 'Completed'

            // Ensure listings that lost all stock are closed and removed from other carts.
            $closedListings = [];

            foreach ($cart->listings as $listing) {
                $hasStock = GameItem::where('listing_id', $listing->listing_id)->exists();

                if (!$hasStock) {
                    Listing::where('listing_id', $listing->listing_id)
                        ->update([
                            'status' => 'Closed',
                            'updated_at' => DB::raw('NOW()'),
                        ]);

                    $closedListings[] = $listing->listing_id;
                }
            }

            if (!empty($closedListings)) {
                $affectedCarts = DB::table('cart_listing')
                    ->whereIn('listing_id', $closedListings)
                    ->pluck('cart_id')
                    ->unique()
                    ->all();

                DB::table('cart_listing')
                    ->whereIn('listing_id', $closedListings)
                    ->delete();

                foreach ($affectedCarts as $cartId) {
                    $newTotal = DB::table('cart_listing')
                        ->join('listing', 'listing.listing_id', '=', 'cart_listing.listing_id')
                        ->where('cart_listing.cart_id', $cartId)
                        ->sum(DB::raw('listing.price * (1 - listing.discount_percent / 100.0)'));

                    DB::table('cart')
                        ->where('cart_id', $cartId)
                        ->update([
                            'total_value' => $newTotal,
                            'updated_at' => DB::raw('NOW()'),
                        ]);
                }
            }

            // Clear cart
            DB::table('cart_listing')
                ->where('cart_id', $cart->cart_id)
                ->delete();

            $cart->total_value = 0;
            $cart->updated_at = $now;
            $cart->save();

            DB::commit();

            // Persist purchase notification to the notifications table
            Notification::create([
                'message' => 'Order #' . $order->order_id . ' is completed. Keys are available in My Keys.',
                'type'    => 'PaymentStatus',
                'date'    => now(),
                'read'    => false,
                'user_id' => $user->user_id,
            ]);

            // Notify each seller involved in the order
            $listingsBySeller = $cart->listings->groupBy('seller_id');
            foreach ($listingsBySeller as $sellerId => $listings) {
                if (empty($sellerId)) {
                    continue;
                }
                $sellerProfile = SellerProfile::find($sellerId);
                if (!$sellerProfile || !$sellerProfile->user_id) {
                    continue;
                }

                $titleList = $listings->map(fn ($listing) => optional($listing->game)->title)->filter()->unique();
                $titlePreview = $titleList->take(3)->join(', ');
                $titleSuffix = $titleList->count() > 3 ? ', ...' : '';
                $gameNames = $titleList->isNotEmpty() ? ' (' . $titlePreview . $titleSuffix . ')' : '';

                Notification::create([
                    'message' => 'You sold ' . $listings->count() . ' game' . ($listings->count() > 1 ? 's' : '') . ' in order #' . $order->order_id . $gameNames,
                    'type'    => 'ListingStatus',
                    'date'    => now(),
                    'read'    => false,
                    'user_id' => $sellerProfile->user_id,
                ]);
            }

            return redirect()->route('orders.show', $order->order_id)
                ->with('status', 'Purchase completed! Your keys are now available.');
        } catch (\Throwable $e) {
            DB::rollBack();
            $message = $e->getMessage();
            if (str_contains($message, 'out of stock') || str_contains($message, 'No keys available')) {
                $message = 'No keys available for one of the listings in your cart.';
            }

            return redirect()->route('cart.index')->withErrors([
                'checkout' => $message,
            ]);
        }
    }
}
