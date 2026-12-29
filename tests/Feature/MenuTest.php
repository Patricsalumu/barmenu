<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MenuTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_menu_shows_seeded_company_and_products(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Le Comptoir')
            ->assertSee('Bar · Restaurant')
            ->assertSee('✦ Une carte préparée avec passion')
            ->assertDontSee('Espace propriétaire')
            ->assertSee('Afficher en cartes')
            ->assertSee('product-grid is-list')
            ->assertSee('Bière blonde')
            ->assertSee('style="text-transform: uppercase;"', false)
            ->assertDontSee('<div class="category-label">', false)
            ->assertSee('Poulet braisé')
            ->assertDontSee('wa.me/');
    }

    public function test_menu_can_be_filtered_by_subcategory_and_search(): void
    {
        $coldCategory = Category::where('name', 'Froid')->firstOrFail();

        $this->get('/?category='.$coldCategory->id)
            ->assertOk()
            ->assertSee('Salade fraîcheur')
            ->assertDontSee('Poulet braisé');

        $this->get('/?q=mojito')
            ->assertOk()
            ->assertSee('Mojito')
            ->assertDontSee('Bière blonde');
    }

    public function test_category_grid_menu_groups_products_under_subcategory_headings(): void
    {
        $company = Company::findOrFail(1);
        $company->update(['menu_layout' => 'category_grid']);
        $parent = Category::where('name', 'Food')->firstOrFail();
        $child = $parent->children()->where('name', 'Plats')->firstOrFail();

        $this->get('/')
            ->assertOk()
            ->assertSee('grid-menu-intro')
            ->assertSee('Nos catégories')
            ->assertSee('Food')
            ->assertDontSee('Contacter sur WhatsApp')
            ->assertDontSee('wa.me/')
            ->assertDontSee('Poulet braisé')
            ->assertDontSee('Afficher en cartes');

        $this->get('/?category='.$parent->id)
            ->assertOk()
            ->assertSee('product-category-heading">Entrées', false)
            ->assertSee('product-category-heading">Plats', false)
            ->assertSee('Accras de poisson')
            ->assertSee('Poulet braisé')
            ->assertDontSee('grid-subcategory-container');

        $this->get('/?category='.$child->id)
            ->assertOk()
            ->assertSee('Poulet braisé')
            ->assertDontSee('Accras de poisson');
    }

    public function test_category_grid_search_can_find_products_within_selected_category(): void
    {
        $company = Company::findOrFail(1);
        $company->update(['menu_layout' => 'category_grid']);
        $food = Category::where('name', 'Food')->firstOrFail();

        $this->get('/?category='.$food->id.'&q=poulet')
            ->assertOk()
            ->assertSee('Poulet braisé')
            ->assertSee('product-category-heading">Plats', false)
            ->assertDontSee('Accras de poisson')
            ->assertSee('name="category" value="'.$food->id.'"', false);
    }

    public function test_category_grid_search_finds_products_globally_without_a_selected_category(): void
    {
        Company::findOrFail(1)->update(['menu_layout' => 'category_grid']);

        $this->get('/?q=mojito')
            ->assertOk()
            ->assertSee('name="q" value="mojito"', false)
            ->assertDontSee('name="category"', false)
            ->assertSee('Mojito')
            ->assertSee('5 000,00 F')
            ->assertDontSee('Bière blonde')
            ->assertSee('Rechercher</button>', false);
    }

    public function test_owner_can_choose_the_category_grid_menu_layout(): void
    {
        $this->withSession(['owner_authenticated' => true, 'owner_company_id' => 1])
            ->put('/proprietaire/entreprise', [
                'name' => 'Le Comptoir',
                'subdomain' => 'lecomptoir',
                'activity_type' => 'Bar · Restaurant',
                'theme_color' => '#c83b32',
                'menu_layout' => 'category_grid',
                'currency' => 'F',
                'exchange_rate' => 600,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('companies', ['id' => 1, 'menu_layout' => 'category_grid']);
        $this->get('/')->assertOk()->assertSee('Nos catégories');
    }

    public function test_owner_can_choose_and_preview_all_ten_menu_layouts(): void
    {
        $layouts = [
            'classic', 'category_grid', 'editorial', 'bistro', 'minimal',
            'market', 'cards', 'elegant', 'compact', 'modern',
        ];
        $ownerSession = ['owner_authenticated' => true, 'owner_company_id' => 1];

        $dashboard = $this->withSession($ownerSession)->get('/proprietaire')->assertOk();
        foreach ($layouts as $layout) {
            $dashboard->assertSee('value="'.$layout.'"', false);
        }

        foreach ($layouts as $layout) {
            $this->withSession($ownerSession)->put('/proprietaire/entreprise', [
                'name' => 'Le Comptoir',
                'subdomain' => 'lecomptoir',
                'activity_type' => 'Bar · Restaurant',
                'theme_color' => '#c83b32',
                'menu_layout' => $layout,
                'currency' => 'F',
                'exchange_rate' => 600,
            ])
                ->assertSessionHasNoErrors()
                ->assertRedirect();

            $this->get('/')
                ->assertOk()
                ->assertSee('class="menu-theme-'.$layout.'"', false)
                ->assertSee('class="menu-layout menu-layout-'.$layout.'"', false);
        }
    }

    public function test_owner_can_save_all_product_changes_together(): void
    {
        $company = Company::findOrFail(1);
        $product = $company->products()->where('name', 'Bière blonde')->firstOrFail();
        $secondProduct = $company->products()->where('name', 'Bière artisanale')->firstOrFail();
        $category = $company->categories()->where('name', 'Soft')->firstOrFail();

        $this->withSession(['owner_authenticated' => true, 'owner_company_id' => $company->id]);
        $dashboard = $this->get('/proprietaire')
            ->assertOk()
            ->assertSee('name="products['.$product->id.'][description]"', false)
            ->assertSee('name="products['.$secondProduct->id.'][description]"', false)
            ->assertSee('id="product-search"', false)
            ->assertSee('Rechercher par nom ou description')
            ->assertSee('form="update-products-form"', false)
            ->assertSee('Enregistrer les modifications');

        $this->assertSame(1, substr_count($dashboard->getContent(), 'Enregistrer les modifications'));

        $this->put('/proprietaire/produits', [
            'products' => [
                $product->id => [
                    'name' => 'Bière sans alcool',
                    'category_id' => $category->id,
                    'description' => 'Une bière légère et sans alcool.',
                    'price' => 2800,
                    'is_available' => 0,
                ],
                $secondProduct->id => [
                    'name' => 'Bière artisanale premium',
                    'category_id' => $category->id,
                    'description' => 'Brassée localement, recette améliorée.',
                    'price' => 3900,
                    'is_available' => 1,
                ],
            ],
        ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Bière sans alcool',
            'category_id' => $category->id,
            'description' => 'Une bière légère et sans alcool.',
            'price' => 2800,
            'is_available' => false,
        ]);
        $this->assertDatabaseHas('products', [
            'id' => $secondProduct->id,
            'name' => 'Bière artisanale premium',
            'description' => 'Brassée localement, recette améliorée.',
            'price' => 3900,
            'is_available' => true,
        ]);
    }

    public function test_category_grid_shows_whatsapp_call_to_action_only_when_number_is_configured(): void
    {
        $company = Company::findOrFail(1);
        $company->update(['menu_layout' => 'category_grid', 'whatsapp_number' => '2250701234567']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Une question, une réclamation ou une réservation ?')
            ->assertSee('Contacter sur WhatsApp')
            ->assertSee('https://wa.me/2250701234567?text=');
    }

    public function test_owner_can_upload_images_for_categories_and_subcategories(): void
    {
        Storage::fake('public');
        $parent = Category::where('name', 'Food')->firstOrFail();
        $child = $parent->children()->where('name', 'Plats')->firstOrFail();
        $ownerSession = ['owner_authenticated' => true, 'owner_company_id' => 1];

        $this->withSession($ownerSession)->put(route('owner.categories.update', $parent), [
            'name' => 'Food',
            'image' => UploadedFile::fake()->image('food.jpg'),
        ])->assertSessionHasNoErrors();

        $this->withSession($ownerSession)->put(route('owner.categories.update', $child), [
            'name' => 'Plats',
            'image' => UploadedFile::fake()->image('plats.jpg'),
        ])->assertSessionHasNoErrors();

        $parent->refresh();
        $child->refresh();
        Storage::disk('public')->assertExists($parent->image_path);
        Storage::disk('public')->assertExists($child->image_path);

        Company::findOrFail(1)->update(['menu_layout' => 'category_grid']);
        $this->get('/')
            ->assertOk()
            ->assertSee('storage/'.$parent->image_path);
        $parentMenu = $this->get('/?category='.$parent->id)
            ->assertOk()
            ->assertSee('product-category-heading">Plats', false)
            ->assertSee('storage/'.$child->image_path);
        $parentMenuHtml = $parentMenu->getContent();
        $this->assertStringContainsString('style="--category-image: url(', $parentMenuHtml);
        $bannerPosition = strpos($parentMenuHtml, '<div class="product-category-banner"');
        $productPosition = strpos($parentMenuHtml, 'Poulet braisé');
        $this->assertNotFalse($bannerPosition);
        $this->assertNotFalse($productPosition);
        $this->assertLessThan($productPosition, $bannerPosition);

        $this->get('/?category='.$child->id)
            ->assertOk()
            ->assertSee('storage/'.$child->image_path)
            ->assertSee('product-category-heading">Plats', false)
            ->assertSee('Poulet braisé');
    }

    public function test_subcategories_are_product_headings_not_filter_links(): void
    {
        $parent = Category::where('name', 'Food')->firstOrFail();
        $child = $parent->children()->where('name', 'Entrées')->firstOrFail();
        $this->get('/?category='.$parent->id)
            ->assertOk()
            ->assertSee('product-category-heading">Entrées', false)
            ->assertSee('Accras de poisson')
            ->assertDontSee('data-menu-filter data-category-id="'.$child->id.'"', false)
            ->assertDontSee('data-category-id="'.$child->id.'" data-parent-category', false);

        $categoryWithoutChildren = Category::where('name', 'Soft')->firstOrFail();
        $this->get('/?category='.$categoryWithoutChildren->id)
            ->assertOk()
            ->assertSee('Eau minérale')
            ->assertDontSee('<h3 class="product-category-heading">', false);
    }

    public function test_ajax_menu_filter_returns_only_matching_results_without_search_buttons(): void
    {
        $category = Category::where('name', 'Soft')->firstOrFail();

        $this->get('/?category='.$category->id.'&q=eau', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertSee('Eau minérale')
            ->assertDontSee('Bière blonde')
            ->assertDontSee('Rechercher</button>')
            ->assertDontSee('Effacer');

        $this->get('/', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertSee('menu-results-content')
            ->assertSee('Mojito');

        $parent = Category::where('name', 'Food')->firstOrFail();
        $this->get('/?category='.$parent->id, ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertSee('product-category-heading">Entrées', false)
            ->assertSee('Accras de poisson');
    }

    public function test_owner_dashboard_requires_the_access_code(): void
    {
        $this->get('/proprietaire')->assertRedirect(route('owner.login'));
        $this->followingRedirects()
            ->get('/proprietaire')
            ->assertOk()
            ->assertSee('Votre code d’accès');
        $this->post('/proprietaire/connexion', ['code' => 'incorrect'])
            ->assertSessionHasErrors('code');
        $this->post('/proprietaire/connexion', ['code' => '1234'])
            ->assertRedirect(route('owner.dashboard'));
        $this->get('/proprietaire')->assertOk()->assertSee('Votre établissement');
        $this->post('/proprietaire/deconnexion')->assertRedirect(route('menu'));
        $this->get('/proprietaire')->assertRedirect(route('owner.login'));
    }

    public function test_owner_can_add_a_product_to_the_public_menu(): void
    {
        $category = Category::where('name', 'Soft')->firstOrFail();
        $response = $this->withSession(['owner_authenticated' => true, 'owner_company_id' => 1])
            ->post('/proprietaire/produits', [
                'category_id' => $category->id,
                'name' => 'Citronnade',
                'description' => 'Préparée maison',
                'price' => 2000,
            ]);

        $response->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('products', ['name' => 'Citronnade', 'category_id' => $category->id]);
        $this->get('/')->assertSee('Citronnade')->assertSee('2 000,00 F');
    }

    public function test_owner_can_add_a_product_with_json_for_the_modal_without_redirecting(): void
    {
        $category = Category::where('name', 'Soft')->firstOrFail();
        $this->withSession(['owner_authenticated' => true, 'owner_company_id' => 1]);
        $this->get('/proprietaire')
            ->assertOk()
            ->assertSee('<dialog class="product-modal"', false)
            ->assertSee('id="open-product-modal"', false);

        $response = $this
            ->post('/proprietaire/produits', [
                'category_id' => $category->id,
                'name' => 'Citronnade fraîche',
                'description' => 'Citron pressé.',
                'price' => 2200,
            ], ['Accept' => 'application/json']);

        $response->assertCreated()
            ->assertJsonPath('message', 'Le produit a été ajouté.')
            ->assertJsonPath('count', 13);

        $product = \App\Models\Product::where('name', 'Citronnade fraîche')->firstOrFail();
        $this->assertStringContainsString('products['.$product->id.'][name]', $response->json('html'));
        $this->assertStringContainsString(
            '<option value="'.$category->id.'" selected>',
            $response->json('html')
        );
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'category_id' => $category->id,
            'description' => 'Citron pressé.',
        ]);
    }

    public function test_owner_can_customize_the_activity_type_shown_on_the_public_menu(): void
    {
        $this->withSession(['owner_authenticated' => true, 'owner_company_id' => 1])
            ->put('/proprietaire/entreprise', [
                'name' => 'Le Comptoir',
                'subdomain' => 'lecomptoir',
                'activity_type' => 'Café culturel',
                'slogan' => 'Le goût des bons moments',
                'menu_tagline' => '✦ Des saveurs à partager',
                'address' => 'Centre-ville',
                'whatsapp_number' => '+2250701234567',
                'theme_color' => '#c83b32',
                'menu_layout' => 'classic',
                'currency' => 'F',
                'exchange_rate' => 600,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('companies', [
            'activity_type' => 'Café culturel',
            'whatsapp_number' => '2250701234567',
            'menu_tagline' => '✦ Des saveurs à partager',
            'menu_layout' => 'classic',
        ]);
        $response = $this->get('/')
            ->assertOk()
            ->assertSee('Café culturel')
            ->assertSee('✦ Des saveurs à partager')
            ->assertDontSee('Bar · Restaurant')
            ->assertSee('https://wa.me/2250701234567')
            ->assertSee('Une question ou une réservation ? WhatsApp')
            ->assertSee('Une remarque, une réclamation ou une réservation ? Écrivez-nous sur WhatsApp');

        $this->assertSame(2, substr_count($response->getContent(), 'https://wa.me/2250701234567'));
        $this->assertStringContainsString(
            'Salut%20Le%20Comptoir%2C%20je%20suis%20un%20client%20de%20votre%20espace%20et%20je%20vous%20%C3%A9cris%20concernant%20%3A',
            $response->getContent(),
        );
    }

    public function test_owner_can_change_the_company_subdomain_and_cannot_use_an_existing_one(): void
    {
        $company = Company::findOrFail(1);
        $ownerSession = ['owner_authenticated' => true, 'owner_company_id' => $company->id];
        $this->withSession($ownerSession);

        $this->get('http://lecomptoir.localhost:8083/proprietaire')
            ->assertOk()
            ->assertSee('name="subdomain" value="lecomptoir"', false);

        $this->put('http://lecomptoir.localhost:8083/proprietaire/entreprise', [
            'name' => $company->name,
            'subdomain' => 'nouveau-menu',
            'activity_type' => $company->activity_type,
            'theme_color' => $company->theme_color,
            'menu_layout' => $company->menu_layout,
            'currency' => $company->currency,
            'exchange_rate' => $company->exchange_rate,
        ])
            ->assertRedirect('http://nouveau-menu.localhost:8083/proprietaire/connexion?subdomain_updated=1');

        $this->assertDatabaseHas('companies', ['id' => $company->id, 'subdomain' => 'nouveau-menu']);
        $this->get('http://nouveau-menu.localhost:8083/proprietaire/connexion?subdomain_updated=1')
            ->assertOk()
            ->assertSee('Le sous-domaine a été modifié')
            ->assertSee('Bonjour, Le Comptoir');

        $this->post('http://nouveau-menu.localhost:8083/proprietaire/connexion', ['code' => '1234'])
            ->assertRedirect();

        Company::create([
            'name' => 'Habibi',
            'subdomain' => 'deja-pris',
            'activity_type' => 'Restaurant',
            'theme_color' => '#123456',
            'currency' => 'F',
            'exchange_rate' => 600,
            'owner_code' => '4321',
        ]);

        $this->put('http://nouveau-menu.localhost:8083/proprietaire/entreprise', [
            'name' => $company->name,
            'subdomain' => 'deja-pris',
            'activity_type' => $company->activity_type,
            'theme_color' => $company->theme_color,
            'menu_layout' => $company->menu_layout,
            'currency' => $company->currency,
            'exchange_rate' => $company->exchange_rate,
        ])
            ->assertSessionHasErrors('subdomain');

        $this->assertDatabaseHas('companies', ['id' => $company->id, 'subdomain' => 'nouveau-menu']);
    }

    public function test_super_admin_can_create_a_company(): void
    {
        $this->get('/super-admin/connexion')
            ->assertOk()
            ->assertSee('Super admin');

        $this->post('/super-admin/connexion', ['password' => '123456'])
            ->assertRedirect(route('super-admin.dashboard'));

        $this->get('/super-admin')
            ->assertOk()
            ->assertSee('Gestion des établissements');

        $this->post('/super-admin/entreprises', [
            'name' => 'Casa Brisa',
            'subdomain' => 'casabrisa',
            'activity_type' => 'Restaurant',
            'theme_color' => '#123456',
            'currency' => 'F',
            'exchange_rate' => 600,
            'owner_code' => 'abcd',
        ])->assertRedirect(route('super-admin.dashboard'));

        $this->assertDatabaseHas('companies', ['name' => 'Casa Brisa', 'subdomain' => 'casabrisa']);
    }

    public function test_super_admin_can_duplicate_a_company_menu_with_a_unique_copy_subdomain(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('logos/logo.png', 'logo');
        Storage::disk('public')->put('categories/food.png', 'food');
        Storage::disk('public')->put('categories/plates.png', 'plates');

        $company = Company::findOrFail(1);
        $parent = $company->categories()->where('name', 'Food')->firstOrFail();
        $child = $parent->children()->where('name', 'Plats')->firstOrFail();
        $parent->update(['image_path' => 'categories/food.png']);
        $child->update(['image_path' => 'categories/plates.png']);
        $company->update(['logo_path' => 'logos/logo.png']);

        $this->withSession(['super_admin_authenticated' => true])
            ->get('/super-admin')
            ->assertOk()
            ->assertSee('Dupliquer le menu');

        $this->post(route('super-admin.companies.duplicate', $company))
            ->assertRedirect(route('super-admin.dashboard'))
            ->assertSessionHas('success');

        $duplicate = Company::where('subdomain', 'lecomptoir-copie')->firstOrFail();
        $duplicateParent = $duplicate->categories()->whereNull('parent_id')->where('name', 'Food')->firstOrFail();
        $duplicateChild = $duplicateParent->children()->where('name', 'Plats')->firstOrFail();
        $this->assertSame('Le Comptoir (copie)', $duplicate->name);
        $this->assertSame($company->getRawOriginal('owner_code'), $duplicate->getRawOriginal('owner_code'));
        $this->assertSame($company->categories()->count(), $duplicate->categories()->count());
        $this->assertSame($company->products()->count(), $duplicate->products()->count());
        $this->assertDatabaseHas('products', [
            'company_id' => $duplicate->id,
            'category_id' => $duplicateChild->id,
            'name' => 'Poulet braisé',
        ]);
        Storage::disk('public')->assertExists($duplicate->logo_path);
        Storage::disk('public')->assertExists($duplicateParent->image_path);
        Storage::disk('public')->assertExists($duplicateChild->image_path);
        $this->assertNotSame($company->logo_path, $duplicate->logo_path);
        $this->assertNotSame($parent->image_path, $duplicateParent->image_path);

        $this->get('http://lecomptoir-copie.localhost:8083/')
            ->assertOk()
            ->assertSee('Le Comptoir (copie)')
            ->assertSee('Poulet braisé');

        $this->post(route('super-admin.companies.duplicate', $company))
            ->assertRedirect(route('super-admin.dashboard'));
        $this->assertDatabaseHas('companies', ['subdomain' => 'lecomptoir-copie-2']);
    }

    public function test_super_admin_duplicates_the_selected_company(): void
    {
        $selected = Company::create([
            'name' => 'Sélection',
            'subdomain' => 'selection',
            'activity_type' => 'Restaurant',
            'theme_color' => '#123456',
            'currency' => 'F',
            'exchange_rate' => 600,
            'owner_code' => '4321',
        ]);
        $category = $selected->categories()->create(['name' => 'Entrées']);
        $selected->products()->create([
            'category_id' => $category->id,
            'name' => 'Produit sélectionné',
            'price' => 1200,
        ]);

        $this->withSession(['super_admin_authenticated' => true])
            ->post(route('super-admin.companies.duplicate', $selected))
            ->assertRedirect(route('super-admin.dashboard'));

        $duplicate = Company::where('subdomain', 'selection-copie')->firstOrFail();
        $this->assertDatabaseHas('products', [
            'company_id' => $duplicate->id,
            'name' => 'Produit sélectionné',
        ]);
        $this->assertDatabaseMissing('companies', ['subdomain' => 'lecomptoir-copie']);
    }

    public function test_super_admin_can_delete_the_selected_company_and_its_assets(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('logos/selected.png', 'logo');
        Storage::disk('public')->put('categories/selected.png', 'category');
        Storage::disk('public')->put('products/selected.png', 'product');

        $selected = Company::findOrFail(1);
        $category = $selected->categories()->firstOrFail();
        $product = $selected->products()->firstOrFail();
        $selected->update(['logo_path' => 'logos/selected.png']);
        $category->update(['image_path' => 'categories/selected.png']);
        $product->update(['image_path' => 'products/selected.png']);

        $other = Company::create([
            'name' => 'Autre',
            'subdomain' => 'autre',
            'activity_type' => 'Restaurant',
            'theme_color' => '#123456',
            'currency' => 'F',
            'exchange_rate' => 600,
            'owner_code' => '9876',
        ]);

        $this->withSession(['super_admin_authenticated' => true])
            ->delete(route('super-admin.companies.destroy', $selected))
            ->assertRedirect(route('super-admin.dashboard'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('companies', ['id' => $selected->id]);
        $this->assertDatabaseMissing('categories', ['company_id' => $selected->id]);
        $this->assertDatabaseMissing('products', ['company_id' => $selected->id]);
        $this->assertDatabaseHas('companies', ['id' => $other->id]);
        Storage::disk('public')->assertMissing('logos/selected.png');
        Storage::disk('public')->assertMissing('categories/selected.png');
        Storage::disk('public')->assertMissing('products/selected.png');
    }

    public function test_tenant_subdomain_resolves_the_correct_company(): void
    {
        $this->get('http://lecomptoir.barmenu.site/')
            ->assertOk()
            ->assertSee('Le Comptoir');
    }

    public function test_tenant_subdomain_resolves_locally_under_localhost(): void
    {
        $company = Company::create([
            'name' => 'Habibi',
            'subdomain' => 'habibi-local',
            'activity_type' => 'Restaurant',
            'theme_color' => '#123456',
            'currency' => 'F',
            'exchange_rate' => 600,
            'owner_code' => '4321',
        ]);

        $this->get('http://habibi-local.localhost:8083/')
            ->assertOk()
            ->assertSee($company->name)
            ->assertDontSee('Le Comptoir');
    }

    public function test_super_admin_shows_local_company_link_with_current_port(): void
    {
        $this->withSession(['super_admin_authenticated' => true])
            ->get('http://127.0.0.1:8083/super-admin')
            ->assertOk()
            ->assertSee('http://lecomptoir.localhost:8083/proprietaire/connexion');
    }

    public function test_unknown_company_subdomain_returns_404(): void
    {
        $this->get('http://inconnue.barmenu.site/')
            ->assertNotFound();
    }

    public function test_main_domain_is_not_treated_as_a_company(): void
    {
        $this->get('http://barmenu.site/')
            ->assertOk()
            ->assertSee('Choisissez votre établissement');
    }

    public function test_tenant_isolation_prevents_cross_company_access(): void
    {
        $secondCompany = Company::create([
            'name' => 'Habibi',
            'subdomain' => 'habibi',
            'activity_type' => 'Restaurant',
            'theme_color' => '#123456',
            'currency' => 'F',
            'exchange_rate' => 600,
            'owner_code' => '4321',
        ]);

        $secondCompany->categories()->create(['name' => 'Entrées']);
        $secondCompany->products()->create([
            'category_id' => $secondCompany->categories()->firstOrFail()->id,
            'name' => 'Mezze',
            'description' => 'Produit de l’entreprise Habibi',
            'price' => 4000,
            'is_available' => true,
        ]);

        $this->get('http://habibi.barmenu.site/')
            ->assertOk()
            ->assertSee('Habibi')
            ->assertSee('Mezze')
            ->assertDontSee('Bière blonde');
    }

    public function test_foreign_resource_cannot_be_modified_from_another_company(): void
    {
        $secondCompany = Company::create([
            'name' => 'Habibi',
            'subdomain' => 'habibi-foreign',
            'activity_type' => 'Restaurant',
            'theme_color' => '#123456',
            'currency' => 'F',
            'exchange_rate' => 600,
            'owner_code' => '4321',
        ]);

        $category = $secondCompany->categories()->create(['name' => 'Entrées']);
        $product = $secondCompany->products()->create([
            'category_id' => $category->id,
            'name' => 'Produit étranger',
            'description' => 'Ce produit ne doit pas être modifiable ici.',
            'price' => 3000,
            'is_available' => true,
        ]);

        $this->withServerVariables(['HTTP_HOST' => 'lecomptoir.barmenu.site'])
            ->withSession(['owner_authenticated' => true, 'owner_company_id' => 1])
            ->put('http://lecomptoir.barmenu.site/proprietaire/produits/'.$product->id, [
                'category_id' => $category->id,
                'name' => 'Tentative de modification',
                'description' => 'Ce produit est interdit.',
                'price' => 9999,
            ])
            ->assertNotFound();
    }
}
