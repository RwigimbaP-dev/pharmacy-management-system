<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PharmaCare — Pharmacy, doctors and patients, in sync</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased" style="background: var(--color-surface);" x-data="{ mobileNav: false }">

{{-- Nav --}}
<header class="sticky top-0 z-40 bg-white/85 backdrop-blur border-b border-[color:var(--color-line)]">
    <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <span class="w-8 h-8 rounded-full flex items-center justify-center" style="background: linear-gradient(135deg, var(--color-mint), var(--color-ink-2));">
                @include('partials.icon', ['name' => 'capsule', 'class' => 'w-4.5 h-4.5 text-white'])
            </span>
            <span class="font-display font-semibold text-lg" style="color: var(--color-ink);">PharmaCare</span>
        </a>

        <nav class="hidden md:flex items-center gap-8 text-sm font-medium" style="color: var(--color-muted);">
            <a href="#workflow" class="hover:text-[color:var(--color-ink)]">How it works</a>
            <a href="#roles" class="hover:text-[color:var(--color-ink)]">For your role</a>
            <a href="#trust" class="hover:text-[color:var(--color-ink)]">Why PharmaCare</a>
        </nav>

        <div class="flex items-center gap-3">
            <button class="md:hidden w-9 h-9 rounded-full flex items-center justify-center" style="color: var(--color-ink);" @click="mobileNav = !mobileNav">
                @include('partials.icon', ['name' => 'menu', 'class' => 'w-5 h-5'])
            </button>
            @auth
                <a href="{{ route('dashboard') }}" class="capsule-btn">
                    Go to dashboard
                    @include('partials.icon', ['name' => 'arrow-right', 'class' => 'w-4 h-4'])
                </a>
            @else
                <a href="{{ route('login') }}" class="hidden sm:inline text-sm font-semibold" style="color: var(--color-ink);">Log in</a>
                <a href="{{ route('register') }}" class="capsule-btn">Get started</a>
            @endauth
        </div>
    </div>

    <div x-show="mobileNav" x-cloak x-transition @click.outside="mobileNav = false"
         class="md:hidden border-t bg-white px-6 py-4 flex flex-col gap-4 text-sm font-medium" style="border-color: var(--color-line); color: var(--color-muted);">
        <a href="#workflow" @click="mobileNav = false" class="hover:text-[color:var(--color-ink)]">How it works</a>
        <a href="#roles" @click="mobileNav = false" class="hover:text-[color:var(--color-ink)]">For your role</a>
        <a href="#trust" @click="mobileNav = false" class="hover:text-[color:var(--color-ink)]">Why PharmaCare</a>
        @guest
            <a href="{{ route('login') }}" class="hover:text-[color:var(--color-ink)]">Log in</a>
        @endguest
    </div>
</header>

