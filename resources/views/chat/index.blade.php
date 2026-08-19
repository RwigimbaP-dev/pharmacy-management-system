@extends('layouts.app')
@section('title', 'Messages — PharmaCare')
@section('content')
<div class="mb-6">
    <h1 class="font-display text-2xl font-semibold tracking-tight" style="color: var(--color-ink-3);">Messages</h1>
    <p class="text-sm mt-1" style="color: var(--color-muted);">Reach doctors, pharmacies, patients and admins directly.</p>
</div>

<div class="flex flex-col lg:flex-row gap-6">
    @include('chat._sidebar')

    <div class="flex-1 card flex flex-col items-center justify-center py-24 text-center px-6">
        <div class="w-14 h-14 rounded-full flex items-center justify-center mb-5" style="background: var(--color-surface);">
            @include('partials.icon', ['name' => 'chat', 'class' => 'w-6 h-6 text-[color:var(--color-ink)]'])
        </div>
        <h2 class="font-display text-lg font-semibold mb-1.5" style="color: var(--color-ink-3);">Select a conversation</h2>
        <p class="text-sm max-w-xs mb-5" style="color: var(--color-muted);">
            Choose someone from the list, or start a new conversation.
        </p>
        <a href="{{ route('chat.create') }}" class="capsule-btn text-xs">
            @include('partials.icon', ['name' => 'plus', 'class' => 'w-3.5 h-3.5'])
            New message
        </a>
    </div>
</div>
@endsection
