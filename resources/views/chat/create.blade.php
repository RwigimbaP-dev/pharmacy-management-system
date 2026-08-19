@extends('layouts.app')
@section('title', 'New Message — PharmaCare')
@section('content')
<a href="{{ route('chat.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium mb-4" style="color: var(--color-muted);">
    @include('partials.icon', ['name' => 'arrow-right', 'class' => 'w-3.5 h-3.5 rotate-180'])
    Messages
</a>

<h1 class="font-display text-2xl font-semibold tracking-tight mb-1" style="color: var(--color-ink-3);">New Message</h1>
<p class="text-sm mb-6" style="color: var(--color-muted);">Browse or search for a doctor, pharmacy, patient or admin to start a conversation.</p>

<form method="GET" class="card p-4 mb-6 flex items-center gap-3">
    <div class="flex items-center gap-2 flex-1 px-3 py-2 rounded-lg" style="background: var(--color-surface); border: 1.5px solid var(--color-line);">
        @include('partials.icon', ['name' => 'search', 'class' => 'w-4 h-4 text-[color:var(--color-muted)]'])
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name..." autofocus class="bg-transparent flex-1 text-sm outline-none">
    </div>
    <button class="capsule-btn-outline">Search</button>
</form>

<div class="card divide-y" style="border-color: var(--color-line);">
    @forelse($results as $user)
        <form method="POST" action="{{ route('chat.start', $user) }}" class="flex items-center gap-3 px-5 py-3.5">
            @csrf
            <div class="w-10 h-10 rounded-full flex items-center justify-center font-display font-semibold text-sm shrink-0"
                 style="background: var(--color-ink); color: var(--color-mint);">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <div class="text-sm font-medium truncate" style="color: var(--color-ink-3);">{{ $user->name }}</div>
                <div class="text-xs" style="color: var(--color-muted);">
                    {{ ucfirst($user->role) }}
                    @if($user->isPharmacist() && $user->pharmacy) · {{ $user->pharmacy->name }} @endif
                </div>
            </div>
            <button class="capsule-btn-outline text-xs">Message</button>
        </form>
    @empty
        @if(request()->filled('search'))
            <div class="px-5 py-10 text-center text-sm" style="color: var(--color-muted);">
                No one matched "{{ request('search') }}" that you're able to message.
            </div>
        @else
            <div class="px-5 py-10 text-center text-sm" style="color: var(--color-muted);">
                There's no one you're currently able to message. Try searching by name, or check back once patients have orders with your pharmacy.
            </div>
        @endif
    @endforelse
</div>
@endsection