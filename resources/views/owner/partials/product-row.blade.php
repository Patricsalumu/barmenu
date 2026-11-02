<div class="list-row product-admin-row">
    <div class="inline-product">
        <input class="field" form="update-products-form" name="products[{{ $product->id }}][name]" value="{{ $product->name }}" aria-label="Nom du produit" required>
        <select class="select" form="update-products-form" name="products[{{ $product->id }}][category_id]" aria-label="Catégorie">
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected($product->category_id === $category->id)>{{ $category->parent?->name ? $category->parent->name.' · ' : '' }}{{ $category->name }}</option>
            @endforeach
        </select>
        <input class="field" form="update-products-form" type="number" name="products[{{ $product->id }}][price]" value="{{ $product->price }}" min="0" step="0.01" aria-label="Prix" required>
        <textarea class="textarea product-description" form="update-products-form" name="products[{{ $product->id }}][description]" aria-label="Description du produit" placeholder="Description">{{ $product->description }}</textarea>
        <label class="row-meta"><input form="update-products-form" type="hidden" name="products[{{ $product->id }}][is_available]" value="0"><input form="update-products-form" type="checkbox" name="products[{{ $product->id }}][is_available]" value="1" @checked($product->is_available)> Visible</label>
    </div>
    <form method="POST" action="{{ route('owner.products.destroy', $product) }}" onsubmit="return confirm('Supprimer ce produit ?')">
        @csrf @method('DELETE')
        <button class="button button-small danger" type="submit">Supprimer</button>
    </form>
</div>
