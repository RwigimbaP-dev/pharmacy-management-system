<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse ($medicines as $medicine)
        <div class="card p-5 flex flex-col">
            <div class="flex items-start justify-between mb-3">
                <span class="w-10 h-10 rounded-full flex items-center justify-center shrink-0" style="background: var(--color-surface);">
                    @include('partials.icon', ['name' => 'capsule', 'class' => 'w-4.5 h-4.5 text-[color:var(--color-ink)]'])
                </span>
                @if($medicine->is_prescription_required)
                    <span class="badge-pill badge-ink">Rx required</span>
                @elseif($medicine->quantity < 1)
                    <span class="badge-pill badge-red">Out of stock</span>
                @endif
            </div>
            <h3 class="font-display font-semibold mb-1" style="color: var(--color-ink-3);">{{ $medicine->name }}</h3>
            <p class="text-xs mb-4 line-clamp-2 flex-1" style="color: var(--color-muted);">
                {{ $medicine->generic_name ?? $medicine->description ?? $medicine->category->name ?? 'Medicine' }}
            </p>
            <div class="flex items-center justify-between mb-4">
                <span class="data-mono font-semibold text-lg" style="color: var(--color-ink-3);">${{ number_format($medicine->unit_price, 2) }}</span>
                <a href="{{ route('medicines.show', $medicine) }}" class="text-xs font-medium" style="color: var(--color-muted);">Details</a>
            </div>

            @if(auth()->user()->isPatient())
                @if($medicine->quantity > 0)
                    <form method="POST" action="{{ route('cart.add') }}" class="flex items-center gap-2">
                        @csrf
                        <input type="hidden" name="medicine_id" value="{{ $medicine->id }}">
                        <input type="number" name="quantity" value="1" min="1" max="{{ $medicine->quantity }}" class="field-input w-16 text-center py-2">
                        <button class="capsule-btn flex-1 justify-center py-2 text-xs">
                            @include('partials.icon', ['name' => 'bag', 'class' => 'w-3.5 h-3.5'])
                            Add to cart
                        </button>
                    </form>
                @else
                    <button disabled class="capsule-btn-outline w-full justify-center py-2 text-xs opacity-50 cursor-not-allowed">Out of stock</button>
                @endif
            @endif
        </div>
    @empty
        <div class="col-span-full text-center py-16" style="color: var(--color-muted);">No medicines match your search.</div>
    @endforelse
</div>

<div class="mt-5">{{ $medicines->links() }}</div>
