<?php

namespace App\Http\Controllers;

use App\Http\Middleware\ResolveCompany;
use App\Models\Category;
use App\Models\Company;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OwnerController extends Controller
{
    public function login(Request $request): View
    {
        $company = ResolveCompany::currentCompany($request);

        abort_unless($company, 404, 'Entreprise introuvable.');

        return view('owner.login', compact('company'));
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $company = ResolveCompany::currentCompany($request);

        abort_unless($company, 404, 'Entreprise introuvable.');

        $credentials = $request->validate(['code' => ['required', 'string', 'max:30']]);

        if (! Hash::check($credentials['code'], $company->owner_code)) {
            return back()->withErrors(['code' => 'Code incorrect. Veuillez réessayer.']);
        }

        $request->session()->regenerate();
        $request->session()->put('owner_authenticated', true);
        $request->session()->put('owner_company_id', $company->id);

        return redirect()->route('owner.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('menu');
    }

    public function dashboard(Request $request): View
    {
        $company = $this->currentCompany($request);
        $company->load(['categories.children', 'categories.products']);
        $categories = $company->categories;

        return view('owner.dashboard', compact('company', 'categories'));
    }

    public function updateCompany(Request $request): RedirectResponse
    {
        $company = $this->currentCompany($request);
        $request->merge([
            'subdomain' => strtolower(trim((string) $request->input('subdomain'))),
        ]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'subdomain' => [
                'required',
                'string',
                'max:63',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('companies', 'subdomain')->ignore($company->id),
                'not_in:www',
            ],
            'activity_type' => ['required', 'string', 'max:100'],
            'slogan' => ['nullable', 'string', 'max:180'],
            'menu_tagline' => ['nullable', 'string', 'max:180'],
            'address' => ['nullable', 'string', 'max:180'],
            'whatsapp_number' => ['nullable', 'string', 'max:16', 'regex:/^\+?[1-9][0-9]{7,14}$/'],
            'theme_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'menu_layout' => ['required', Rule::in([
                'classic', 'category_grid', 'editorial', 'bistro', 'minimal',
                'market', 'cards', 'elegant', 'compact', 'modern',
            ])],
            'currency' => ['required', Rule::in(['$', 'F'])],
            'exchange_rate' => ['required', 'numeric', 'gt:0', 'max:9999999999'],
            'owner_code' => ['nullable', 'string', 'min:4', 'max:30'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('logos', 'public');
        }
        unset($data['logo']);

        if (! empty($data['whatsapp_number'])) {
            $data['whatsapp_number'] = ltrim($data['whatsapp_number'], '+');
        }

        if (empty($data['owner_code'])) {
            unset($data['owner_code']);
        }

        $company->update($data);

        if ($company->wasChanged('subdomain')) {
            $newLoginUrl = $this->ownerLoginUrl($request, $company);

            return redirect()->to($newLoginUrl.'?subdomain_updated=1');
        }

        return back()->with('success', 'Les informations de l’établissement ont été mises à jour.');
    }

    private function ownerLoginUrl(Request $request, Company $company): string
    {
        $host = strtolower($request->getHost());
        $tenantHost = null;
        $tenantDomains = array_filter(array_map(
            'trim',
            explode(',', (string) config('app.tenant_domains', 'barmenu.site,barmenu.test')),
        ));

        if (in_array($host, ['localhost', '127.0.0.1', '[::1]'], true) || str_ends_with($host, '.localhost')) {
            $tenantHost = $company->subdomain.'.localhost';
        } else {
            foreach ($tenantDomains as $domain) {
                if (str_ends_with($host, '.'.strtolower($domain))) {
                    $tenantHost = $company->subdomain.'.'.strtolower($domain);
                    break;
                }
            }
        }

        if (! $tenantHost) {
            $tenantDomain = strtolower(reset($tenantDomains) ?: 'barmenu.site');
            $tenantHost = $company->subdomain.'.'.$tenantDomain;
        }

        $port = $request->getPort();
        $portSuffix = in_array($port, [80, 443], true) ? '' : ':'.$port;

        return $request->getScheme().'://'.$tenantHost.$portSuffix.route('owner.login', [], false);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $company = $this->currentCompany($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'image' => ['nullable', 'image', 'max:2048'],
            'parent_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->where('company_id', $company->id)->whereNull('parent_id')),
            ],
        ]);
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('categories', 'public');
        }
        unset($data['image']);
        $company->categories()->create($data);

        return back()->with('success', 'La catégorie a été ajoutée.');
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $company = $this->currentCompany($request);
        $this->ensureCompanyCategory($company, $category);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);
        if ($request->hasFile('image')) {
            $previousImage = $category->image_path;
            $data['image_path'] = $request->file('image')->store('categories', 'public');
            unset($data['image']);
            $category->update($data);
            if ($previousImage) {
                Storage::disk('public')->delete($previousImage);
            }

            return back()->with('success', 'La catégorie et son image ont été modifiées.');
        }
        $category->update($data);

        return back()->with('success', 'La catégorie a été modifiée.');
    }

    public function deleteCategory(Request $request, Category $category): RedirectResponse
    {
        $company = $this->currentCompany($request);
        $this->ensureCompanyCategory($company, $category);
        $children = $category->children()->get();
        $imagePaths = $children->pluck('image_path')->push($category->image_path)->filter()->all();
        $category->children()->delete();
        $category->delete();
        if ($imagePaths) {
            Storage::disk('public')->delete($imagePaths);
        }

        return back()->with('success', 'La catégorie et ses produits ont été supprimés.');
    }

    public function storeProduct(Request $request): RedirectResponse|JsonResponse
    {
        $company = $this->currentCompany($request);
        $data = $this->validatedProduct($request, $company);
        $product = $company->products()->create($data);

        if ($request->expectsJson()) {
            $categories = $company->categories()->with('parent')->get();

            return response()->json([
                'message' => 'Le produit a été ajouté.',
                'html' => view('owner.partials.product-row', compact('product', 'categories'))->render(),
                'count' => $company->products()->count(),
            ], 201);
        }

        return back()->with('success', 'Le produit a été ajouté.');
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $company = $this->currentCompany($request);
        $product = $company->products()->findOrFail($product->id);
        $data = $this->validatedProduct($request, $company, false);
        $product->update($data);

        return back()->with('success', 'Le produit a été modifié.');
    }

    public function updateProducts(Request $request): RedirectResponse
    {
        $company = $this->currentCompany($request);
        $data = $request->validate([
            'products' => ['required', 'array', 'min:1'],
            'products.*.category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->where('company_id', $company->id)),
            ],
            'products.*.name' => ['required', 'string', 'max:120'],
            'products.*.description' => ['nullable', 'string', 'max:1000'],
            'products.*.price' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'products.*.is_available' => ['required', 'boolean'],
        ]);

        DB::transaction(function () use ($company, $data): void {
            foreach ($data['products'] as $productId => $productData) {
                $company->products()->findOrFail($productId)->update($productData);
            }
        });

        return back()->with('success', 'Les modifications des produits ont été enregistrées.');
    }

    public function deleteProduct(Request $request, Product $product): RedirectResponse
    {
        $company = $this->currentCompany($request);
        $product = $company->products()->findOrFail($product->id);
        $product->delete();

        return back()->with('success', 'Le produit a été supprimé.');
    }

    private function validatedProduct(Request $request, Company $company, bool $defaultAvailable = true): array
    {
        $data = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->where('company_id', $company->id)),
            ],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'is_available' => ['nullable', 'boolean'],
        ]);
        $data['is_available'] = $request->has('is_available')
            ? $request->boolean('is_available')
            : $defaultAvailable;

        return $data;
    }

    private function ensureCompanyCategory(Company $company, Category $category): void
    {
        abort_unless($category->company_id === $company->id, 404);
    }

    private function currentCompany(Request $request): Company
    {
        $company = $request->attributes->get('company') ?? ResolveCompany::currentCompany($request);

        abort_unless($company instanceof Company, 404, 'Entreprise introuvable.');

        return $company;
    }
}
