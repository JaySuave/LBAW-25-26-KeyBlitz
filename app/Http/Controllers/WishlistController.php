<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(): View
    {
        $games = Auth::user()
            ->wishlist()
            ->with('categories')
            ->paginate(12);

        return view('pages.wishlist', compact('games'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'game_id' => 'required|integer|exists:game,game_id',
        ]);

        $user = Auth::user();
        $gameId = (int) $request->input('game_id');

        $user->wishlist()->syncWithoutDetaching([$gameId]);

        return back()->with('status', 'Added to wishlist.');
    }

    public function remove(Request $request, int $gameId): RedirectResponse
    {
        $user = Auth::user();
        $user->wishlist()->detach($gameId);

        return back()->with('status', 'Removed from wishlist.');
    }
}
