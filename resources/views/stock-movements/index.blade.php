@extends('layouts.saas')

@section('title', 'Mouvements de stock')

@section('page_header')
    Mouvements de stock
@endsection

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.stock-movements.create') }}" class="inline-flex rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Enregistrer un mouvement</a>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-3 font-medium">Date</th>
                    <th class="px-4 py-3 font-medium">Produit</th>
                    <th class="px-4 py-3 font-medium">Type</th>
                    <th class="px-4 py-3 font-medium text-right">Quantité</th>
                    <th class="px-4 py-3 font-medium">Fournisseur</th>
                    <th class="px-4 py-3 font-medium">Motif</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($movements as $m)
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3">{{ $m->product->name }}</td>
                        <td class="px-4 py-3">{{ $m->type === 'entry' ? 'Entrée' : 'Sortie' }}</td>
                        <td class="px-4 py-3 text-right">{{ $m->quantity }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $m->supplier?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ Str::limit($m->reason, 40) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $movements->links() }}</div>
@endsection
