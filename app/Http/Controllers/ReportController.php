<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Report;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function create(Request $request)
    {
        $type = $request->query('type');
        $id = $request->query('id');

        if (!$type || !$id) {
            abort(404, 'Missing parameters');
        }

        $targetName = '';

        
        if ($type === 'listing') {
            $listing = Listing::with('game')->findOrFail($id);
            // ve se o user não é o dono
            if ($listing->seller->user_id === Auth::id()) {
                return back()->with('error', 'You cannot report your own listing.');
            }
            $targetName = "Listing #" . $listing->listing_id . " (" . $listing->game->title . ")";
            
        } elseif ($type === 'review') { 
            // review
            $review = Review::with('game')->findOrFail($id);
             if ($review->user_id === Auth::id()) {
                return back()->with('error', 'You cannot report your own review.');
            }
            $targetName = "Review on " . $review->game->title;
        } else {
            abort(404, 'Invalid type');
        }
        

        return view('pages.report_create', compact('type', 'id', 'targetName'));
    }


    public function store(Request $request) 
    {
        $validated = $request->validate([
            'type' => 'required|in:listing,review', // aceita quer listing quer review
            'id' => 'required|integer',
            'reason' => 'required|in:Fraud,Wrong Information,Inappropriate,Other',
            'user_note' => 'nullable|string|max:1000',
        ]);

        $reportData = [
            'user_id' => Auth::id(),
            'reason' => $validated['reason'],
            'user_note' => $validated['user_note'] ?? null,
            'date' => now(),
            'status' => 'Open',
            // ensure both columns are present and explicit to avoid DB surprises
            'listing_id' => null,
            'review_id' => null,
        ];

        // map the id to the correct column and keep the other explicit null
        if ($validated['type'] === 'listing') {
            $reportData['listing_id'] = $validated['id'];
            $reportData['review_id'] = null;
        } elseif ($validated['type'] === 'review') {
            $reportData['review_id'] = $validated['id'];
            $reportData['listing_id'] = null;
        }

        Report::create($reportData);

        // utilizador de volta para a página do jogo com mensagem de sucesso
        // usamos 'home' como fallback caso não haja histórico
        return redirect()->route('home')->with('status', 'Report submitted successfully.');
    }
}
