@extends('layouts.saas')

@section('title', 'Nouveau mouvement')

@section('page_header')
    Enregistrer un mouvement
@endsection

@section('content')
    <form action="{{ route('admin.stock-movements.store') }}" method="post" class="max-w-xl space-y-6">
        @csrf
        <div>
            <label for="product_id" class="block text-sm font-medium text-gray-700">Produit</label>
            <select name="product_id" id="product_id" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
                <option value="">— Choisir —</option>
                @foreach ($products as $p)
                    <option value="{{ $p->id }}" @selected(old('product_id') == $p->id)>{{ $p->name }} (stock : {{ $p->quantity }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
            <select name="type" id="type" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
                @foreach ($types as $value => $label)
                    <option value="{{ $value }}" @selected(old('type') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="quantity" class="block text-sm font-medium text-gray-700">Quantité</label>
            <input type="number" name="quantity" id="quantity" min="1" value="{{ old('quantity', 1) }}" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
        </div>
        <div>
            <label for="supplier_id" class="block text-sm font-medium text-gray-700">Fournisseur (optionnel)</label>
            <select name="supplier_id" id="supplier_id" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
                <option value="">— Aucun —</option>
                @foreach ($suppliers as $sup)
                    <option value="{{ $sup->id }}" @selected(old('supplier_id') == $sup->id)>{{ $sup->name }}</option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-gray-500">Utile notamment pour les entrées de stock.</p>
        </div>
        <div>
            <label for="reason" class="block text-sm font-medium text-gray-700">Motif / note</label>
            <textarea name="reason" id="reason" rows="2" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">{{ old('reason') }}</textarea>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Enregistrer</button>
            <a href="{{ route('admin.stock-movements.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Annuler</a>
        </div>
    </form>
@endsection
