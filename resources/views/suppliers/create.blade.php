@extends('layouts.saas')

@section('title', 'Nouveau fournisseur')

@section('page_header')
    Nouveau fournisseur
@endsection

@section('content')
    <form action="{{ route('admin.suppliers.store') }}" method="post" class="max-w-xl space-y-6">
        @csrf
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Nom</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
        </div>
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
        </div>
        <div>
            <label for="phone" class="block text-sm font-medium text-gray-700">Téléphone</label>
            <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
        </div>
        <div>
            <label for="address" class="block text-sm font-medium text-gray-700">Adresse</label>
            <textarea name="address" id="address" rows="2" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">{{ old('address') }}</textarea>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Enregistrer</button>
            <a href="{{ route('admin.suppliers.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Annuler</a>
        </div>
    </form>
@endsection
