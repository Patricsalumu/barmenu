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
        } elseif ($selectedMenuCategory) {
            $productGroups = collect([[
                'category' => $selectedMenuCategory,
                'products' => $products,
            ]]);
        }
    @endphp
    @forelse($productGroups as $group)
        @if($group['category'])
            <section class="product-category-group">
                <div class="product-category-banner" @if($group['category']->image_path) style="--category-image: url('{{ asset('storage/'.$group['category']->image_path) }}')" @endif>
                    @unless($group['category']->image_path)
                        <span class="product-category-image-placeholder" aria-hidden="true">{{ mb_substr($group['category']->name, 0, 1) }}</span>
                    @endunless
                    <h3 class="product-category-heading">{{ $group['category']->name }}</h3>
                </div>
        @endif
        <div class="product-grid is-list">
            @if($group['products']->isNotEmpty())
                @foreach($group['products'] as $product)
                    <article class="product-card">
                        <div class="product-top">
                            <div><h3 style="text-transform: uppercase;">{{ $product->name }}</h3></div>
                            <span class="price">{{ number_format((float) $product->price, 2, ',', ' ') }} {{ $company->currency }}</span>
                        </div>
                        @if($product->description)<p>{{ $product->description }}</p>@endif
                    </article>
                @endforeach
            @elseif($group['category'])
                <p class="empty product-category-empty">Aucun produit disponible pour le moment.</p>
            @else
                <div class="empty"><div class="eyebrow">Oups…</div><h3>Aucun produit trouvé</h3><p>Essayez une autre catégorie ou une autre recherche.</p></div>
            @endif
        </div>
        @if($group['category'])
            </section>
        @endif
    @empty
        <div class="product-grid is-list">
            <div class="empty"><div class="eyebrow">Oups…</div><h3>Aucun produit trouvé</h3><p>Essayez une autre catégorie ou une autre recherche.</p></div>
        </div>
    @endforelse
</div>
