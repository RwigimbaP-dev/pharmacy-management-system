@extends('layouts.app')
@section('content')
<div class="card p-8 max-w-lg mx-auto text-center">
    <div class="text-5xl mb-4">✅</div>
    <h1 class="font-display text-2xl font-semibold tracking-tight mb-2 text-[color:var(--color-ink-3)]">Payment Successful</h1>
    <p class="text-gray-600 mb-6">
        Thanks — we're confirming your payment now. It'll be reflected in a moment once Stripe notifies us.
    </p>
    <a href="{{ route('dashboard') }}" class="capsule-btn">Back to Dashboard</a>
</div>
@endsection
