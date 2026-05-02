<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data x-bind:data-theme="$store.theme.current">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Budget Monitor') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="background: var(--bg-base); color: var(--text-primary); margin: 0; min-height: 100vh;">
    <div class="flex min-h-screen" x-data="{ sidebarOpen: false }">
        {{-- Sidebar overlay on mobile --}}
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-40 md:hidden" style="background: rgba(0,0,0,0.5); -webkit-backdrop-filter: blur(4px); backdrop-filter: blur(4px);"></div>

        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-60 transform transition-transform duration-200 md:translate-x-0 md:static md:inset-auto flex flex-col" style="background: var(--bg-glass); border-right: 1px solid var(--border-glass); -webkit-backdrop-filter: var(--blur-glass); backdrop-filter: var(--blur-glass);">
            <div class="p-5 flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background: var(--accent-primary);">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <span class="font-bold text-sm" style="color: var(--text-primary);">Budget Monitor</span>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs('dashboard') ? 'font-semibold' : '' }}" style="{{ request()->routeIs('dashboard') ? 'background: var(--bg-glass-hover); color: var(--accent-primary);' : 'color: var(--text-muted);' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                    Dashboard
                </a>
                @can('allocate_funds')
                <a href="{{ route('budget.allocate') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs('budget.allocate*') ? 'font-semibold' : '' }}" style="{{ request()->routeIs('budget.allocate*') ? 'background: var(--bg-glass-hover); color: var(--accent-primary);' : 'color: var(--text-muted);' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    Allocate
                </a>
                @endcan
                <a href="{{ route('budget.track', ['sector' => \App\Models\Sector::first()?->id ?? 1]) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs('budget.track*') ? 'font-semibold' : '' }}" style="{{ request()->routeIs('budget.track*') ? 'background: var(--bg-glass-hover); color: var(--accent-primary);' : 'color: var(--text-muted);' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                    Track
                </a>
                @role('super_admin')
                <div class="pt-4 pb-2 px-3">
                    <p class="text-xs uppercase tracking-wider font-semibold" style="color: var(--text-muted);">Admin</p>
                </div>
                <a href="{{ route('admin.sectors') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors" style="{{ request()->routeIs('admin.sectors*') ? 'background: var(--bg-glass-hover); color: var(--accent-primary);' : 'color: var(--text-muted);' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                    Sectors
                </a>
                <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors" style="{{ request()->routeIs('admin.users*') ? 'background: var(--bg-glass-hover); color: var(--accent-primary);' : 'color: var(--text-muted);' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    Users
                </a>
                <a href="{{ route('admin.cycles') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors" style="{{ request()->routeIs('admin.cycles*') ? 'background: var(--bg-glass-hover); color: var(--accent-primary);' : 'color: var(--text-muted);' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    Cycles
                </a>
                <a href="{{ route('admin.reports') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors" style="{{ request()->routeIs('admin.reports*') ? 'background: var(--bg-glass-hover); color: var(--accent-primary);' : 'color: var(--text-muted);' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    Reports
                </a>
                @endrole
            </nav>

            <div class="p-4 border-t" style="border-color: var(--border-glass);">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold" style="background: var(--accent-primary); color: white;">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium truncate" style="color: var(--text-primary);">{{ auth()->user()->name }}</p>
                        <p class="text-xs truncate" style="color: var(--text-muted);">{{ auth()->user()->roles->first()?->name ?? 'user' }}</p>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Main content area --}}
        <div class="flex-1 flex flex-col min-h-screen md:ml-0">
            {{-- Topbar --}}
            <header class="sticky top-0 z-30 flex items-center gap-4 px-4 md:px-6 py-3" style="background: var(--bg-glass); border-bottom: 1px solid var(--border-glass); -webkit-backdrop-filter: var(--blur-glass); backdrop-filter: var(--blur-glass);">
                <button @click="sidebarOpen = !sidebarOpen" class="md:hidden p-2 rounded-lg" style="color: var(--text-muted);">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                </button>

                <h1 class="text-lg font-semibold flex-1" style="color: var(--text-primary);">
                    @yield('page-title', 'Dashboard')
                </h1>

                @php $activeCycle = \App\Models\BudgetCycle::where('is_active', true)->first(); @endphp
                @if($activeCycle)
                    <span class="hidden sm:inline-flex items-center px-3 py-1 rounded-full text-xs font-medium" style="background: var(--accent-secondary); color: white;">
                        {{ $activeCycle->name }}
                    </span>
                @endif

                <x-notification-bell />
                <x-theme-switcher />

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="p-2 rounded-lg text-sm transition-colors" style="color: var(--text-muted);"
                        onmouseover="this.style.background='var(--bg-glass-hover)'"
                        onmouseout="this.style.background='transparent'">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    </button>
                </form>
            </header>

            {{-- Page content --}}
            <main class="flex-1 p-4 md:p-6 animate-fade-in">
                @yield('content')
            </main>
        </div>
    </div>

    <x-toast />
</body>
</html>
