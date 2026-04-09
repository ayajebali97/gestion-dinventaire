@extends('layouts.saas')

@section('title', 'Tableau de bord')

@section('page_header')
    Tableau de bord
@endsection

@section('page_subheader')
    Synthèse de l’inventaire et alertes en temps réel.
@endsection

@section('content')
    @if($outOfStockCount > 0)
        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 flex flex-wrap items-center gap-3 text-red-900">
            <span class="text-xl">🔴</span>
            <div>
                <p class="font-semibold">Rupture ou stock nul</p>
                <p class="text-sm text-red-800">{{ $outOfStockCount }} référence(s) à réapprovisionner en urgence.</p>
            </div>
            <a href="{{ route('admin.stocks.index') }}" class="ml-auto text-sm font-medium underline hover:no-underline">Voir les stocks</a>
        </div>
    @elseif($lowStockCount > 0)
        <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 flex flex-wrap items-center gap-3 text-amber-900">
            <span class="text-xl">⚠️</span>
            <div>
                <p class="font-semibold">Seuil atteint ou dépassé</p>
                <p class="text-sm text-amber-800">{{ $lowStockCount }} produit(s) avec quantité ≤ seuil minimum (inclut les égalités).</p>
            </div>
            <a href="{{ route('admin.stocks.index') }}" class="ml-auto text-sm font-medium underline hover:no-underline">Détail</a>
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4 mb-10">
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200/80 hover:shadow-md transition-shadow">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Produits</p>
            <p class="mt-2 text-3xl font-bold text-slate-900 tabular-nums">{{ $productCount }}</p>
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-amber-200/80 hover:shadow-md transition-shadow">
            <p class="text-xs font-semibold uppercase tracking-wide text-amber-800">Alertes seuil</p>
            <p class="mt-2 text-3xl font-bold text-amber-900 tabular-nums">{{ $lowStockCount }}</p>
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-red-200/80 hover:shadow-md transition-shadow">
            <p class="text-xs font-semibold uppercase tracking-wide text-red-800">Rupture (≤ 0)</p>
            <p class="mt-2 text-3xl font-bold text-red-700 tabular-nums">{{ $outOfStockCount }}</p>
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200/80 hover:shadow-md transition-shadow">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Fournisseurs</p>
            <p class="mt-2 text-3xl font-bold text-slate-900 tabular-nums">{{ $supplierCount }}</p>
        </div>
    </div>

    <div class="grid gap-8 lg:grid-cols-2 mb-10">
        <section class="rounded-2xl border border-slate-200/80 bg-white shadow-sm overflow-hidden">
            <div class="border-b border-slate-100 px-6 py-4 flex justify-between items-center">
                <h2 class="font-semibold text-slate-900">Valeur inventaire</h2>
            </div>
            <div class="p-6 text-sm text-slate-600 space-y-2">
                <p>Valeur estimée : <strong class="text-slate-900 text-lg">{{ \App\Models\Product::formatDinar($inventory->total_value ?? 0) }}</strong></p>
                <p>Unités en stock : <strong class="text-slate-900">{{ $inventory->total_units ?? 0 }}</strong></p>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200/80 bg-white shadow-sm overflow-hidden">
            <div class="border-b border-slate-100 px-6 py-4">
                <h2 class="font-semibold text-slate-900">Produits à surveiller</h2>
            </div>
            <ul class="divide-y divide-slate-100 max-h-80 overflow-y-auto">
                @forelse ($lowStockProducts as $p)
                    <li class="px-6 py-3 flex justify-between items-center text-sm gap-4">
                        <span class="font-medium text-slate-800 truncate">{{ $p->name }}</span>
                        <span class="shrink-0 inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $p->quantity <= 0 ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-900' }}">
                            {{ $p->quantity }} / min {{ $p->minimum_stock_level }}
                        </span>
                    </li>
                @empty
                    <li class="px-6 py-8 text-slate-500 text-sm text-center">Aucune alerte — tous les produits sont au-dessus du seuil.</li>
                @endforelse
            </ul>
        </section>
    </div>

    <section class="rounded-2xl border border-slate-200/80 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-slate-100 px-6 py-4">
            <h2 class="font-semibold text-slate-900">Derniers mouvements</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-6 py-3 font-medium">Date</th>
                        <th class="px-6 py-3 font-medium">Produit</th>
                        <th class="px-6 py-3 font-medium">Type</th>
                        <th class="px-6 py-3 font-medium text-right">Qté</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recentMovements as $m)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-6 py-3 whitespace-nowrap text-slate-600">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-3 font-medium text-slate-900">{{ $m->product->name }}</td>
                            <td class="px-6 py-3">{{ $m->type === 'entry' ? 'Entrée' : 'Sortie' }}</td>
                            <td class="px-6 py-3 text-right tabular-nums">{{ $m->quantity }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-slate-500 text-center">Aucun mouvement enregistré.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
