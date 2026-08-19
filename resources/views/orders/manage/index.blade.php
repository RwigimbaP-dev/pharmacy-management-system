@extends('layouts.app')
@section('title', 'Orders — PharmaCare')
@section('content')
<div class="mb-7">
    <h1 class="font-display text-2xl font-semibold tracking-tight" style="color: var(--color-ink-3);">Orders</h1>
    <p class="text-sm mt-1" style="color: var(--color-muted);">{{ $orders->total() }} orders to fulfil, track or refund.</p>
</div>

@php $isAdmin = auth()->user()->isAdmin(); @endphp

<form method="GET" class="card p-4 mb-6 flex flex-wrap items-center gap-3">
    <div class="flex items-center gap-2 flex-1 min-w-[200px] px-3 py-2 rounded-lg" style="background: var(--color-surface); border: 1.5px solid var(--color-line);">
        @include('partials.icon', ['name' => 'search', 'class' => 'w-4 h-4 text-[color:var(--color-muted)]'])
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by order # or customer..." class="bg-transparent flex-1 text-sm outline-none">
    </div>
    @if($isAdmin)
        <select name="pharmacy_id" onchange="this.form.submit()" class="field-input w-auto">
            <option value="">All pharmacies</option>
            @foreach($pharmacies as $pharmacy)
                <option value="{{ $pharmacy->id }}" {{ (string) request('pharmacy_id') === (string) $pharmacy->id ? 'selected' : '' }}>{{ $pharmacy->name }}</option>
            @endforeach
        </select>
    @endif
    <select name="status" onchange="this.form.submit()" class="field-input w-auto">
        <option value="">All statuses</option>
        @foreach(['placed','processing','shipped','delivered','cancelled'] as $status)
            <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
        @endforeach
    </select>
    <button class="capsule-btn-outline">Filter</button>
</form>

<div class="card overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left" style="background: var(--color-surface); color: var(--color-muted);">
                <th class="px-5 py-3 font-medium">Order</th>
                <th class="px-5 py-3 font-medium">Customer</th>
                @if($isAdmin)<th class="px-5 py-3 font-medium">Pharmacy</th>@endif
                <th class="px-5 py-3 font-medium">Items</th>
                <th class="px-5 py-3 font-medium">Total</th>
                <th class="px-5 py-3 font-medium">Payment</th>
                <th class="px-5 py-3 font-medium">Status</th>
                <th class="px-5 py-3 font-medium"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr class="border-t" style="border-color: var(--color-line);">
                    <td class="px-5 py-3.5 data-mono font-medium" style="color: var(--color-ink-3);">{{ $order->order_number }}</td>
                    <td class="px-5 py-3.5" style="color: var(--color-ink-3);">{{ $order->user->name ?? '-' }}</td>
                    @if($isAdmin)<td class="px-5 py-3.5" style="color: var(--color-muted);">{{ $order->pharmacy->name ?? '-' }}</td>@endif
                    <td class="px-5 py-3.5" style="color: var(--color-muted);">{{ $order->items->count() }}</td>
                    <td class="px-5 py-3.5 data-mono" style="color: var(--color-ink-3);">${{ number_format($order->total_amount, 2) }}</td>
                    <td class="px-5 py-3.5">
                        @php $pStatus = $order->payment->status ?? 'pending'; @endphp
                        <span class="badge-pill {{ $pStatus === 'paid' ? 'badge-mint' : ($pStatus === 'refunded' ? 'badge-red' : 'badge-amber') }}">{{ ucfirst($pStatus) }}</span>
                    </td>
                    <td class="px-5 py-3.5">
                        <span class="badge-pill {{ $order->status === 'delivered' ? 'badge-mint' : ($order->status === 'cancelled' ? 'badge-red' : 'badge-ink') }}">{{ ucfirst($order->status) }}</span>
                    </td>
                    <td class="px-5 py-3.5 text-right">
                        <a href="{{ route('orders.manage.show', $order) }}" class="capsule-btn-outline py-1.5 px-4 text-xs">Manage</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ $isAdmin ? 8 : 7 }}" class="px-5 py-10 text-center" style="color: var(--color-muted);">No orders match your filters.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-5">{{ $orders->links() }}</div>
@endsection
