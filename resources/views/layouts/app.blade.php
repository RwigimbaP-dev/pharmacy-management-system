<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'PharmaCare'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased" x-data="{ sidebarOpen: false }" x-cloak>
@php
    $user = auth()->user();
    $role = $user->role ?? null;

    $nav = collect([
        ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'grid', 'show' => true],
        ['label' => 'Medicines', 'route' => 'medicines.index', 'icon' => 'capsule', 'show' => in_array($role, ['admin','pharmacist'])],
        ['label' => 'Orders', 'route' => 'orders.manage.index', 'icon' => 'bag', 'show' => in_array($role, ['admin','pharmacist'])],
        ['label' => 'Pharmacies', 'route' => 'pharmacies.index', 'icon' => 'capsule', 'show' => in_array($role, ['admin','patient','doctor'])],
        ['label' => 'Cart', 'route' => 'cart.index', 'icon' => 'bag', 'show' => $role === 'patient'],
        ['label' => 'My Orders', 'route' => 'orders.index', 'icon' => 'bag', 'show' => $role === 'patient'],
        ['label' => 'Doctors', 'route' => 'doctors.index', 'icon' => 'doctor', 'show' => in_array($role, ['admin','patient'])],
        ['label' => 'Patients', 'route' => 'patients.index', 'icon' => 'users', 'show' => in_array($role, ['admin','pharmacist','doctor'])],
        ['label' => 'Appointments', 'route' => 'appointments.index', 'icon' => 'calendar', 'show' => true],
        ['label' => 'Messages', 'route' => 'chat.index', 'icon' => 'chat', 'show' => true],
        ['label' => 'Reports', 'route' => 'reports.dashboard', 'icon' => 'chart', 'show' => in_array($role, ['admin','pharmacist'])],
    ])->filter(fn ($item) => $item['show']);
@endphp

<div class="min-h-screen flex">
    {{-- Sidebar --}}
    <aside class="fixed inset-y-0 left-0 z-40 w-64 flex-col
                   bg-[color:var(--color-ink)] text-white
                   transform transition-transform duration-200
                   -translate-x-full lg:translate-x-0 lg:flex"
           :class="sidebarOpen ? 'translate-x-0 flex' : ''">
        <div class="h-16 flex items-center gap-2.5 px-6 border-b border-white/10 shrink-0">
            <span class="w-8 h-8 rounded-full flex items-center justify-center"
                  style="background: linear-gradient(135deg, var(--color-mint), var(--color-ink-2));">
                @include('partials.icon', ['name' => 'capsule', 'class' => 'w-4.5 h-4.5 text-white'])
            </span>
            <span class="font-display font-semibold text-[1.05rem] tracking-tight">PharmaCare</span>
        </div>

        <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-1">
            @foreach($nav as $item)
                <a href="{{ route($item['route']) }}"
                   class="nav-link {{ request()->routeIs($item['route']) || request()->routeIs(explode('.', $item['route'])[0].'.*') ? 'active' : '' }}">
                    @include('partials.icon', ['name' => $item['icon'], 'class' => 'w-4.5 h-4.5 shrink-0'])
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="px-4 py-4 border-t border-white/10">
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-2 py-2 rounded-xl hover:bg-white/5 transition-colors">
                @if($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" class="w-9 h-9 rounded-full object-cover shrink-0" alt="{{ $user->name }}">
                @else
                    <div class="w-9 h-9 rounded-full flex items-center justify-center font-display font-semibold text-sm shrink-0"
                         style="background: rgba(0,211,127,0.16); color: var(--color-mint);">
                        {{ strtoupper(substr($user->name ?? '?', 0, 1)) }}
                    </div>
                @endif
                <div class="min-w-0">
                    <div class="text-sm font-medium truncate">{{ $user->name ?? 'Guest' }}</div>
                    <div class="text-xs text-white/50 capitalize">{{ $role }}</div>
                </div>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="nav-link w-full text-left">
                    @include('partials.icon', ['name' => 'logout', 'class' => 'w-4.5 h-4.5'])
                    Log out
                </button>
            </form>
        </div>
    </aside>

    <div class="fixed inset-0 bg-black/40 z-30 lg:hidden" x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"></div>

    {{-- Main column --}}
    <div class="flex-1 flex flex-col min-w-0 lg:pl-64">
        <header class="sticky top-0 z-20 h-16 bg-white/90 backdrop-blur border-b border-[color:var(--color-line)] flex items-center gap-4 px-4 sm:px-6">
            <button class="lg:hidden text-[color:var(--color-ink)]" @click="sidebarOpen = true">
                @include('partials.icon', ['name' => 'menu', 'class' => 'w-6 h-6'])
            </button>

            <div class="hidden sm:flex items-center gap-2 flex-1 max-w-sm bg-[color:var(--color-surface)] border border-[color:var(--color-line)] rounded-full px-4 py-2 text-sm text-[color:var(--color-muted)]">
                @include('partials.icon', ['name' => 'search', 'class' => 'w-4 h-4'])
                <span>Search medicines, doctors, patients…</span>
            </div>

            <div class="flex-1 sm:hidden"></div>

            <button class="w-9 h-9 rounded-full flex items-center justify-center text-[color:var(--color-ink)] hover:bg-[color:var(--color-surface)]">
                @include('partials.icon', ['name' => 'bell', 'class' => 'w-5 h-5'])
            </button>

            <span class="badge-pill badge-mint">
                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                {{ ucfirst($role) }}
            </span>
        </header>

        <main class="flex-1 px-4 sm:px-6 lg:px-8 py-8 max-w-7xl w-full mx-auto">
            @if (session('success'))
                <div class="mb-5 flex items-center gap-2 px-4 py-3 rounded-xl bg-[#e3fbf1] text-[#007a49] text-sm font-medium">
                    @include('partials.icon', ['name' => 'check', 'class' => 'w-4 h-4 shrink-0'])
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-5 px-4 py-3 rounded-xl bg-[#fbe6e6] text-[#a72d2d] text-sm">
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            {{ $slot ?? '' }}
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.13.5/cdn.min.js" defer></script>
</body>
</html>
