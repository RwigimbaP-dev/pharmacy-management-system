<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register — PharmaCare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
<div class="min-h-screen flex">

    <div class="hidden lg:flex lg:w-[44%] relative overflow-hidden flex-col justify-between p-12"
         style="background: linear-gradient(160deg, var(--color-ink) 0%, var(--color-ink-2) 100%);">
        <div class="absolute -right-24 -top-24 w-96 h-96 rounded-full" style="background: radial-gradient(circle, rgba(0,211,127,0.18), transparent 70%);"></div>
        <div class="absolute -left-16 bottom-0 w-72 h-72 rounded-full" style="background: radial-gradient(circle, rgba(0,211,127,0.10), transparent 70%);"></div>

        <a href="{{ route('home') }}" class="relative flex items-center gap-2.5 text-white">
            <span class="w-9 h-9 rounded-full flex items-center justify-center" style="background: linear-gradient(135deg, var(--color-mint), #ffffff33);">
                @include('partials.icon', ['name' => 'capsule', 'class' => 'w-5 h-5 text-white'])
            </span>
            <span class="font-display font-semibold text-lg">PharmaCare</span>
        </a>

        <div class="relative text-white">
            <h1 class="font-display text-4xl leading-tight font-semibold mb-4">
                Your care team, one message away.
            </h1>
            <p class="text-white/70 max-w-sm leading-relaxed">
                Book real doctors, order verified medicine, and keep every prescription and appointment in a single, secure place.
            </p>
        </div>

        <div class="relative flex items-center gap-6 text-white/50 text-xs">
            <span>© {{ date('Y') }} PharmaCare</span>
            <span class="w-1 h-1 rounded-full bg-white/30"></span>
            <span>Trusted care infrastructure</span>
        </div>
    </div>

    <div class="flex-1 flex items-center justify-center p-6 sm:p-12">
        <div class="w-full max-w-sm">
            <div class="lg:hidden flex items-center gap-2.5 mb-8 justify-center">
                <span class="w-8 h-8 rounded-full flex items-center justify-center" style="background: linear-gradient(135deg, var(--color-mint), var(--color-ink-2));">
                    @include('partials.icon', ['name' => 'capsule', 'class' => 'w-4.5 h-4.5 text-white'])
                </span>
                <span class="font-display font-semibold text-lg" style="color: var(--color-ink);">PharmaCare</span>
            </div>

            <h2 class="font-display text-2xl font-semibold mb-1" style="color: var(--color-ink-3);">Create your account</h2>
            <p class="text-sm mb-6" style="color: var(--color-muted);">Patient accounts — free, takes under a minute.</p>

            @if ($errors->any())
                <div class="mb-5 px-4 py-3 rounded-xl bg-[#fbe6e6] text-[#a72d2d] text-sm">
                    <ul class="list-disc pl-4 space-y-0.5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="field-label">Full name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus class="field-input">
                </div>
                <div>
                    <label class="field-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="field-input">
                </div>
                <div>
                    <label class="field-label">Phone (optional)</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="field-input">
                </div>
                <div>
                    <label class="field-label">Password</label>
                    <input type="password" name="password" required minlength="10" class="field-input">
                    <p class="text-xs mt-1" style="color: var(--color-muted);">At least 10 characters.</p>
                </div>
                <div>
                    <label class="field-label">Confirm password</label>
                    <input type="password" name="password_confirmation" required class="field-input">
                </div>
                <button class="capsule-btn w-full py-3 mt-2">
                    Create account
                    @include('partials.icon', ['name' => 'arrow-right', 'class' => 'w-4 h-4'])
                </button>
            </form>

            <p class="text-sm text-center mt-6" style="color: var(--color-muted);">
                Already have an account? <a href="{{ route('login') }}" class="font-semibold" style="color: var(--color-ink);">Log in</a>
            </p>
        </div>
    </div>
</div>
</body>
</html>
