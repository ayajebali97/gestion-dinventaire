@php
    $linkClass = function (string $pattern) {
        $base = 'flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition ';
        return $base . (request()->routeIs($pattern)
            ? 'bg-slate-700 text-white shadow-sm'
            : 'text-slate-300 hover:bg-slate-800/80 hover:text-white');
    };
@endphp

<aside class="hidden lg:flex lg:flex-col w-64 shrink-0 bg-slate-900 border-r border-slate-800 min-h-screen">
    <div class="h-16 flex items-center px-4 border-b border-slate-800">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-white font-semibold tracking-tight">
            @php
                $brandLogo = file_exists(public_path('logo.png')) ? asset('logo.png') : asset('logo.svg');
            @endphp
            <img src="{{ $brandLogo }}" alt="" class="h-9 w-9 object-contain rounded-lg shrink-0" width="36" height="36" />
            <span class="truncate">{{ config('app.name') }}</span>
        </a>
    </div>

    <nav class="flex-1 p-3 space-y-0.5 overflow-y-auto">
        <a href="{{ route('dashboard') }}" class="{{ $linkClass('dashboard') }}">
            <svg class="w-5 h-5 opacity-90 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
            Dashboard
        </a>
        <a href="{{ route('admin.products.index') }}" class="{{ $linkClass('admin.products.*') }}">
            <svg class="w-5 h-5 opacity-90 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            Produits
        </a>
        <a href="{{ route('admin.stocks.index') }}" class="{{ $linkClass('admin.stocks.*') }}">
            <svg class="w-5 h-5 opacity-90 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
            Stocks
        </a>
        <a href="{{ route('admin.suppliers.index') }}" class="{{ $linkClass('admin.suppliers.*') }}">
            <svg class="w-5 h-5 opacity-90 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Fournisseurs
        </a>
        <a href="{{ route('admin.stock-movements.index') }}" class="{{ $linkClass('admin.stock-movements.*') }}">
            <svg class="w-5 h-5 opacity-90 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
            Mouvements
        </a>
        <a href="{{ route('admin.categories.index') }}" class="{{ $linkClass('admin.categories.*') }}">
            <svg class="w-5 h-5 opacity-90 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            Catégories
        </a>
        <a href="{{ route('admin.reports.index') }}" class="{{ $linkClass('admin.reports.*') }}">
            <svg class="w-5 h-5 opacity-90 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            Rapports
        </a>
    </nav>

    <div class="p-3 border-t border-slate-800">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Déconnexion
            </button>
        </form>
    </div>
</aside>

<!-- Mobile drawer: simple top bar only; full nav in navbar dropdown could be added later -->
<div class="lg:hidden fixed bottom-0 left-0 right-0 z-40 bg-slate-900 border-t border-slate-800 flex justify-around py-2 text-[10px] text-slate-400">
    <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-0.5 {{ request()->routeIs('dashboard') ? 'text-indigo-400' : '' }}">
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
        Accueil
    </a>
    <a href="{{ route('admin.products.index') }}" class="flex flex-col items-center gap-0.5 {{ request()->routeIs('admin.products.*') ? 'text-indigo-400' : '' }}">
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 2L4.5 7.5h3V15h5V7.5h3L10 2z" clip-rule="evenodd"/></svg>
        CRUD
    </a>
    <a href="{{ route('admin.stocks.index') }}" class="flex flex-col items-center gap-0.5 {{ request()->routeIs('admin.stocks.*') ? 'text-indigo-400' : '' }}">
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/></svg>
        Stock
    </a>
    <a href="{{ route('admin.stock-movements.index') }}" class="flex flex-col items-center gap-0.5 {{ request()->routeIs('admin.stock-movements.*') ? 'text-indigo-400' : '' }}">
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M10 3.5a1.5 1.5 0 013 0V7h1V3.5a2.5 2.5 0 00-5 0V7h1V3.5zM5.5 10a.5.5 0 01.5-.5h8a.5.5 0 01.5.5v1a.5.5 0 01-.5.5H6a.5.5 0 01-.5-.5v-1z"/></svg>
        Mvts
    </a>
</div>
