@php $me = auth()->user(); @endphp
<div class="w-full lg:w-80 shrink-0 card overflow-hidden flex flex-col" style="max-height: calc(100vh - 8rem);">
    <div class="flex items-center justify-between px-5 py-4 border-b" style="border-color: var(--color-line);">
        <div>
            <h2 class="font-display font-semibold" style="color: var(--color-ink-3);">Messages</h2>
            <p class="text-xs mt-0.5" style="color: var(--color-muted);">{{ $conversations->count() }} conversation{{ $conversations->count() === 1 ? '' : 's' }}</p>
        </div>
        <a href="{{ route('chat.create') }}" class="w-8 h-8 rounded-full flex items-center justify-center shrink-0" style="background: var(--color-surface); color: var(--color-ink);" title="New message">
            @include('partials.icon', ['name' => 'plus', 'class' => 'w-4 h-4'])
        </a>
    </div>
    <div class="flex-1 overflow-y-auto divide-y" style="border-color: var(--color-line);">
        @forelse($conversations as $item)
            @php
                $other = $item->otherUser($me);
                $lastMsg = $item->messages->first();
                $active = isset($conversation) && $conversation->id === $item->id;
            @endphp
            <a href="{{ route('chat.show', $item) }}"
               class="flex items-center gap-3 px-5 py-3.5 transition-colors {{ $active ? '' : 'hover:bg-[color:var(--color-surface)]' }}"
               style="{{ $active ? 'background: var(--color-surface); border-left: 3px solid var(--color-mint);' : 'border-left: 3px solid transparent;' }}">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-display font-semibold text-sm shrink-0"
                     style="background: var(--color-ink); color: var(--color-mint);">
                    {{ strtoupper(substr($other->name ?? '?', 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-medium truncate" style="color: var(--color-ink-3);">{{ $other->name ?? 'Unknown' }}</div>
                    <div class="text-xs truncate" style="color: var(--color-muted);">
                        @if($lastMsg)
                            {{ \Illuminate\Support\Str::limit($lastMsg->message, 34) }}
                        @else
                            No messages yet
                        @endif
                    </div>
                </div>
                @if($item->last_message_at)
                    <span class="text-[10px] shrink-0" style="color: var(--color-muted);">{{ $item->last_message_at->diffForHumans(null, true) }}</span>
                @endif
            </a>
        @empty
            <div class="px-5 py-10 text-center text-sm" style="color: var(--color-muted);">
                No conversations yet.
                <br><a href="{{ route('chat.create') }}" class="font-medium" style="color: var(--color-ink);">Start one →</a>
            </div>
        @endforelse
    </div>
</div>
