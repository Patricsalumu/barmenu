@extends('layouts.app')

@section('title', 'Gestion')

@section('content')
    <main class="admin-wrap">
        <div class="admin-title">
            <div><div class="eyebrow">Espace propriétaire</div><h1>Votre établissement</h1><p>Gérez les informations et la carte de {{ $company->name }}.</p></div>
            <a class="button button-outline" href="{{ route('menu') }}">Ouvrir le menu public ↗</a>
        </div>
        @if(session('success'))<div class="flash">{{ session('success') }}</div>@endif

        <div class="admin-grid">
            <section class="panel panel-wide">
                <h2>Informations de l’établissement</h2><p class="panel-intro">Ces informations sont visibles sur votre menu public.</p>
                <form method="POST" action="{{ route('owner.company.update') }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="form-grid">
                        <div class="form-group"><label for="company-name">Nom de l’établissement</label><input class="field" id="company-name" name="name" value="{{ old('name', $company->name) }}" required></div>
                        <div class="form-group"><label for="company-subdomain">Sous-domaine du menu</label><input class="field" id="company-subdomain" name="subdomain" value="{{ old('subdomain', $company->subdomain) }}" maxlength="63" pattern="[a-z0-9-]+" autocomplete="off" required><small>Minuscules, chiffres et tirets uniquement. L’ancien lien ne fonctionnera plus après modification.</small></div>
                        <div class="form-group"><label for="activity-type">Type d’activité</label><input class="field" id="activity-type" name="activity_type" value="{{ old('activity_type', $company->activity_type) }}" placeholder="Ex. Bar · Restaurant" maxlength="100" required></div>
                        <div class="form-group"><label for="company-slogan">Slogan</label><input class="field" id="company-slogan" name="slogan" value="{{ old('slogan', $company->slogan) }}"></div>
                        <div class="form-group"><label for="menu-tagline">Texte d’accroche de la carte</label><input class="field" id="menu-tagline" name="menu_tagline" value="{{ old('menu_tagline', $company->menu_tagline) }}" maxlength="180"><small>Affiché sous l’adresse sur le menu public.</small></div>
                        <div class="form-group"><label for="company-address">Adresse</label><input class="field" id="company-address" name="address" value="{{ old('address', $company->address) }}"></div>
                        <div class="form-group"><label for="company-whatsapp">Numéro WhatsApp</label><input class="field" id="company-whatsapp" type="tel" name="whatsapp_number" value="{{ old('whatsapp_number', $company->whatsapp_number ? '+'.$company->whatsapp_number : '') }}" placeholder="+2250700000000" autocomplete="tel"><small>Indicatif du pays obligatoire, sans espaces (ex. +225…). Vide pour désactiver le contact.</small></div>
                        <div class="form-group"><label for="company-logo">Logo</label><input class="field" id="company-logo" type="file" name="logo" accept="image/*"><small>Image carrée conseillée · 2 Mo maximum</small></div>
                        <div class="form-group"><label for="theme-color">Couleur du thème</label><input class="field" id="theme-color" type="color" name="theme_color" value="{{ old('theme_color', $company->theme_color) }}" style="height:44px;padding:5px"></div>
                        <div class="form-group"><label for="menu-layout">Présentation du menu</label><select class="select" id="menu-layout" name="menu_layout">
                            <option value="classic" @selected(old('menu_layout', $company->menu_layout) === 'classic')>Classique</option>
                            <option value="category_grid" @selected(old('menu_layout', $company->menu_layout) === 'category_grid')>Grille de catégories</option>
                            <option value="editorial" @selected(old('menu_layout', $company->menu_layout) === 'editorial')>Éditorial</option>
                            <option value="bistro" @selected(old('menu_layout', $company->menu_layout) === 'bistro')>Bistrot</option>
                            <option value="minimal" @selected(old('menu_layout', $company->menu_layout) === 'minimal')>Minimaliste</option>
                            <option value="market" @selected(old('menu_layout', $company->menu_layout) === 'market')>Marché</option>
                            <option value="cards" @selected(old('menu_layout', $company->menu_layout) === 'cards')>Cartes illustrées</option>
                            <option value="elegant" @selected(old('menu_layout', $company->menu_layout) === 'elegant')>Élégant</option>
                            <option value="compact" @selected(old('menu_layout', $company->menu_layout) === 'compact')>Compact</option>
                            <option value="modern" @selected(old('menu_layout', $company->menu_layout) === 'modern')>Moderne</option>
                        </select><small>Choisissez la façon dont vos clients parcourent la carte.</small></div>
                        <div class="form-group"><label for="currency">Devise des prix</label><select class="select" id="currency" name="currency"><option value="F" @selected(old('currency', $company->currency) === 'F')>F</option><option value="$" @selected(old('currency', $company->currency) === '$')>$</option></select></div>
                        <div class="form-group"><label for="exchange-rate">Taux de conversion</label><input class="field" id="exchange-rate" type="number" name="exchange_rate" min="0.01" step="0.01" value="{{ old('exchange_rate', $company->exchange_rate) }}" required><small>Nombre de F pour 1 $</small></div>
                        <div class="form-group"><label for="owner-code">Nouveau code propriétaire</label><input class="field" id="owner-code" type="password" name="owner_code" minlength="4" placeholder="Laisser vide pour conserver le code actuel"><small>4 caractères minimum</small></div>
                    </div>
                    <div class="form-actions"><button class="button" type="submit">Enregistrer les informations</button></div>
                </form>
            </section>

            <section class="panel">
                <h2>Catégories</h2><p class="panel-intro">Créez des catégories seules ou des sous-catégories.</p>
                <form method="POST" action="{{ route('owner.categories.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-grid">
                        <div class="form-group"><label for="category-name">Nom</label><input class="field" id="category-name" name="name" placeholder="Ex. Cocktails" required></div>
                        <div class="form-group"><label for="parent-category">Sous-catégorie de</label><select class="select" id="parent-category" name="parent_id"><option value="">Aucune (catégorie principale)</option>@foreach($categories->whereNull('parent_id') as $parent)<option value="{{ $parent->id }}">{{ $parent->name }}</option>@endforeach</select></div>
                        <div class="form-group full"><label for="category-image">Image de la catégorie</label><input class="field" id="category-image" type="file" name="image" accept="image/*"><small>Image facultative · 2 Mo maximum</small></div>
                    </div>
                    <div class="form-actions"><button class="button button-small" type="submit">+ Ajouter</button></div>
                </form>
                <div class="admin-list" style="margin-top:17px">
                    @forelse($categories->whereNull('parent_id') as $category)
                        <div class="category-admin">
                            <div class="list-row">
                                <form class="inline-edit" method="POST" action="{{ route('owner.categories.update', $category) }}" enctype="multipart/form-data">@csrf @method('PUT')<input class="field" name="name" value="{{ $category->name }}" aria-label="Nom de {{ $category->name }}"><label class="category-image-field">Image<input class="field" type="file" name="image" accept="image/*" aria-label="Nouvelle image de {{ $category->name }}"></label><button class="button button-outline button-small" type="submit">Enregistrer</button></form>
                                <form method="POST" action="{{ route('owner.categories.destroy', $category) }}" onsubmit="return confirm('Supprimer cette catégorie et tous ses produits ?')">@csrf @method('DELETE')<button class="button button-small danger" type="submit">Supprimer</button></form>
                            </div>
                            @foreach($category->children as $child)
                                <div class="category-admin-child">
                                    <div class="list-row">
                                        <form class="inline-edit" method="POST" action="{{ route('owner.categories.update', $child) }}" enctype="multipart/form-data">@csrf @method('PUT')<input class="field" name="name" value="{{ $child->name }}" aria-label="Nom de {{ $child->name }}"><label class="category-image-field">Image<input class="field" type="file" name="image" accept="image/*" aria-label="Nouvelle image de {{ $child->name }}"></label><button class="button button-outline button-small" type="submit">Enregistrer</button></form>
                                        <form method="POST" action="{{ route('owner.categories.destroy', $child) }}" onsubmit="return confirm('Supprimer cette sous-catégorie et ses produits ?')">@csrf @method('DELETE')<button class="button button-small danger" type="submit">×</button></form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @empty
                        <div class="row-meta">Aucune catégorie pour le moment.</div>
                    @endforelse
                </div>
            </section>

            <section class="panel panel-wide">
                <h2>Votre carte</h2>
                <p class="panel-intro"><span id="product-count">{{ $company->products->count() }} produit{{ $company->products->count() > 1 ? 's' : '' }}</span> au total. Modifiez les informations ou masquez un produit temporairement.</p>
                <label class="sr-only" for="product-search">Rechercher un produit</label>
                <input class="field product-search" id="product-search" type="search" placeholder="Rechercher par nom ou description…" autocomplete="off">
                <p class="row-meta product-search-status" id="product-search-status" aria-live="polite"></p>
                <div id="product-feedback" aria-live="polite"></div>
                <form id="update-products-form" method="POST" action="{{ route('owner.products.update-all') }}">@csrf @method('PUT')</form>
                <div class="admin-list" id="product-list">
                    @forelse($company->products->sortBy('name') as $product)
                        @include('owner.partials.product-row', ['product' => $product, 'categories' => $categories])
                    @empty
                        <div class="row-meta" id="empty-products-message">Aucun produit pour le moment.</div>
                    @endforelse
                </div>
                <p class="row-meta product-search-empty" id="product-search-empty" hidden>Aucun produit ne correspond à cette recherche.</p>
                <div class="form-actions product-actions">
                    <button class="button button-outline" id="open-product-modal" type="button">+ Ajouter un produit</button>
                    <button class="button" type="submit" form="update-products-form" id="save-products-button" @disabled($company->products->isEmpty())>Enregistrer les modifications</button>
                </div>

                <dialog class="product-modal" id="product-modal" aria-labelledby="product-modal-title">
                    <div class="product-modal-header">
                        <div><h2 id="product-modal-title">Ajouter un produit</h2><p>Le prix sera affiché en {{ $company->currency }} sur votre menu.</p></div>
                        <button class="button button-outline button-small" type="button" data-close-product-modal aria-label="Fermer">✕</button>
                    </div>
                    <div id="product-modal-error" class="errors" role="alert" hidden></div>
                    <form id="add-product-form" method="POST" action="{{ route('owner.products.store') }}">
                        @csrf
                        <div class="form-grid">
                            <div class="form-group full"><label for="new-product-name">Nom du produit</label><input class="field" id="new-product-name" name="name" placeholder="Ex. Mojito maison" maxlength="120" required></div>
                            <div class="form-group"><label for="new-product-category">Catégorie</label><select class="select" id="new-product-category" name="category_id" required><option value="">Choisir…</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->parent?->name ? $category->parent->name.' · ' : '' }}{{ $category->name }}</option>@endforeach</select></div>
                            <div class="form-group"><label for="new-product-price">Prix ({{ $company->currency }})</label><input class="field" id="new-product-price" name="price" type="number" min="0" step="0.01" placeholder="0" required></div>
                            <div class="form-group full"><label for="new-product-description">Description</label><textarea class="textarea" id="new-product-description" name="description" maxlength="1000" placeholder="Quelques mots pour donner envie…"></textarea></div>
                        </div>
                        <div class="product-modal-actions"><button class="button button-outline" type="button" data-close-product-modal>Annuler</button><button class="button" id="add-product-submit" type="submit">Ajouter le produit</button></div>
                    </form>
                </dialog>
            </section>
        </div>
    </main>
    <script>
        (() => {
            const modal = document.getElementById('product-modal');
            const openButton = document.getElementById('open-product-modal');
            const addForm = document.getElementById('add-product-form');
            const submitButton = document.getElementById('add-product-submit');
            const errorBox = document.getElementById('product-modal-error');
            const productList = document.getElementById('product-list');
            const count = document.getElementById('product-count');
            const saveButton = document.getElementById('save-products-button');
            const feedback = document.getElementById('product-feedback');
            const searchInput = document.getElementById('product-search');
            const searchStatus = document.getElementById('product-search-status');
            const searchEmpty = document.getElementById('product-search-empty');

            const filterProducts = () => {
                const query = searchInput.value.trim().toLocaleLowerCase();
                const rows = [...productList.querySelectorAll('.product-admin-row')];
                let visibleCount = 0;

                rows.forEach((row) => {
                    const name = row.querySelector('[name$="[name]"]').value;
                    const description = row.querySelector('[name$="[description]"]').value;
                    const matches = `${name} ${description}`.toLocaleLowerCase().includes(query);
                    row.classList.toggle('product-row-hidden', !matches);
                    if (matches) visibleCount++;
                });

                searchEmpty.hidden = query.length === 0 || visibleCount > 0;
                searchStatus.textContent = query
                    ? `${visibleCount} produit${visibleCount > 1 ? 's' : ''} trouvé${visibleCount > 1 ? 's' : ''}`
                    : '';
            };

            openButton.addEventListener('click', () => modal.showModal());
            searchInput.addEventListener('input', filterProducts);
            productList.addEventListener('input', (event) => {
                if (event.target.matches('[name$="[name]"], [name$="[description]"]')) filterProducts();
            });
            productList.addEventListener('keydown', (event) => {
                const input = event.target;
                if (!input.matches('[name$="[name]"]') || !['Backspace', 'Delete'].includes(event.key)) return;

                event.preventDefault();
                const start = input.selectionStart;
                const end = input.selectionEnd;
                if (start === null || end === null) return;

                if (start === end && event.key === 'Backspace' && start > 0) {
                    input.setSelectionRange(start - 1, start);
                } else if (start === end && event.key === 'Delete' && end < input.value.length) {
                    input.setSelectionRange(end, end + 1);
                }

                if (input.selectionStart !== input.selectionEnd) {
                    input.setRangeText('', input.selectionStart, input.selectionEnd, 'end');
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                }
            });
            modal.addEventListener('click', (event) => {
                if (event.target === modal) modal.close();
            });
            modal.querySelectorAll('[data-close-product-modal]').forEach((button) => {
                button.addEventListener('click', () => modal.close());
            });

            addForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                errorBox.hidden = true;
                errorBox.textContent = '';
                submitButton.disabled = true;

                try {
                    const response = await fetch(addForm.action, {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                        body: new FormData(addForm),
                    });
                    if (!response.headers.get('content-type')?.includes('application/json')) {
                        throw new Error('Le serveur n’a pas pu traiter la demande. Veuillez réessayer.');
                    }
                    const result = await response.json();

                    if (!response.ok) {
                        const messages = result.errors ? Object.values(result.errors).flat() : [result.message || 'L’ajout du produit a échoué.'];
                        throw new Error(messages.join(' '));
                    }

                    const template = document.createElement('template');
                    template.innerHTML = result.html.trim();
                    const newRow = template.content.firstElementChild;
                    if (!newRow) throw new Error('La réponse du serveur ne contient pas le produit ajouté.');

                    document.getElementById('empty-products-message')?.remove();
                    productList.append(newRow);
                    filterProducts();
                    count.textContent = `${result.count} produit${result.count > 1 ? 's' : ''}`;
                    saveButton.disabled = false;
                    feedback.innerHTML = '<div class="flash" role="status"></div>';
                    feedback.firstElementChild.textContent = result.message;
                    addForm.reset();
                    modal.close();
                } catch (error) {
                    console.error('Échec de l’ajout du produit.', error);
                    errorBox.textContent = error.message || 'Impossible d’ajouter le produit. Veuillez réessayer.';
                    errorBox.hidden = false;
                } finally {
                    submitButton.disabled = false;
                }
            });
        })();
    </script>
@endsection
