@extends('layouts.app')
@section('title', 'Order ' . $order->order_number . ' — PharmaCare')
@section('content')
<a href="{{ route('orders.manage.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium mb-4" style="color: var(--color-muted);">
    @include('partials.icon', ['name' => 'arrow-right', 'class' => 'w-3.5 h-3.5 rotate-180'])
    All orders
</a>

<div class="flex flex-wrap items-center justify-between gap-3 mb-7">
    <div>
        <h1 class="font-display text-2xl font-semibold tracking-tight data-mono" style="color: var(--color-ink-3);">{{ $order->order_number }}</h1>
        <p class="text-sm mt-1" style="color: var(--color-muted);">Placed {{ $order->created_at->format('M j, Y \a\t H:i') }} by {{ $order->user->name ?? 'Unknown' }}</p>
    </div>
    <div class="flex items-center gap-2">
        <span class="badge-pill {{ $order->status === 'delivered' ? 'badge-mint' : ($order->status === 'cancelled' ? 'badge-red' : 'badge-ink') }}">{{ ucfirst($order->status) }}</span>
        @if($order->payment)
            <span class="badge-pill {{ $order->payment->status === 'paid' ? 'badge-mint' : ($order->payment->status === 'refunded' ? 'badge-red' : 'badge-amber') }}">{{ ucfirst($order->payment->status) }}</span>
        @endif
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        {{-- Items --}}
        <div class="card overflow-hidden">
            <div class="px-5 py-4 border-b" style="border-color: var(--color-line);">
                <h2 class="font-display font-semibold" style="color: var(--color-ink-3);">Items</h2>
            </div>
            <table class="w-full text-sm">
                <tbody>
                    @foreach($order->items as $item)
                        <tr class="border-t" style="border-color: var(--color-line);">
                            <td class="px-5 py-3.5" style="color: var(--color-ink-3);">{{ $item->medicine->name ?? 'Medicine removed' }}</td>
                            <td class="px-5 py-3.5 text-right data-mono" style="color: var(--color-muted);">{{ $item->quantity }} × ${{ number_format($item->unit_price, 2) }}</td>
                            <td class="px-5 py-3.5 text-right data-mono font-medium" style="color: var(--color-ink-3);">${{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                    <tr class="border-t" style="border-color: var(--color-line);">
                        <td colspan="2" class="px-5 py-3.5 text-right text-sm font-medium" style="color: var(--color-muted);">Total</td>
                        <td class="px-5 py-3.5 text-right data-mono font-semibold" style="color: var(--color-ink-3);">${{ number_format($order->total_amount, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Delivery / prescription --}}
        <div class="card p-6">
            <h2 class="font-display font-semibold mb-4" style="color: var(--color-ink-3);">Delivery</h2>
            <div class="text-sm mb-4">
                <span class="text-xs font-medium" style="color: var(--color-muted);">Address</span>
                <p style="color: var(--color-ink-3);">{{ $order->delivery_address ?? 'Not provided' }}</p>
            </div>
            @if($order->prescription_file)
                <a href="{{ route('orders.manage.prescription', $order) }}" class="capsule-btn-outline text-xs">
                    @include('partials.icon', ['name' => 'paperclip', 'class' => 'w-3.5 h-3.5'])
                    View prescription
                </a>
            @endif
        </div>

        {{-- History --}}
        <div class="card p-6">
            <h2 class="font-display font-semibold mb-5" style="color: var(--color-ink-3);">History</h2>
            <div class="space-y-4">
                @forelse($history as $entry)
                    <div class="flex gap-3">
                        <div class="w-2 h-2 rounded-full mt-1.5 shrink-0" style="background: var(--color-mint);"></div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm" style="color: var(--color-ink-3);">
                                @if($entry->action === 'created')
                                    Order created
                                @elseif($entry->action === 'deleted')
                                    Order deleted
                                @else
                                    @foreach($entry->new_values ?? [] as $field => $value)
                                        <span class="data-mono text-xs" style="color: var(--color-muted);">{{ $field }}</span>:
                                        <span class="data-mono text-xs">{{ $entry->old_values[$field] ?? '—' }}</span>
                                        →
                                        <span class="data-mono text-xs font-medium">{{ is_array($value) ? json_encode($value) : $value }}</span>
                                        @if(!$loop->last)<br>@endif
                                    @endforeach
                                @endif
                            </div>
                            <div class="text-xs mt-0.5" style="color: var(--color-muted);">
                                {{ $entry->user->name ?? 'System' }} · {{ $entry->created_at->format('M j, H:i') }}
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm" style="color: var(--color-muted);">No history recorded yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="space-y-6">
        {{-- Status control --}}
        <div class="card p-6">
            <h2 class="font-display font-semibold mb-4" style="color: var(--color-ink-3);">Fulfilment status</h2>
            @if($order->status === 'cancelled')
                <p class="text-sm" style="color: var(--color-muted);">This order is cancelled. Stock has been restored.</p>
            @else
                <form method="POST" action="{{ route('orders.manage.status', $order) }}" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="field-input">
                        @foreach(['processing' => 'Processing', 'shipped' => 'On delivery', 'delivered' => 'Delivered', 'cancelled' => 'Cancel order'] as $value => $label)
                            <option value="{{ $value }}" {{ $order->status === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button class="capsule-btn w-full justify-center">Update status</button>
                </form>
            @endif
        </div>

        {{-- Payment / refund --}}
        <div class="card p-6">
            <h2 class="font-display font-semibold mb-4" style="color: var(--color-ink-3);">Payment</h2>
            @if($order->payment)
                <dl class="space-y-2.5 text-sm mb-5">
                    <div class="flex justify-between">
                        <dt style="color: var(--color-muted);">Amount</dt>
                        <dd class="data-mono font-medium" style="color: var(--color-ink-3);">${{ number_format($order->payment->amount, 2) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt style="color: var(--color-muted);">Method</dt>
                        <dd style="color: var(--color-ink-3);">{{ ucfirst($order->payment->method) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt style="color: var(--color-muted);">Reference</dt>
                        <dd class="data-mono text-xs" style="color: var(--color-ink-3);">{{ $order->payment->transaction_id }}</dd>
                    </div>
                </dl>

                @if($order->payment->status === 'paid')
                    <form method="POST" action="{{ route('payments.refund', $order->payment) }}" onsubmit="return confirm('Refund this payment? Stock will be restored and the order cancelled.')">
                        @csrf
                        <button class="capsule-btn-outline w-full justify-center" style="color: var(--color-danger); border-color: #f5d3d3;">
                            Refund payment
                        </button>
                    </form>
                @elseif($order->payment->status === 'refunded')
                    <span class="badge-pill badge-red">Already refunded</span>
                @else
                    <p class="text-xs" style="color: var(--color-muted);">Payment not yet confirmed — nothing to refund.</p>
                @endif
            @else
                <p class="text-sm" style="color: var(--color-muted);">No payment recorded for this order.</p>
            @endif
        </div>
    </div>
</div>
@endsection
