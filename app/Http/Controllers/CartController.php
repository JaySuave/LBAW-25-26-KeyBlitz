<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Listing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CartController extends Controller
{
    protected function getOrCreateCart(): Cart
    {
        $userId = Auth::user()->user_id;

        return Cart::firstOrCreate(
            ['user_id' => $userId],
            ['total_value' => 0, 'updated_at' => now()]
        );
    }

    public function index(): View
    {
        $cart = Cart::with(['listings.game'])
            ->where('user_id', Auth::user()->user_id)
            ->first();

        return view('pages.cart', compact('cart'));
    }

    public function add(Listing $listing, Request $request): RedirectResponse
    {
        $cart = $this->getOrCreateCart();

        $sellerProfile = Auth::user()->sellerProfile;
        if ($sellerProfile && $listing->seller_id === $sellerProfile->seller_id) {
            return back()->withErrors([
                'cart' => 'You cannot add your own listing to the cart.',
            ]);
        }

        try {
            // let DB trigger validate listing status & self-dealing
            $cart->listings()->syncWithoutDetaching([$listing->listing_id]);

            // recalc total_value
            $cart->load('listings');
            $total = $cart->listings->sum(fn ($listing) => $listing->effective_price);
            $cart->total_value = $total;
            $cart->updated_at = now();
            $cart->save();

            return back()->with([
                'status' => 'Listing added to cart.',
                'status_html' => 'Listing added to cart. <a href="' . route('cart.index') . '">Go to cart</a>',
            ]);
        } catch (\Throwable $e) {
            return back()->withErrors([
                'cart' => 'Could not add to cart: ' . $e->getMessage(),
            ]);
        }
    }

    public function remove(Listing $listing): RedirectResponse
    {
        $cart = $this->getOrCreateCart();

        $cart->listings()->detach($listing->listing_id);

        $cart->load('listings');
        $total = $cart->listings->sum(fn ($listing) => $listing->effective_price);
        $cart->total_value = $total;
        $cart->updated_at = now();
        $cart->save();

        return back()->with('status', 'Listing removed from cart.');
    }
}