{{-- Hero --}}
<section class="relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none" style="background: radial-gradient(60% 50% at 85% 0%, rgba(0,211,127,0.10), transparent 70%);"></div>
    <div class="max-w-7xl mx-auto px-6 pt-16 pb-20 lg:pt-24 lg:pb-28 grid lg:grid-cols-2 gap-16 items-center relative">
        <div>
            <span class="badge-pill badge-ink mb-6">
                @include('partials.icon', ['name' => 'pulse', 'class' => 'w-3.5 h-3.5'])
                {{ $pharmacyCount > 0 ? $pharmacyCount . ' pharmacies · one platform' : 'Pharmacy · Care · Payments — one system' }}
            </span>
            <h1 class="font-display text-4xl sm:text-5xl leading-[1.08] font-semibold tracking-tight mb-6" style="color: var(--color-ink-3);">
                Every pharmacy near you,<br> in one capsule.
            </h1>
            <p class="text-lg leading-relaxed max-w-lg mb-9" style="color: var(--color-muted);">
                Choose a registered pharmacy, order its medicine, and see a doctor — all in one place. Pharmacies get live stock control, doctors get a booked calendar and secure chat, and patients get one account for all of it.
            </p>
            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('register') }}" class="capsule-btn text-base py-3.5 px-7">
                    Create a patient account
                    @include('partials.icon', ['name' => 'arrow-right', 'class' => 'w-4 h-4'])
                </a>
                <a href="{{ route('login') }}" class="capsule-btn-outline text-base py-3.5 px-7">
                    Staff log in
                </a>
            </div>

            <div class="flex flex-wrap items-center gap-x-8 gap-y-3 mt-12 text-sm" style="color: var(--color-muted);">
                <div class="flex items-center gap-2">
                    <span class="font-display text-xl font-semibold" style="color: var(--color-ink);">Many</span> pharmacies, one login
                </div>
                <div class="flex items-center gap-2">
                    <span class="font-display text-xl font-semibold" style="color: var(--color-ink);">Live</span> inventory &amp; chat
                </div>
                <div class="flex items-center gap-2">
                    <span class="font-display text-xl font-semibold" style="color: var(--color-ink);">Stripe</span>-secured payments
                </div>
            </div>
        </div>

        {{-- Visual: capsule pulse card --}}
        <div class="relative">
            <div class="card p-8" style="background: linear-gradient(165deg, var(--color-ink) 0%, var(--color-ink-2) 100%); border: none;">
                <div class="flex items-center justify-between mb-8">
                    <span class="text-white/60 text-xs font-medium tracking-wide uppercase">Today's flow</span>
                    <span class="badge-pill" style="background: rgba(0,211,127,0.16); color: var(--color-mint);">
                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span> Live
                    </span>
                </div>

                <svg viewBox="0 0 400 90" class="w-full h-20 mb-8">
                    <polyline points="0,45 60,45 85,10 110,80 135,45 400,45" fill="none" stroke="#00D37F" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" opacity="0.9"/>
                </svg>

                <div class="space-y-4">
                    <div class="flex items-center gap-3 text-white">
                        <span class="w-9 h-9 rounded-full flex items-center justify-center shrink-0" style="background: rgba(0,211,127,0.16);">
                            @include('partials.icon', ['name' => 'capsule', 'class' => 'w-4.5 h-4.5 text-[color:var(--color-mint)]'])
                        </span>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-medium">Patient picks Kigali Central Pharmacy</div>
                            <div class="text-xs text-white/50">Pharmacies · nearby &amp; open</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 text-white">
                        <span class="w-9 h-9 rounded-full flex items-center justify-center shrink-0" style="background: rgba(0,211,127,0.16);">
                            @include('partials.icon', ['name' => 'doctor', 'class' => 'w-4.5 h-4.5 text-[color:var(--color-mint)]'])
                        </span>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-medium">Dr. Amara books a 3:30pm slot</div>
                            <div class="text-xs text-white/50">Appointments · confirmed</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 text-white">
                        <span class="w-9 h-9 rounded-full flex items-center justify-center shrink-0" style="background: rgba(0,211,127,0.16);">
                            @include('partials.icon', ['name' => 'chat', 'class' => 'w-4.5 h-4.5 text-[color:var(--color-mint)]'])
                        </span>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-medium">Prescription sent over chat</div>
                            <div class="text-xs text-white/50">Messages · attachment</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 text-white">
                        <span class="w-9 h-9 rounded-full flex items-center justify-center shrink-0" style="background: rgba(0,211,127,0.16);">
                            @include('partials.icon', ['name' => 'capsule', 'class' => 'w-4.5 h-4.5 text-[color:var(--color-mint)]'])
                        </span>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-medium">Pharmacist fills &amp; deducts stock</div>
                            <div class="text-xs text-white/50">Inventory · auto-logged</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="absolute -bottom-6 -left-6 hidden sm:block card px-5 py-4">
                <div class="text-xs font-medium mb-1" style="color: var(--color-muted);">Order #PH-2291</div>
                <div class="flex items-center gap-2 data-mono text-sm font-medium" style="color: var(--color-ink);">
                    @include('partials.icon', ['name' => 'check', 'class' => 'w-4 h-4 text-[color:var(--color-mint)]'])
                    Paid &amp; dispensed
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Workflow --}}
<section id="workflow" class="max-w-7xl mx-auto px-6 py-20 lg:py-28">
    <div class="max-w-xl mb-14">
        <span class="badge-pill badge-mint mb-4">How it works</span>
        <h2 class="font-display text-3xl sm:text-4xl font-semibold tracking-tight" style="color: var(--color-ink-3);">
            Pick a pharmacy. Everything else follows.
        </h2>
    </div>

    <div class="grid md:grid-cols-4 gap-6 relative">
        <div class="hidden md:block absolute top-10 left-[12%] right-[12%] h-px" style="background: var(--color-line);"></div>

        @foreach([
            ['icon' => 'capsule', 'title' => 'Choose', 'body' => 'Browse registered pharmacies near you and pick the one you want to order from.'],
            ['icon' => 'calendar', 'title' => 'Book', 'body' => 'Find a verified doctor, check real availability, and book — payment is collected up front through Stripe.'],
            ['icon' => 'doctor', 'title' => 'Consult', 'body' => 'Doctor and patient message in real time, share files, and the visit is logged straight onto the patient\'s record.'],
            ['icon' => 'bag', 'title' => 'Fulfil', 'body' => 'The pharmacist fills the order against live stock; every unit in and out is tracked with a full audit trail.'],
        ] as $i => $step)
            <div class="relative card p-7">
                <div class="w-11 h-11 rounded-full flex items-center justify-center mb-5 relative z-10" style="background: var(--color-ink);">
                    @include('partials.icon', ['name' => $step['icon'], 'class' => 'w-5 h-5 text-[color:var(--color-mint)]'])
                </div>
                <div class="data-mono text-xs mb-2" style="color: var(--color-mint-dim);">STEP {{ $i + 1 }}</div>
                <h3 class="font-display text-xl font-semibold mb-2" style="color: var(--color-ink-3);">{{ $step['title'] }}</h3>
                <p class="text-sm leading-relaxed" style="color: var(--color-muted);">{{ $step['body'] }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Roles --}}
