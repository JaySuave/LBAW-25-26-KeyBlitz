<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Review;
use App\Models\Key;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{


   public function create($gameId)
{
    $game = Game::findOrFail($gameId);

    $ownsGame = Key::where('game_id', $gameId)
        ->where('owner_id', Auth::id())
        ->exists();

    if (!$ownsGame) {
        return redirect()->route('buyer.keys')->with('status', 'You cannot review a game you do not own.');
    }


    $hasReviewed = Review::where('game_id', $gameId)
        ->where('user_id', Auth::id())
        ->exists();

    if ($hasReviewed) {
        return redirect()->route('buyer.keys')->with('status', 'You have already reviewed this game.');
    }

    return view('pages.createreview', compact('game'));
}

    public function store(Request $request, $gameId)
    {
        $game = Game::findOrFail($gameId);


        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000'
        ]);


        $ownsGame = Key::where('game_id', $gameId)
            ->whereHas('gameItem', function ($q) {
                $q->where('owner_id', Auth::id());
            })
            ->exists();

        if (!$ownsGame) {
            return redirect()->route('buyer.keys')->with('status', 'You cannot review a game you do not own.');
        }


        Review::create([
    'user_id' => Auth::id(),
    'game_id' => $gameId,
    'score' => $validated['rating'], 
    'text' => $validated['comment'],   
    'date' => now()                    
]);

        return redirect()->route('buyer.keys')->with('status', 'Review submitted successfully!');
    }

    public function edit($id)
    {
        $review = Review::with('game')->findOrFail($id);

        // apenas o dono pode editar
        if ($review->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'You can only edit your own reviews.');
        }

        return view('pages.editreview', compact('review'));
    }

    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);

        if ($review->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000'
        ]);

        $review->update([
            'score' => $validated['rating'],
            'text' => $validated['comment'],
            'date' => now() //mostra que foi editado recentemente
        ]);

        // é redirecionado para a página do jogo para ver a mudança
        return redirect()->route('games.show', $review->game_id)
            ->with('status', 'Review updated successfully!');
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);

        if ($review->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $gameId = $review->game_id;
        $review->delete();

        return redirect()->route('games.show', $gameId)
            ->with('status', 'Review deleted successfully.');
    }
}
