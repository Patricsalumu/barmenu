<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class SuperAdminController extends Controller
{
    public function login(): View
    {
        return view('super-admin.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'password' => ['required', 'string'],
        ]);

        $expectedPassword = env('SUPER_ADMIN_PASSWORD', '123456');

        if (($credentials['password'] ?? '') !== (string) $expectedPassword) {
            return back()->withErrors(['password' => 'Mot de passe incorrect.']);
        }

        $request->session()->regenerate();
        $request->session()->put('super_admin_authenticated', true);

        return redirect()->route('super-admin.dashboard');
    }

    public function dashboard(): View
    {
        $companies = Company::orderBy('name')->get();

        return view('super-admin.dashboard', compact('companies'));
    }

    public function storeCompany(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'subdomain' => [
                'required',
                'string',
                'max:63',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('companies', 'subdomain'),
                'not_in:www',
            ],
            'activity_type' => ['required', 'string', 'max:100'],
            'slogan' => ['nullable', 'string', 'max:180'],
            'menu_tagline' => ['nullable', 'string', 'max:180'],
            'address' => ['nullable', 'string', 'max:180'],
            'theme_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'currency' => ['required', 'string', 'max:3'],
            'exchange_rate' => ['required', 'numeric', 'gt:0', 'max:9999999999'],
            'owner_code' => ['required', 'string', 'min:4', 'max:30'],
        ]);

        $data['subdomain'] = strtolower($data['subdomain']);

        Company::create($data);

        return redirect()->route('super-admin.dashboard')->with('success', 'L’entreprise a été créée avec succès.');
    }

    public function duplicateCompany(Company $company): RedirectResponse
    {
        $copiedFiles = [];

        try {
            $duplicate = DB::transaction(function () use ($company, &$copiedFiles) {
                $duplicate = $company->replicate(['subdomain']);
                $copyLabel = ' (copie)';
                $duplicate->name = mb_substr($company->name, 0, 120 - mb_strlen($copyLabel)).$copyLabel;
                $duplicate->subdomain = $this->nextCopySubdomain($company->subdomain);
                $duplicate->save();

                $duplicate->logo_path = $this->copyPublicAsset($company->logo_path, $duplicate->id, 'logos', $company->id, $copiedFiles);
                $duplicate->save();

                $categories = $company->categories()->get()->keyBy('id');
                $pendingCategories = $categories->all();
                $categoryIds = [];

                while ($pendingCategories !== []) {
                    $createdCategory = false;

                    foreach ($pendingCategories as $categoryId => $category) {
                        if ($category->parent_id !== null && ! isset($categoryIds[$category->parent_id])) {
                            continue;
                        }

                        $categoryCopy = $category->replicate(['company_id']);
                        $categoryCopy->company_id = $duplicate->id;
                        $categoryCopy->parent_id = $category->parent_id === null ? null : $categoryIds[$category->parent_id];
                        $categoryCopy->image_path = $this->copyPublicAsset(
                            $category->image_path,
                            $duplicate->id,
                            'categories',
                            $category->id,
                            $copiedFiles,
                        );
                        $categoryCopy->save();
                        $categoryIds[$categoryId] = $categoryCopy->id;
                        unset($pendingCategories[$categoryId]);
                        $createdCategory = true;
                    }

                    if (! $createdCategory) {
                        throw new RuntimeException('La hiérarchie des catégories de cette entreprise est invalide.');
                    }
                }

                foreach ($company->products as $product) {
                    $productCopy = $product->replicate(['company_id', 'category_id']);
                    $productCopy->company_id = $duplicate->id;
                    $productCopy->category_id = $categoryIds[$product->category_id];
                    $productCopy->image_path = $this->copyPublicAsset(
                        $product->image_path,
                        $duplicate->id,
                        'products',
                        $product->id,
                        $copiedFiles,
                    );
                    $productCopy->save();
                }

                return $duplicate;
            });
        } catch (Throwable $exception) {
            if ($copiedFiles !== []) {
                try {
                    if (! Storage::disk('public')->delete($copiedFiles)) {
                        Log::error('Impossible de nettoyer les fichiers créés pendant la duplication du menu.', [
                            'paths' => $copiedFiles,
                        ]);
                    }
                } catch (Throwable $cleanupException) {
                    Log::error('Erreur pendant le nettoyage des fichiers de duplication.', [
                        'paths' => $copiedFiles,
                        'exception' => $cleanupException,
                    ]);
                }
            }

            throw $exception;
        }

        return redirect()->route('super-admin.dashboard')->with(
            'success',
            'Le menu a été dupliqué sous le nom « '.$duplicate->name.' » ('.$duplicate->subdomain.'). Le code propriétaire reste identique.',
        );
    }

    public function destroyCompany(Company $company): RedirectResponse
    {
        $assetPaths = collect([$company->logo_path])
            ->merge($company->categories()->pluck('image_path'))
            ->merge($company->products()->pluck('image_path'))
            ->filter()
            ->unique()
            ->values()
            ->all();

        DB::transaction(fn () => $company->delete());

        if ($assetPaths !== [] && ! Storage::disk('public')->delete($assetPaths)) {
            throw new RuntimeException('Impossible de supprimer tous les fichiers associés à cette entreprise.');
        }

        return redirect()->route('super-admin.dashboard')->with(
            'success',
            'L’entreprise « '.$company->name.' » a été supprimée.',
        );
    }

    private function nextCopySubdomain(string $subdomain): string
    {
        $copyNumber = 1;

        do {
            $suffix = $copyNumber === 1 ? '-copie' : '-copie-'.$copyNumber;
            $prefix = rtrim(substr(strtolower($subdomain), 0, 63 - strlen($suffix)), '-');
            $candidate = $prefix.$suffix;
            $copyNumber++;
        } while (Company::where('subdomain', $candidate)->exists());

        return $candidate;
    }

    private function copyPublicAsset(?string $path, int $companyId, string $directory, int $recordId, array &$copiedFiles): ?string
    {
        if (! $path) {
            return $path;
        }

        $destination = 'company-copies/'.$companyId.'/'.$directory.'/'.$recordId.'-'.basename($path);
        if (! Storage::disk('public')->copy($path, $destination)) {
            throw new RuntimeException('Impossible de copier un fichier associé au menu.');
        }

        $copiedFiles[] = $destination;

        return $destination;
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('super_admin_authenticated');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('super-admin.login');
    }
}
