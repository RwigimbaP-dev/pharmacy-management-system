@extends('layouts.app')
@section('content')
@php $user = auth()->user(); @endphp
<h1 class="font-display text-2xl font-semibold tracking-tight mb-1 text-[color:var(--color-ink-3)]">Reports & Analytics</h1>
<p class="text-sm mb-6 text-[color:var(--color-muted)]">
    {{ $user->isPharmacist() ? ($user->pharmacy->name ?? 'Your pharmacy') . ' — sales and stock' : 'Platform-wide sales and stock' }}
</p>

<div class="grid grid-cols-4 gap-4 mb-8">
    <div class="card p-4"><div class="text-sm text-[color:var(--color-muted)]">Revenue ({{ $from->toDateString() }} – {{ $to->toDateString() }})</div><div class="font-display text-2xl font-semibold tracking-tight text-[color:var(--color-ink-3)]">${{ number_format($totalRevenue, 2) }}</div></div>
    <div class="card p-4"><div class="text-sm text-[color:var(--color-muted)]">Orders</div><div class="font-display text-2xl font-semibold tracking-tight text-[color:var(--color-ink-3)]">{{ $ordersCount }}</div></div>
    <div class="card p-4"><div class="text-sm text-[color:var(--color-muted)]">Low Stock Items</div><div class="font-display text-2xl font-semibold tracking-tight text-[#e14b4b]">{{ $lowStockCount }}</div></div>
    <div class="card p-4"><div class="text-sm text-[color:var(--color-muted)]">Expiring Soon</div><div class="font-display text-2xl font-semibold tracking-tight text-[#d99a2b]">{{ $expiringCount }}</div></div>
</div>

<div class="grid grid-cols-2 gap-6">
    <div class="card p-4">
        <h2 class="font-display font-semibold mb-4 text-[color:var(--color-ink-3)]">Revenue Trend</h2>
        <canvas id="revenueChart"></canvas>
    </div>
    <div class="card p-4">
        <h2 class="font-display font-semibold mb-4 text-[color:var(--color-ink-3)]">Top Selling Medicines</h2>
        <canvas id="topMedicinesChart"></canvas>
    </div>
</div>

<a href="{{ route('reports.inventory.export') }}" class="inline-block mt-6 font-semibold">⬇ Export Inventory CSV</a>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode($revenue->pluck('date')) !!},
        datasets: [{ label: 'Revenue', data: {!! json_encode($revenue->pluck('total')) !!}, borderColor: '#00D37F', backgroundColor: 'rgba(0,211,127,0.12)', fill: true, tension: 0.35 }]
    }
});
new Chart(document.getElementById('topMedicinesChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($topMedicines->pluck('name')) !!},
        datasets: [{ label: 'Units Sold', data: {!! json_encode($topMedicines->pluck('total_sold')) !!}, backgroundColor: '#014751', borderRadius: 6 }]
    }
});
</script>
@endsection
