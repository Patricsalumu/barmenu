<div id="menu-results-content" data-count-label="{{ $products->count() }} produit{{ $products->count() > 1 ? 's' : '' }} disponible{{ $products->count() > 1 ? 's' : '' }}">
    @php
        $productGroups = collect([['category' => null, 'products' => $products]]);

        if ($groupingCategory) {
            $productsByCategory = $products->groupBy('category_id');
            $productGroups = $groupingCategory->children
                ->map(fn ($category) => [
                    'category' => $category,
                    'products' => $productsByCategory->get($category->id, collect()),
                ])
                ->filter(fn ($group) => $group['products']->isNotEmpty())
                ->values();

            $parentProducts = $productsByCategory->get($groupingCategory->id, collect());
            if ($parentProducts->isNotEmpty()) {
                $productGroups->prepend(['category' => $groupingCategory, 'products' => $parentProducts]);
            }
        }
    @endphp
    <div class="product-grid is-list">
        @forelse($productGroups as $group)
            @if($group['category'])
                <h3 class="product-category-heading">{{ $group['category']->name }}</h3>
            @endif
            @foreach($group['products'] as $product)
                <article class="product-card">
                    <div class="product-top">
                        <div><h3 style="text-transform: uppercase;">{{ $product->name }}</h3></div>
                        <span class="price">{{ number_format((float) $product->price, 2, ',', ' ') }} {{ $company->currency }}</span>
                    </div>
                    @if($product->description)<p>{{ $product->description }}</p>@endif
                </article>
            @endforeach
        @empty
            <div class="empty"><div class="eyebrow">Oups…</div><h3>Aucun produit trouvé</h3><p>Essayez une autre catégorie ou une autre recherche.</p></div>
        @endforelse
    </div>
</div>
