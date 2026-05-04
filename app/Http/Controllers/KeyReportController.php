<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KeyReportController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'listing_id' => 'required|integer|exists:listing,listing_id',
            'reason' => 'required|in:Fraud,Wrong Information,Inappropriate,Other',
            'user_note' => 'nullable|string|max:1000',
        ]);

        $userId = Auth::id();
        $listingId = (int) $validated['listing_id'];
        $reason = $validated['reason'];

        // Ensure the user actually bought this listing
        $ownsListing = DB::table('orders as o')
            ->join('order_listing as ol', 'ol.order_id', '=', 'o.order_id')
            ->where('o.user_id', $userId)
            ->where('ol.listing_id', $listingId)
            ->exists();

        if (!$ownsListing) {
            return back()->withErrors(['report' => 'You can only report keys you purchased.']);
        }

        $alreadyReported = DB::table('report')
            ->where('user_id', $userId)
            ->where('listing_id', $listingId)
            ->exists();

        if ($alreadyReported) {
            return back()->with('status', 'You have already reported this listing.');
        }

        Report::create([
            'user_id' => $userId,
            'listing_id' => $listingId,
            'review_id' => null,
            'reason' => $reason,
            'user_note' => $validated['user_note'] ?? null,
            'admin_note' => null,
            'status' => 'Open',
            'date' => now(),
        ]);

        return back()->with('status', 'Report submitted. Our team will review it.');
    }
}
