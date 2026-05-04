<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Mostra uma lista das ultimas orders.
     */
    public function index(): View
    {
        
        $user = Auth::user();

        // Busca as encomendas do utilizador, ordenadas da mais recente para a mais antiga.
        // 'with' para carregar os listings e os jogos associados para evitar queries N+1.
        // Assumindo que Listing tem relação 'game'.
        $orders = $user->orders()
            ->with(['listings.game']) 
            ->orderBy('created_at', 'desc')
            ->paginate(10); // 10 por página

        return view('pages.orders', ['orders' => $orders]);
    }

    /**
     * Mostra o recibo/detalhes de uma order específica do utilizador autenticado.
     */
    public function show(int $orderId): View
    {
        $order = Order::with(['listings.game', 'payment'])
            ->where('user_id', Auth::id())
            ->findOrFail($orderId);

        return view('pages.order_receipt', ['order' => $order]);
    }
}
