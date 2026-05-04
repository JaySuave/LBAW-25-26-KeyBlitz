<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Models\Listing;
use Illuminate\Support\Facades\DB;

class AdminOrderController extends Controller
{
    public function index()
    {
        // Eager loading to avoid N+1 queries on related models
        $orders = Order::with(['user', 'payment', 'listings.game', 'listings.seller.user'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,user_id',
            'listings' => 'required|array|min:1',
            'listings.*' => 'exists:listing,listing_id',
            'payment_method' => 'required|in:Credit Card,MBWay,PayPal',
            'payment_status' => 'required|in:Pending,Completed,Failed',
        ]);

        // Transaction guarantees data consistency between order, listings and payment
        DB::beginTransaction();

        try {
            $selectedListings = Listing::whereIn('listing_id', $validated['listings'])->get();

            // Calculate total price using the effective price at purchase time
            $totalPrice = $selectedListings->sum(fn ($listing) => $listing->effective_price);

            $order = Order::create([
                'user_id' => $validated['user_id'],
                'total_price' => $totalPrice,
                'status' => 'Pending',
            ]);

            // Manual pivot insert to preserve listing price at the time of purchase
            foreach ($validated['listings'] as $listingId) {
                $listing = Listing::find($listingId);
                
                DB::table('order_listing')->insert([
                    'order_id' => $order->order_id,
                    'listing_id' => $listingId,
                    'price_at_purchase' => $listing->effective_price,
                ]);
            }

            Payment::create([
                'order_id' => $order->order_id,
                'payment_method' => $validated['payment_method'],
                'payment_status' => $validated['payment_status'],
            ]);

            // Completed payments automatically finalize the order
            if ($validated['payment_status'] === 'Completed') {
                $order->update(['status' => 'Completed']);
            }

            DB::commit();

            return redirect()->route('admin.orders.edit', $order->order_id)
                ->with('success', 'Order created successfully.');
                
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to create order: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $order = Order::with([
            'user',
            'payment',
            'listings.game',
            'listings.seller.user',
            'listings.gameItems'
        ])->findOrFail($id);
        
        return view('admin.orders.edit', compact('order'));
    }

    public function edit($id)
    {
        $order = Order::with(['user', 'payment', 'listings'])->findOrFail($id);
        $users = User::where('is_active', true)->get();
        $listings = Listing::where('status', 'Ongoing')->with('game')->get();
        
        return view('admin.orders.edit', compact('order', 'users', 'listings'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        $validated = $request->validate([
            'status' => 'required|in:Completed,Refused,Pending',
            'payment_status' => 'required|in:Pending,Completed,Failed',
            'payment_method' => 'required|in:Credit Card,MBWay,PayPal',
        ]);

        DB::beginTransaction();

        try {
            $order->update(['status' => $validated['status']]);

            // Direct update avoids unnecessary model loading
            DB::table('payment')
                ->where('order_id', $id)
                ->update([
                    'payment_status' => $validated['payment_status'],
                    'payment_method' => $validated['payment_method'],
                ]);

            // Enforce rule: completed payment implies completed order
            if ($validated['payment_status'] === 'Completed' && $order->status !== 'Completed') {
                $order->update(['status' => 'Completed']);
            }

            DB::commit();

            return redirect()->route('admin.orders.show', $order->order_id)
                ->with('success', 'Order updated successfully.');
                
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to update order: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        
        // Completed payments must not be deleted for accounting consistency
        if ($order->payment && $order->payment->payment_status === 'Completed') {
            return back()->with('error', 'Cannot delete order with completed payment.');
        }

        DB::beginTransaction();

        try {
            // Delete pivot records first to respect foreign key constraints
            DB::table('order_listing')->where('order_id', $id)->delete();
            
            if ($order->payment) {
                $order->payment->delete();
            }
            
            $order->delete();

            DB::commit();

            return redirect()->route('admin.orders.index')
                ->with('success', 'Order deleted successfully.');
                
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to delete order: ' . $e->getMessage());
        }
    }

    public function statistics()
    {
        // Financial statistics only consider completed orders
        $stats = [
            'total_revenue' => Order::where('status', 'Completed')->sum('total_price'),
            'total_orders' => Order::where('status', 'Completed')->count(),
            'avg_order_value' => Order::where('status', 'Completed')->avg('total_price'),
            'total_sellers' => \App\Models\SellerProfile::where('status', 'approved')->count(),
        ];

        $monthlyRevenue = Order::select(
                DB::raw("TO_CHAR(created_at, 'YYYY-MM') as month"),
                DB::raw('SUM(total_price) as revenue')
            )
            ->where('status', 'Completed')
            ->where('created_at', '>=', now()->subYear())
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        $topGames = DB::table('order_listing')
            ->join('listing', 'order_listing.listing_id', '=', 'listing.listing_id')
            ->join('game', 'listing.game_id', '=', 'game.game_id')
            ->join('orders', 'order_listing.order_id', '=', 'orders.order_id')
            ->where('orders.status', 'Completed')
            ->select(
                'game.title',
                DB::raw('COUNT(order_listing.listing_id) as units_sold'),
                DB::raw('SUM(order_listing.price_at_purchase) as revenue')
            )
            ->groupBy('game.game_id', 'game.title')
            ->orderBy('revenue', 'desc')
            ->limit(10)
            ->get();

        $topSellers = DB::table('seller_profile')
            ->join('users', 'seller_profile.user_id', '=', 'users.user_id')
            ->join('listing', 'seller_profile.seller_id', '=', 'listing.seller_id')
            ->join('order_listing', 'listing.listing_id', '=', 'order_listing.listing_id')
            ->join('orders', 'order_listing.order_id', '=', 'orders.order_id')
            ->where('orders.status', 'Completed')
            ->select(
                'users.username',
                DB::raw('COUNT(order_listing.listing_id) as items_sold'),
                DB::raw('SUM(order_listing.price_at_purchase) as revenue')
            )
            ->groupBy('seller_profile.seller_id', 'users.username')
            ->orderBy('revenue', 'desc')
            ->limit(10)
            ->get();

        return view('admin.orders.statistics', compact('stats', 'monthlyRevenue', 'topGames', 'topSellers'));
    }

    public function search(Request $request)
    {
        // Dynamic filtering based on provided search inputs
        $query = Order::with(['user', 'payment']);

        if ($request->filled('order_id')) {
            $query->where('order_id', $request->order_id);
        }

        if ($request->filled('user_search')) {
            $search = $request->user_search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('username', 'ILIKE', "%{$search}%")
                  ->orWhere('email', 'ILIKE', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status') && $request->payment_status !== 'all') {
            $query->whereHas('payment', function ($q) use ($request) {
                $q->where('payment_status', $request->payment_status);
            });
        }

        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', $request->date_to . ' 23:59:59');
        }

        if ($request->filled('min_price')) {
            $query->where('total_price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('total_price', '<=', $request->max_price);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(20);
        $orders->appends($request->except('page'));

        return view('admin.orders.index', compact('orders'));
    }
}
