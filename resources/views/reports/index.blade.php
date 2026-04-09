@extends('layouts.saas')

@section('title', 'Rapports')

@section('page_header')
    Rapports et statistiques
@endsection

@section('page_subheader')
    Données calculées en temps réel (interface web). Les mêmes agrégats sont exposés via l’API authentifiée.
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-3 mb-10">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Valeur totale inventaire</p>
            <p class="text-2xl font-semibold">{{ \App\Models\Product::formatDinar($inventory->total_value ?? 0) }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Réf. produits</p>
            <p class="text-2xl font-semibold">{{ $inventory->total_products ?? 0 }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Mouvements (cumul)</p>
            <p class="text-sm text-gray-700">Entrées : <strong>{{ $movementSummary['entries'] }}</strong></p>
            <p class="text-sm text-gray-700">Sorties : <strong>{{ $movementSummary['exits'] }}</strong></p>
        </div>
    </div>

    <section class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden mb-10">
        <div class="border-b border-gray-100 px-5 py-3 font-medium">Stock par catégorie</div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left text-gray-600">
                    <tr>
                        <th class="px-4 py-2">Catégorie</th>
                        <th class="px-4 py-2 text-right">Produits</th>
                        <th class="px-4 py-2 text-right">Quantité</th>
                        <th class="px-4 py-2 text-right">Valeur</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($byCategory as $row)
                        <tr>
                            <td class="px-4 py-2">{{ $row->category }}</td>
                            <td class="px-4 py-2 text-right">{{ $row->product_count }}</td>
                            <td class="px-4 py-2 text-right">{{ $row->total_quantity }}</td>
                            <td class="px-4 py-2 text-right">{{ \App\Models\Product::formatDinar($row->total_value ?? 0) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="rounded-xl border border-amber-200 bg-amber-50/30 shadow-sm overflow-hidden">
        <div class="border-b border-amber-200 px-5 py-3 font-medium text-amber-900">Produits sous le seuil minimum</div>
        <ul class="divide-y divide-amber-100 max-h-96 overflow-y-auto">
            @forelse ($lowStock as $p)
                <li class="px-5 py-3 flex flex-wrap justify-between gap-2 text-sm">
                    <span class="font-medium">{{ $p->name }}</span>
                    <span class="text-amber-800">{{ $p->quantity }} unités (seuil {{ $p->minimum_stock_level }}) — {{ $p->category->name }}</span>
                </li>
            @empty
                <li class="px-5 py-6 text-gray-600 text-sm">Aucune alerte.</li>
            @endforelse
        </ul>
    </section>
@endsection
