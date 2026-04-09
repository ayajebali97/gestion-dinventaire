@extends('layouts.saas')

@section('title', 'Niveaux de stock')

@section('page_header')
    Niveaux de stock
@endsection

@section('page_subheader')
    Vue synthétique des quantités, seuils et alertes (🔴 sous seuil ou rupture).
@endsection

@section('content')
    <div class="mb-4 flex flex-wrap gap-3">
        <a href="{{ route('admin.stock-movements.create') }}" class="inline-flex items-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
            + Mouvement de stock
        </a>
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
            Gérer les produits
        </a>
    </div>

    <div class="rounded-2xl border border-slate-200/80 bg-white shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Produit</th>
                        <th class="px-4 py-3 font-semibold">Catégorie</th>
                        <th class="px-4 py-3 font-semibold">Fournisseur</th>
                        <th class="px-4 py-3 font-semibold text-right">Quantité</th>
                        <th class="px-4 py-3 font-semibold text-right">Seuil min.</th>
                        <th class="px-4 py-3 font-semibold">Statut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($products as $product)
                        <tr class="{{ $product->isLowStock() ? 'bg-amber-50/60' : '' }} hover:bg-slate-50/80">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $product->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $product->category->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $product->supplier?->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-right font-semibold tabular-nums {{ $product->quantity <= 0 ? 'text-red-600' : 'text-slate-900' }}">{{ $product->quantity }}</td>
                            <td class="px-4 py-3 text-right text-slate-600 tabular-nums">{{ $product->minimum_stock_level }}</td>
                            <td class="px-4 py-3">
                                @if($product->quantity <= 0)
                                    <span class="inline-flex rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-800">🔴 Rupture</span>
                                @elseif($product->isLowStock())
                                    <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-900">⚠️ Sous seuil</span>
                                @else
                                    <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-800">OK</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $products->links() }}</div>
@endsection
