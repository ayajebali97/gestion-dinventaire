@php
    $low = $inventoryLowStockCount ?? (auth()->check() ? \App\Models\Product::lowStockCount() : 0);
    $out = $inventoryOutOfStockCount ?? (auth()->check() ? \App\Models\Product::outOfStockCount() : 0);
@endphp

<header class="sticky top-0 z-30 h-16 shrink-0 flex items-center justify-between gap-4 px-4 sm:px-6 lg:px-8 bg-white/90 backdrop-blur border-b border-slate-200/80">
    <div class="flex items-center gap-3 min-w-0 lg:hidden">
        @php
            $brandLogo = file_exists(public_path('logo.png')) ? asset('logo.png') : asset('logo.svg');
        @endphp
        <a href="{{ route('dashboard') }}" class="shrink-0">
            <img src="{{ $brandLogo }}" alt="" class="h-9 w-9 object-contain rounded-lg" width="36" height="36" />
        </a>
        <span class="font-semibold text-slate-900 truncate">{{ config('app.name') }}</span>
    </div>

    <div class="hidden lg:block flex-1 max-w-xl">
        <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Espace inventaire</p>
        <p class="text-sm text-slate-800 truncate">{{ now()->translatedFormat('l d F Y') }}</p>
    </div>

    <div class="flex items-center gap-2 sm:gap-4">
        @if($low > 0 || $out > 0)
            <a href="{{ route('admin.stocks.index') }}"
               class="relative inline-flex items-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-xs sm:text-sm font-medium text-amber-900 hover:bg-amber-100 transition"
               title="Alertes stock">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-red-500"></span>
                </span>
                <span class="hidden sm:inline">Alertes</span>
                <span class="rounded-full bg-red-600 text-white text-xs font-bold px-2 py-0.5 min-w-[1.25rem] text-center">{{ $low }}</span>
            </a>
        @else
            <span class="hidden sm:inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-600">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Stock OK
            </span>
        @endif

        <div x-data="{ open: false }" class="relative">
            <button type="button" @click="open = !open" @click.away="open = false"
                    class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white pl-2 pr-3 py-1.5 text-sm font-medium text-slate-800 hover:border-slate-300 hover:bg-slate-50 transition">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-100 text-indigo-700 text-xs font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>
                <span class="hidden sm:inline max-w-[8rem] truncate">{{ auth()->user()->name }}</span>
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="open" x-transition
                 class="absolute right-0 mt-2 w-52 rounded-xl border border-slate-200 bg-white py-1 shadow-lg z-50"
                 style="display: none;">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50">Mon profil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50">Déconnexion</button>
                </form>
            </div>
        </div>
    </div>
</header>
