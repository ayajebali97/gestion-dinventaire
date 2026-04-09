@extends('layouts.saas')

@section('title', 'Fournisseurs')

@section('page_header')
    Fournisseurs
@endsection

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.suppliers.create') }}" class="inline-flex rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Nouveau fournisseur</a>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-3 font-medium">Nom</th>
                    <th class="px-4 py-3 font-medium">Email</th>
                    <th class="px-4 py-3 font-medium">Téléphone</th>
                    <th class="px-4 py-3 font-medium">Produits</th>
                    <th class="px-4 py-3 w-40"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($suppliers as $supplier)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $supplier->name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $supplier->email ?? '—' }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $supplier->phone ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $supplier->products_count }}</td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.suppliers.edit', $supplier) }}" class="text-blue-600 hover:underline">Modifier</a>
                            <form action="{{ route('admin.suppliers.destroy', $supplier) }}" method="post" class="inline" onsubmit="return confirm('Supprimer ce fournisseur ?');">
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
    <div class="mt-4">{{ $suppliers->links() }}</div>
@endsection
