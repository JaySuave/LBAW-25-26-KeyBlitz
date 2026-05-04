<?php
// app/Http/Controllers/SellerController.php

namespace App\Http\Controllers;

use App\Models\SellerProfile;
use App\Models\Listing;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerProfileController extends Controller
{
    public function show($seller_id)
    {
        $seller = SellerProfile::with('user')->where('seller_id', $seller_id)->first();
        
        if (!$seller) {
            abort(404, 'Seller not found');
        }
        
        $listings = Listing::with('game')
            ->where('seller_id', $seller_id)
            ->where('status', 'Ongoing')
            ->orderBy('price', 'asc')
            ->get();

        $activeListingsCount = $listings->count();

        $totalSales = DB::table('order_listing as ol')
            ->join('orders as o', 'o.order_id', '=', 'ol.order_id')
            ->join('listing as l', 'l.listing_id', '=', 'ol.listing_id')
            ->where('l.seller_id', $seller_id)
            ->where('o.status', 'Completed')
            ->count();

        $badge = $this->badgeFromSales($totalSales);
        
        return view('pages.sellerProfile', compact('seller', 'listings', 'activeListingsCount', 'totalSales', 'badge'));
    }

    private function badgeFromSales(int $sales): string
    {
        if ($sales >= 25) {
            return 'Gold';
        }
        if ($sales >= 10) {
            return 'Silver';
        }
        if ($sales >= 1) {
            return 'Bronze';
        }

        return 'New';
    }
    public function store(Request $request)
    {
        $user = Auth::user();

        $profile = $user->sellerProfile;

        if ($profile) {
            if ($profile->status === 'approved') {
                return back()->with('status', 'You are already an approved seller.');
            }

            if ($profile->status === 'pending') {
                return back()->with('status', 'Your seller request is awaiting approval.');
            }

            // Allow reapply after rejection
            $profile->update(['status' => 'pending']);
            return back()->with('status', 'Your seller request was resubmitted and is pending approval.');
        }

        SellerProfile::create([
            'user_id' => $user->user_id,
            'status' => 'pending',
            'rep_badge' => 'New',
            'no_sales' => 0
        ]);

        return back()->with('status', 'Your seller request has been submitted and is pending approval.');
    }
}