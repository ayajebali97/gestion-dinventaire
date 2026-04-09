@extends('layouts.saas')

@section('title', 'Modifier la catégorie')

@section('page_header')
    Modifier : {{ $category->name }}
@endsection

@section('content')
    <form action="{{ route('admin.categories.update', $category) }}" method="post" class="max-w-xl space-y-6">
        @csrf
        @method('PUT')
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Nom</label>
            <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required
                   class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
        </div>
        <div>
            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" id="description" rows="3" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">{{ old('description', $category->description) }}</textarea>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Mettre à jour</button>
            <a href="{{ route('admin.categories.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Retour</a>
        </div>
    </form>
@endsection
