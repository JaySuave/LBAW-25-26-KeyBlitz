<?php

namespace App\Http\Controllers;

use App\Models\Game;

class HomeController extends Controller
{
    public function index()
    {
        // Show top 6 games ordered by average review score in descending order,
        // by review count, then title.
        $all = Game::with('categories')
            ->withAvg('reviews', 'score')
            ->withCount('reviews')
            ->get();

        $rated = $all->filter(fn($g) => ($g->reviews_count ?? 0) > 0)
            ->sort(function ($a, $b) {
                $aAvg = $a->reviews_avg_score ?? 0;
                $bAvg = $b->reviews_avg_score ?? 0;

                if ($aAvg == $bAvg) {
                    $countCmp = $b->reviews_count <=> $a->reviews_count;
                    if ($countCmp === 0) {
                        return strcmp($a->title ?? '', $b->title ?? '');
                    }
                    return $countCmp;
                }

                return $bAvg <=> $aAvg;
            });

        $unrated = $all->filter(fn($g) => ($g->reviews_count ?? 0) == 0)
            ->sortBy('title');

        $games = $rated->concat($unrated)->values()->take(6);
        return view('pages.home', compact('games'));
    }
}
