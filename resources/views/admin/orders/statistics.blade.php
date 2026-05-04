@extends('layouts.app')

@section('title', 'Sales Statistics')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('content')
<div class="page-container">
    <div class="content-card admin-panel admin-statistics-shell">
        <div class="d-flex justify-content-between align-items-center mb-4 admin-statistics-header">
            <h2>Sales Analytics <x-help-tip text="View platform performance metrics. All data includes only completed orders. Updates in real-time as new orders are processed." /></h2>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Back to Orders</a>
        </div>

        <div class="row mb-4 admin-statistics-summary">
        <div class="col-md-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <h5 class="card-title">Total Revenue <x-help-tip position="bottom" text="Total income from all completed orders. Excludes pending, refused, or failed payments." /></h5>
                    <p class="card-text display-6">€{{ number_format($stats['total_revenue'], 2) }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <h5 class="card-title">Completed Orders</h5>
                    <p class="card-text display-6">{{ $stats['total_orders'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <h5 class="card-title">Avg. Order Value <x-help-tip position="bottom" text="Average amount spent per order. Higher values indicate customers buying multiple items or premium games." /></h5>
                    <p class="card-text display-6">€{{ number_format($stats['avg_order_value'], 2) }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <h5 class="card-title">Active Sellers</h5>
                    <p class="card-text display-6">{{ $stats['total_sellers'] }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- gráfico de receita mensal --}}
    <div class="card mb-4 admin-statistics-chart">
        <div class="card-header fw-bold">Monthly Revenue Trend <x-help-tip text="Revenue from completed orders over the last 12 months. Use this to identify growth trends and seasonal patterns." /></div>
        <div class="card-body">
            <canvas id="revenueChart" style="max-height: 300px;" role="img" aria-label="Monthly revenue trend chart showing revenue from completed orders over the last 12 months">
                <p>Chart showing monthly revenue trends. Enable JavaScript to view the interactive chart.</p>
            </canvas>
        </div>
    </div>

    <div class="row">
        {{-- Tabela: Top Games --}}
        <div class="col-md-6 mb-4">
            <div class="card admin-statistics-table">
                <div class="card-header fw-bold">Top Performing Games <x-help-tip text="Games generating the most revenue. Units sold shows how many keys were purchased. Use this to identify popular titles." /></div>
                <div class="card-body p-0">
                    <table class="admin-stats-table">
                        <thead>
                            <tr>
                                <th>Game Title</th>
                                <th class="admin-text-end">Units Sold</th>
                                <th class="admin-text-end">Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topGames as $game)
                                <tr>
                                    <td>{{ $game->title }}</td>
                                    <td class="admin-text-end">{{ $game->units_sold }}</td>
                                    <td class="admin-text-end">€{{ number_format($game->revenue, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="admin-empty-row">No sales data yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Tabela: Top Sellers --}}
        <div class="col-md-6 mb-4">
            <div class="card admin-statistics-table">
                <div class="card-header fw-bold">Top Sellers</div>
                <div class="card-body p-0">
                    <table class="admin-stats-table">
                        <thead>
                            <tr>
                                <th>Seller</th>
                                <th class="admin-text-end">Items Sold</th>
                                <th class="admin-text-end">Revenue Generated</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topSellers as $seller)
                                <tr>
                                    <td>{{ $seller->username }}</td>
                                    <td class="admin-text-end">{{ $seller->items_sold }}</td>
                                    <td class="admin-text-end">€{{ number_format($seller->revenue, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="admin-empty-row">No sales data yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>

{{-- scripts para o gráfico --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    const revenueData = @json($monthlyRevenue);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: revenueData.map(d => d.month),
            datasets: [{
                label: 'Revenue (€)',
                data: revenueData.map(d => d.revenue),
                borderColor: 'rgba(255, 255, 255, 0.95)',
                backgroundColor: 'rgba(255, 255, 255, 0.28)',
                tension: 0.2,
                fill: true,
                borderWidth: 2,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#fff',
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { color: '#fff' },
                    grid: { color: 'rgba(255, 255, 255, 0.15)' }
                },
                x: {
                    ticks: { color: '#fff' },
                    grid: { color: 'rgba(255, 255, 255, 0.08)' }
                }
            },
            plugins: {
                legend: {
                    labels: {
                        color: '#fff',
                        usePointStyle: true,
                        pointStyle: 'line',
                        boxWidth: 36,
                        boxHeight: 8
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, 0.95)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: 'rgba(255, 255, 255, 0.2)',
                    borderWidth: 1
                }
            },
            elements: {
                line: {
                    borderJoinStyle: 'round'
                }
            }
        }
    });
</script>
@endsection