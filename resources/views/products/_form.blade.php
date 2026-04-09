<div class="space-y-4 max-w-xl">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Nom</label>
        <input type="text" name="name" id="name" value="{{ old('name', $product->name ?? '') }}" required
               class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
    </div>
    <div>
        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
        <textarea name="description" id="description" rows="3"
                  class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">{{ old('description', $product->description ?? '') }}</textarea>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="price" class="block text-sm font-medium text-gray-700">Prix (DT)</label>
            <input type="number" step="0.01" min="0.01" name="price" id="price" value="{{ old('price', $product->price ?? '') }}" required
                   class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
        </div>
        <div>
            <label for="quantity" class="block text-sm font-medium text-gray-700">Quantité</label>
            <input type="number" min="0" name="quantity" id="quantity" value="{{ old('quantity', $product->quantity ?? 0) }}" required
                   class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
        </div>
    </div>
    <div>
        <label for="minimum_stock_level" class="block text-sm font-medium text-gray-700">Seuil d’alerte</label>
        <input type="number" min="0" name="minimum_stock_level" id="minimum_stock_level" value="{{ old('minimum_stock_level', $product->minimum_stock_level ?? 10) }}" required
               class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
    </div>
    <div>
        <label for="category_id" class="block text-sm font-medium text-gray-700">Catégorie</label>
        <select name="category_id" id="category_id" required
                class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
            <option value="">— Choisir —</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id ?? null) == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="supplier_id" class="block text-sm font-medium text-gray-700">Fournisseur (optionnel)</label>
        <select name="supplier_id" id="supplier_id"
                class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
            <option value="">— Aucun —</option>
            @foreach ($suppliers as $sup)
                <option value="{{ $sup->id }}" @selected(old('supplier_id', $product->supplier_id ?? null) == $sup->id)>{{ $sup->name }}</option>
            @endforeach
        </select>
    </div>
</div>
