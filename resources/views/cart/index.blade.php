@extends('layouts.app')
@section('title', 'Your Cart — PharmaCare')
@section('content')
@php $activeOrders = $orders->filter(fn($o) => $o->items->isNotEmpty()); @endphp

<h1 class="font-display text-2xl font-semibold tracking-tight mb-7" style="color: var(--color-ink-3);">Your Cart</h1>

@if($activeOrders->isEmpty())
    <div class="card flex flex-col items-center justify-center py-20 text-center px-6">
        <div class="w-14 h-14 rounded-full flex items-center justify-center mb-5" style="background: var(--color-surface);">
            @include('partials.icon', ['name' => 'bag', 'class' => 'w-6 h-6 text-[color:var(--color-ink)]'])
        </div>
        <h2 class="font-display text-lg font-semibold mb-1.5" style="color: var(--color-ink-3);">Your cart is empty</h2>
        <p class="text-sm max-w-xs mb-6" style="color: var(--color-muted);">Pick a pharmacy and add a medicine to get started.</p>
        <a href="{{ route('pharmacies.index') }}" class="capsule-btn">Browse pharmacies</a>
    </div>
@else
    <div class="space-y-8">
        @foreach($activeOrders as $order)
            <div>
                <div class="flex items-center gap-2 mb-3">
                    @include('partials.icon', ['name' => 'capsule', 'class' => 'w-4 h-4 text-[color:var(--color-ink)]'])
                    <h2 class="font-display font-semibold" style="color: var(--color-ink-3);">{{ $order->pharmacy->name ?? 'Pharmacy' }}</h2>
                </div>

                <div class="grid lg:grid-cols-3 gap-6">
                    {{-- Items --}}
                    <div class="lg:col-span-2 card divide-y" style="border-color: var(--color-line);">
                        @foreach($order->items as $item)
                            <div class="flex items-center gap-4 px-5 py-4">
                                <span class="w-11 h-11 rounded-full flex items-center justify-center shrink-0" style="background: var(--color-surface);">
                                    @include('partials.icon', ['name' => 'capsule', 'class' => 'w-5 h-5 text-[color:var(--color-ink)]'])
                                </span>
                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-medium truncate" style="color: var(--color-ink-3);">{{ $item->medicine->name ?? 'Medicine removed' }}</div>
                                    <div class="text-xs data-mono" style="color: var(--color-muted);">${{ number_format($item->unit_price, 2) }} each</div>
                                </div>

                                <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-center gap-1">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->medicine->quantity ?? 99 }}"
                                           class="field-input w-16 text-center py-1.5 text-sm" onchange="this.form.submit()">
                                </form>

                                <div class="w-20 text-right data-mono text-sm font-semibold shrink-0" style="color: var(--color-ink-3);">
                                    ${{ number_format($item->subtotal, 2) }}
                                </div>

                                <form method="POST" action="{{ route('cart.remove', $item) }}" onsubmit="return confirm('Remove this item?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="w-8 h-8 rounded-full flex items-center justify-center shrink-0" style="color: var(--color-danger);">
                                        @include('partials.icon', ['name' => 'close', 'class' => 'w-4 h-4'])
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>

                    {{-- Checkout --}}
                    <div class="card p-6 h-fit">
                        <div class="flex items-center justify-between mb-5 pb-5 border-b" style="border-color: var(--color-line);">
                            <span class="text-sm font-medium" style="color: var(--color-muted);">Total</span>
                            <span class="font-display text-2xl font-semibold data-mono" style="color: var(--color-ink-3);">${{ number_format($order->total_amount, 2) }}</span>
                        </div>

                        @if($order->items->contains(fn($item) => $item->medicine && $item->medicine->is_prescription_required))
                            <div class="flex items-start gap-2 mb-5 px-3 py-2.5 rounded-lg text-xs" style="background: #fbf1de; color: #8a6215;">
                                @include('partials.icon', ['name' => 'chart', 'class' => 'w-4 h-4 shrink-0 mt-0.5'])
                                One or more items need a prescription upload before checkout.
                            </div>
                        @endif

                        <form method="POST" action="{{ route('cart.checkout', $order) }}" enctype="multipart/form-data" class="space-y-4">
                            @csrf
                            <div>
                                <label class="field-label">Delivery address</label>
                                <textarea name="delivery_address" rows="3" required class="field-input">{{ old('delivery_address') }}</textarea>
                            </div>
                            <div>
                                <label class="field-label">Prescription (if required)</label>
                                <input type="file" name="prescription_file" accept=".jpg,.jpeg,.png,.pdf" class="field-input">
                            </div>
                            <button class="capsule-btn w-full justify-center py-3">
                                Continue to payment
                                @include('partials.icon', ['name' => 'arrow-right', 'class' => 'w-4 h-4'])
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
