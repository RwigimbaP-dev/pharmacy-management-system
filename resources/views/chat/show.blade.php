@extends('layouts.app')
@section('title', 'Chat — PharmaCare')
@section('content')
@php
    $me = auth()->user();
    $other = $conversation->otherUser($me);
    $subtitle = match(true) {
        $other->isDoctor() => $other->doctor->specialization ?? 'Doctor',
        $other->isPharmacist() => $other->pharmacy->name ?? 'Pharmacist',
        default => ucfirst($other->role),
    };
@endphp

<div class="mb-6">
    <a href="{{ route('chat.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium mb-1" style="color: var(--color-muted);">
        @include('partials.icon', ['name' => 'arrow-right', 'class' => 'w-3.5 h-3.5 rotate-180'])
        All messages
    </a>
</div>

<div class="flex flex-col lg:flex-row gap-6">
    <div class="hidden lg:block">
        @include('chat._sidebar')
    </div>

    <div class="flex-1 card flex flex-col" style="height: calc(100vh - 12rem); min-height: 32rem;">
        {{-- Thread header --}}
        <div class="flex items-center gap-3 px-5 py-4 border-b" style="border-color: var(--color-line);">
            <div class="w-10 h-10 rounded-full flex items-center justify-center font-display font-semibold text-sm shrink-0"
                 style="background: var(--color-ink); color: var(--color-mint);">
                {{ strtoupper(substr($other->name ?? '?', 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <div class="text-sm font-semibold truncate" style="color: var(--color-ink-3);">
                    {{ $other->name }}
                </div>
                <div class="text-xs" style="color: var(--color-muted);">{{ $subtitle }}</div>
            </div>
        </div>

        {{-- Messages --}}
        <div id="messages" class="flex-1 overflow-y-auto px-5 py-5 space-y-4" style="background: var(--color-surface);">
            @php $lastDate = null; @endphp
            @forelse ($conversation->messages as $msg)
                @php $mine = $msg->sender_id === auth()->id(); $msgDate = $msg->created_at->toDateString(); @endphp

                @if($msgDate !== $lastDate)
                    <div class="flex items-center justify-center my-2">
                        <span class="text-[11px] font-medium px-3 py-1 rounded-full bg-white" style="color: var(--color-muted); border: 1px solid var(--color-line);">
                            {{ $msg->created_at->isToday() ? 'Today' : $msg->created_at->format('M j, Y') }}
                        </span>
                    </div>
                    @php $lastDate = $msgDate; @endphp
                @endif

                <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}" data-message>
                    <div class="max-w-[75%] {{ $mine ? 'items-end' : 'items-start' }} flex flex-col gap-1">
                        <div class="px-4 py-2.5 text-sm leading-relaxed"
                             style="{{ $mine
                                ? 'background: linear-gradient(135deg, var(--color-ink) 0%, var(--color-ink-2) 100%); color: #fff; border-radius: 1.1rem 1.1rem 0.2rem 1.1rem;'
                                : 'background: #fff; color: var(--color-ink-3); border: 1px solid var(--color-line); border-radius: 1.1rem 1.1rem 1.1rem 0.2rem;' }}">
                            @if($msg->message)
                                <span>{{ $msg->message }}</span>
                            @endif
                            @if($msg->attachment)
                                <a href="{{ route('chat.attachment', $msg) }}" class="flex items-center gap-1.5 mt-1.5 text-xs underline underline-offset-2 {{ $mine ? 'text-white/90' : '' }}" style="{{ !$mine ? 'color: var(--color-ink);' : '' }}">
                                    @include('partials.icon', ['name' => 'paperclip', 'class' => 'w-3.5 h-3.5'])
                                    Attachment
                                </a>
                            @endif
                        </div>
                        <span class="text-[10px] px-1" style="color: var(--color-muted);">{{ $msg->created_at->format('H:i') }}</span>
                    </div>
                </div>
            @empty
                <div class="h-full flex flex-col items-center justify-center text-center py-16">
                    <p class="text-sm" style="color: var(--color-muted);">No messages yet — say hello.</p>
                </div>
            @endforelse
        </div>

        {{-- Composer --}}
        <form id="chat-form" class="flex items-center gap-2 px-4 py-3 border-t" style="border-color: var(--color-line);" enctype="multipart/form-data">
            @csrf
            <label class="w-9 h-9 rounded-full flex items-center justify-center shrink-0 cursor-pointer hover:bg-[color:var(--color-surface)]" style="color: var(--color-muted);">
                @include('partials.icon', ['name' => 'paperclip', 'class' => 'w-4.5 h-4.5'])
                <input type="file" name="attachment" id="attachment-input" class="hidden" accept=".jpg,.jpeg,.png,.pdf">
            </label>
            <span id="attachment-name" class="text-xs hidden" style="color: var(--color-mint-dim);"></span>
            <input type="text" name="message" id="message-input" placeholder="Type a message…"
                   class="flex-1 bg-transparent text-sm outline-none px-2 py-2">
            <button type="submit" class="w-10 h-10 rounded-full flex items-center justify-center text-white shrink-0"
                    style="background: var(--color-ink);">
                @include('partials.icon', ['name' => 'send', 'class' => 'w-4 h-4'])
            </button>
        </form>
    </div>
</div>

<script>
(function () {
    const messagesBox = document.getElementById('messages');
    const form = document.getElementById('chat-form');
    const input = document.getElementById('message-input');
    const attachmentInput = document.getElementById('attachment-input');
    const attachmentName = document.getElementById('attachment-name');
    const meId = {{ auth()->id() }};

    messagesBox.scrollTop = messagesBox.scrollHeight;

    attachmentInput.addEventListener('change', () => {
        if (attachmentInput.files.length) {
            attachmentName.textContent = attachmentInput.files[0].name;
            attachmentName.classList.remove('hidden');
        }
    });

    function bubble(message, mine) {
        const wrap = document.createElement('div');
        wrap.className = `flex ${mine ? 'justify-end' : 'justify-start'}`;
        wrap.dataset.message = '';
        const bg = mine
            ? 'background: linear-gradient(135deg, var(--color-ink) 0%, var(--color-ink-2) 100%); color: #fff; border-radius: 1.1rem 1.1rem 0.2rem 1.1rem;'
            : 'background: #fff; color: var(--color-ink-3); border: 1px solid var(--color-line); border-radius: 1.1rem 1.1rem 1.1rem 0.2rem;';
        wrap.innerHTML = `
            <div class="max-w-[75%] flex flex-col gap-1 ${mine ? 'items-end' : 'items-start'}">
                <div class="px-4 py-2.5 text-sm leading-relaxed" style="${bg}">${message.message ? message.message.replace(/</g, '&lt;') : ''}</div>
                <span class="text-[10px] px-1" style="color: var(--color-muted);">${new Date(message.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</span>
            </div>`;
        return wrap;
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(form);
        if (!formData.get('message') && !attachmentInput.files.length) return;

        const res = await fetch("{{ route('chat.send', $conversation) }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: formData,
        });
        if (!res.ok) return;
        const data = await res.json();
        messagesBox.appendChild(bubble(data, true));
        messagesBox.scrollTop = messagesBox.scrollHeight;
        input.value = '';
        attachmentInput.value = '';
        attachmentName.classList.add('hidden');
    });

    if (window.Echo) {
        window.Echo.private(`chat.{{ $conversation->id }}`)
            .listen('.message.sent', (e) => {
                if (e.sender_id !== meId) {
                    messagesBox.appendChild(bubble(e, false));
                    messagesBox.scrollTop = messagesBox.scrollHeight;
                }
            });
    }
})();
</script>
@endsection