<section id="roles" class="py-20 lg:py-28" style="background: #fff; border-top: 1px solid var(--color-line); border-bottom: 1px solid var(--color-line);">
    <div class="max-w-7xl mx-auto px-6">
        <div class="max-w-xl mb-14">
            <span class="badge-pill badge-ink mb-4">Built for every seat</span>
            <h2 class="font-display text-3xl sm:text-4xl font-semibold tracking-tight" style="color: var(--color-ink-3);">
                Whoever you are here, it's built around your day.
            </h2>
        </div>

        <div class="grid lg:grid-cols-3 gap-6">
            @foreach([
                ['icon' => 'users', 'title' => 'Patients', 'body' => 'Choose from registered pharmacies, book a verified doctor, pay in one flow, and keep every prescription and chat in one place.', 'items' => ['Browse pharmacies and compare stock', 'Book & pay for appointments', 'Message your doctor directly']],
                ['icon' => 'doctor', 'title' => 'Doctors', 'body' => 'See your booked calendar, review patient history before a visit, and message patients without leaving the platform.', 'items' => ['Manage your availability', 'View linked patient records', 'Secure, logged messaging']],
                ['icon' => 'capsule', 'title' => 'Pharmacies', 'body' => 'Registered by an admin in minutes, then run independently — your own inventory, orders, and storefront on PharmaCare.', 'items' => ['Your own stock, batch & expiry tracking', 'Orders and refunds scoped to you', 'Revenue & inventory reports']],
            ] as $role)
                <div class="card p-8 flex flex-col">
                    <div class="w-11 h-11 rounded-full flex items-center justify-center mb-6" style="background: var(--color-surface);">
                        @include('partials.icon', ['name' => $role['icon'], 'class' => 'w-5 h-5 text-[color:var(--color-ink)]'])
                    </div>
                    <h3 class="font-display text-xl font-semibold mb-2" style="color: var(--color-ink-3);">{{ $role['title'] }}</h3>
                    <p class="text-sm leading-relaxed mb-6" style="color: var(--color-muted);">{{ $role['body'] }}</p>
                    <ul class="space-y-2.5 mt-auto pt-4 border-t" style="border-color: var(--color-line);">
                        @foreach($role['items'] as $item)
                            <li class="flex items-start gap-2.5 text-sm" style="color: var(--color-ink-3);">
                                <span class="w-4.5 h-4.5 rounded-full flex items-center justify-center shrink-0 mt-0.5" style="background: #e3fbf1;">
                                    @include('partials.icon', ['name' => 'check', 'class' => 'w-2.5 h-2.5 text-[#007a49]'])
                                </span>
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Trust / CTA --}}
<section id="trust" class="max-w-7xl mx-auto px-6 py-20 lg:py-28">
    <div class="card p-10 lg:p-14 text-center relative overflow-hidden" style="background: linear-gradient(160deg, var(--color-ink) 0%, var(--color-ink-2) 100%); border: none;">
        <div class="absolute -right-20 -top-20 w-72 h-72 rounded-full" style="background: radial-gradient(circle, rgba(0,211,127,0.16), transparent 70%);"></div>
        <h2 class="relative font-display text-3xl sm:text-4xl font-semibold text-white mb-4 tracking-tight">
            Bring your pharmacy online today.
        </h2>
        <p class="relative text-white/70 max-w-lg mx-auto mb-9">
            An admin registers your pharmacy in minutes — from there your team runs its own inventory, orders and refunds.
        </p>
        <div class="relative flex flex-wrap justify-center gap-4">
            <a href="{{ route('register') }}" class="capsule-btn text-base py-3.5 px-7">
                Create a patient account
                @include('partials.icon', ['name' => 'arrow-right', 'class' => 'w-4 h-4'])
            </a>
            <a href="{{ route('login') }}" class="capsule-btn-outline text-base py-3.5 px-7" style="background: transparent; border-color: rgba(255,255,255,0.25); color: #fff;">
                Staff log in
            </a>
        </div>
    </div>
</section>

{{-- Footer --}}
<footer class="border-t" style="border-color: var(--color-line);">
    <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <span class="w-7 h-7 rounded-full flex items-center justify-center" style="background: linear-gradient(135deg, var(--color-mint), var(--color-ink-2));">
                @include('partials.icon', ['name' => 'capsule', 'class' => 'w-4 h-4 text-white'])
            </span>
            <span class="font-display font-semibold" style="color: var(--color-ink);">PharmaCare</span>
        </a>
        <p class="text-sm" style="color: var(--color-muted);">© {{ date('Y') }} PharmaCare. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.13.5/cdn.min.js" defer></script>
</body>
</html>
