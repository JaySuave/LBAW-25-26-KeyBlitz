<?php

namespace App\Http\Controllers;

use App\Models\GameItem;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KeyController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $userId = $user->user_id;
        $sellerId = optional($user->sellerProfile)->seller_id;

        // Fetch keys owned by the user, excluding keys from the user's own listings
        $keys = GameItem::with('game')
            ->leftJoin('listing as l', 'l.listing_id', '=', 'game_item.listing_id')
            ->where('game_item.owner_id', $userId)
            ->where(function ($q) use ($sellerId) {
                // Include keys not associated with any listing
                $q->whereNull('l.listing_id');

                // Exclude keys from listings created by the same seller
                if ($sellerId) {
                    $q->orWhere('l.seller_id', '<>', $sellerId);
                }
            })
            ->orderBy('game_item.game_id')
            ->select('game_item.*')
            ->get();

        // Map each game to the most recent listing purchased by the user
        $listingByGame = DB::table('orders as o')
            ->join('order_listing as ol', 'ol.order_id', '=', 'o.order_id')
            ->join('listing as l', 'l.listing_id', '=', 'ol.listing_id')
            ->where('o.user_id', $userId)
            ->orderByDesc('o.created_at')
            ->select('l.game_id', 'l.listing_id')
            ->get()
            ->unique('game_id')
            ->pluck('listing_id', 'game_id');

        // Get the latest report submitted by the user for each listing
        $reportsByListing = Report::where('user_id', $userId)
            ->orderByDesc('date')
            ->get()
            ->unique('listing_id')
            ->keyBy('listing_id');

        return view('pages.keys', [
            'keys' => $keys,
            'listingByGame' => $listingByGame,
            'reportsByListing' => $reportsByListing,
        ]);
    }
}
