@extends('layouts.app')
@section('content')
<h1 class="font-display text-2xl font-semibold tracking-tight mb-6 text-[color:var(--color-ink-3)]">My Orders</h1>

<div class="space-y-4">
    @forelse($orders as $order)
        <div class="card p-5">
            <div class="flex justify-between items-center mb-3">
                <div>
                    <div class="font-semibold">{{ $order->order_number }}</div>
                    <div class="text-sm text-[color:var(--color-muted)]">{{ $order->created_at->format('Y-m-d H:i') }}</div>
                </div>
                <span class="px-2 py-1 rounded text-xs bg-gray-100 text-[color:var(--color-ink-3)]">{{ ucfirst($order->status) }}</span>
            </div>
            <table class="w-full text-sm">
                <tbody>
                    @foreach($order->items as $item)
                        <tr class="border-t">
                            <td class="py-1">{{ $item->medicine->name ?? 'Medicine removed' }}</td>
                            <td class="py-1 text-right">{{ $item->quantity }} × ${{ number_format($item->unit_price, 2) }}</td>
                            <td class="py-1 text-right">${{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="text-right font-semibold mt-2">Total: ${{ number_format($order->total_amount, 2) }}</div>
        </div>
    @empty
        <p class="text-[color:var(--color-muted)]">You haven't placed any orders yet.</p>
    @endforelse
</div>

<div class="mt-4">{{ $orders->links() }}</div>
@endsection
