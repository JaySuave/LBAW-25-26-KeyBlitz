<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Category;
use App\Models\Listing; 
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Key;
use App\Models\Review;
use Illuminate\Support\Facades\DB;

class GameController extends Controller
{
 public function index(Request $request): View|JsonResponse
{
    // Inputs
    $search = $request->input('search');
    $category = $request->input('category');
    $platform = $request->input('platform');

    // Query
    $gamesQuery = Game::query()
        ->with(['categories', 'image']) 
        ->withAvg('reviews', 'score')
        ->search($search)
        ->filterByCategory($category)
        ->filterByPlatform($platform)
        ->orderBy('title', 'asc');


    // Paginação
    $games = $gamesQuery->paginate(12)->withQueryString();

    // Categorias da BD
    $categories = Category::orderBy('name')->get();
    
    // Plataformas (Valores do ENUM "GamePlatform" no schema.sql)
    $platforms = [
        'PC',
        'PlayStation 5',
        'Xbox Series X/S',
        'Nintendo Switch'
    ];

    $viewData = compact('games', 'categories', 'platforms');

    if ($request->ajax()) {
        return response()->json([
            'html' => view('pages.partials.game-grid', ['games' => $games])->render(),
            'pagination' => (string) $games->links('pagination::bootstrap-5'),
            'total' => $games->total(),
        ]);
    }

    return view('pages.games', $viewData);
}



    public function show(Game $game): View
{

    $game->load('categories');


    $listings = Listing::where('game_id', $game->game_id)
        ->where('status', 'Ongoing')
        ->orderByRaw('price * (1 - discount_percent / 100.0) ASC')
        ->get();

    
    $reviews = Review::where('game_id', $game->game_id)
        ->with('user')
        ->orderBy('date', 'desc')
        ->get();

    // Determine whether the current user can add a review.
    // Review eligibility is enforced in the DB trigger: user must have a completed payment for this game.
    $canReview = false;
    if (Auth::check()) {
        $userId = Auth::id();
        $hasReviewed = Review::where('game_id', $game->game_id)->where('user_id', $userId)->exists();

        $hasCompletedPayment = DB::table('payment as p')
            ->join('orders as o', 'p.order_id', '=', 'o.order_id')
            ->join('order_listing as ol', 'ol.order_id', '=', 'o.order_id')
            ->join('listing as l', 'ol.listing_id', '=', 'l.listing_id')
            ->where('o.user_id', $userId)
            ->where('p.payment_status', 'Completed')
            ->where('l.game_id', $game->game_id)
            ->exists();

        $canReview = $hasCompletedPayment && !$hasReviewed;
    }

    return view('pages.game', compact('game', 'listings', 'reviews', 'canReview'));
}

}