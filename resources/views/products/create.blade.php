@extends('layouts.saas')

@section('title', 'Nouveau produit')

@section('page_header')
    Nouveau produit
@endsection

@section('content')
    <form action="{{ route('admin.products.store') }}" method="post" class="space-y-6">
        @csrf
        @php($product = null)
        @include('products._form')
        <div class="flex gap-3">
            <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Enregistrer</button>
            <a href="{{ route('admin.products.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Annuler</a>
        </div>
    </form>
@endsection
