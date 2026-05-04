<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SellerSalesController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $seller = $user?->sellerProfile;

        if (!$seller) {
            abort(403, 'Only sellers can view sales history.');
        }

        $sales = DB::table('order_listing as ol')
            ->join('orders as o', 'o.order_id', '=', 'ol.order_id')
            ->join('listing as l', 'l.listing_id', '=', 'ol.listing_id')
            ->join('game as g', 'g.game_id', '=', 'l.game_id')
            ->join('users as u', 'u.user_id', '=', 'o.user_id')
            ->where('l.seller_id', $seller->seller_id)
            ->where('o.status', 'Completed')
            ->orderByDesc('o.created_at')
            ->select(
                'o.order_id',
                'o.created_at',
                'ol.price_at_purchase',
                'g.title as game_title',
                'l.listing_id',
                'u.username as buyer_username',
                'u.email as buyer_email'
            )
            ->paginate(10);

        return view('pages.seller_sales', [
            'sales' => $sales,
        ]);
    }
}
