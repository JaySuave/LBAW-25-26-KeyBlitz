<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class BackController extends Controller
{
    public function back(): RedirectResponse
    {
        $history = collect(session('history', []));

        // Remove current page
        $history->pop();

        // Target previous page or fallback home
        $target = $history->pop() ?? route('home');

        // Persist trimmed history
        session(['history' => $history->values()->all()]);

        return redirect()->to($target);
    }
}
