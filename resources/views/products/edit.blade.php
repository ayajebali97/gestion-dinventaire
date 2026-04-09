@extends('layouts.saas')

@section('title', 'Modifier le produit')

@section('page_header')
    Modifier : {{ $product->name }}
@endsection

@section('content')
    <form action="{{ route('admin.products.update', $product) }}" method="post" class="space-y-6">
        @csrf
        @method('PUT')
        @include('products._form')
        <div class="flex gap-3">
            <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Mettre à jour</button>
            <a href="{{ route('admin.products.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Retour</a>
        </div>
    </form>
@endsection
