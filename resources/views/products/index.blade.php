@extends('layouts.saas')

@section('title', 'Produits')

@section('page_header')
    Produits
@endsection

@section('page_subheader')
    Liste des articles en inventaire.
@endsection

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Nouveau produit</a>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-3 font-medium">Nom</th>
                    <th class="px-4 py-3 font-medium">Catégorie</th>
                    <th class="px-4 py-3 font-medium">Fournisseur</th>
                    <th class="px-4 py-3 font-medium text-right">Prix</th>
                    <th class="px-4 py-3 font-medium text-right">Stock</th>
                    <th class="px-4 py-3 font-medium w-32"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($products as $product)
                    <tr class="{{ $product->isLowStock() ? 'bg-amber-50/80' : '' }}">
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $product->name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $product->category->name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $product->supplier?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-right">{{ $product->price_dt }}</td>
                        <td class="px-4 py-3 text-right">{{ $product->quantity }}</td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-600 hover:underline">Modifier</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="post" class="inline" onsubmit="return confirm('Supprimer ce produit ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $products->links() }}</div>
@endsection
