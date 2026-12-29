<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\DiningTable;
use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\MenuIngredient;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CatalogController extends Controller
{
    private function config(string $resource): array
    {
        $all = [
            'categories' => [
                'title' => 'Kategori Menu', 'model' => Category::class,
                'fields' => [
                    ['key' => 'name', 'label' => 'Nama kategori', 'type' => 'text'],
                    ['key' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea'],
                ],
                'columns' => [['key' => 'name', 'label' => 'Kategori'], ['key' => 'description', 'label' => 'Deskripsi']],
                'unique' => ['name' => 'categories'],
            ],
            'menus' => [
                'title' => 'Menu', 'model' => Menu::class,
                'fields' => [
                    ['key' => 'category_id', 'label' => 'Kategori', 'type' => 'select', 'options' => Category::orderBy('name')->pluck('name', 'id')],
                    ['key' => 'name', 'label' => 'Nama menu', 'type' => 'text'],
                    ['key' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea'],
                    ['key' => 'price', 'label' => 'Harga (Rp)', 'type' => 'number', 'step' => '100'],
                    ['key' => 'image', 'label' => 'URL foto (opsional)', 'type' => 'text'],
                    ['key' => 'is_available', 'label' => 'Tersedia di menu pelanggan', 'type' => 'checkbox'],
                ],
                'columns' => [['key' => 'name', 'label' => 'Menu'], ['key' => 'category.name', 'label' => 'Kategori'], ['key' => 'price', 'label' => 'Harga', 'format' => 'money'], ['key' => 'is_available', 'label' => 'Status', 'format' => 'availability']],
                'unique' => [],
            ],
            'ingredients' => [
                'title' => 'Bahan Baku', 'model' => Ingredient::class,
                'fields' => [
                    ['key' => 'name', 'label' => 'Nama bahan', 'type' => 'text'],
                    ['key' => 'unit', 'label' => 'Satuan (gr, ml, pcs)', 'type' => 'text'],
                    ['key' => 'stock', 'label' => 'Stok saat ini', 'type' => 'number', 'step' => '0.001'],
                    ['key' => 'min_stock', 'label' => 'Batas stok minimum', 'type' => 'number', 'step' => '0.001'],
                ],
                'columns' => [['key' => 'name', 'label' => 'Bahan'], ['key' => 'unit', 'label' => 'Satuan'], ['key' => 'stock', 'label' => 'Stok'], ['key' => 'min_stock', 'label' => 'Min.'], ['key' => 'stock', 'label' => 'Kondisi', 'format' => 'stock']],
                'unique' => ['name' => 'ingredients'],
            ],
            'suppliers' => [
                'title' => 'Supplier', 'model' => Supplier::class,
                'fields' => [
                    ['key' => 'name', 'label' => 'Nama supplier', 'type' => 'text'],
                    ['key' => 'contact_person', 'label' => 'Nama kontak', 'type' => 'text'],
                    ['key' => 'phone', 'label' => 'Nomor telepon', 'type' => 'text'],
                    ['key' => 'email', 'label' => 'Email', 'type' => 'email'],
                    ['key' => 'address', 'label' => 'Alamat', 'type' => 'textarea'],
                ],
                'columns' => [['key' => 'name', 'label' => 'Supplier', 'format' => 'supplier'], ['key' => 'phone', 'label' => 'Kontak', 'format' => 'supplier_contact'], ['key' => 'address', 'label' => 'Alamat'], ['key' => 'purchases_count', 'label' => 'Pembelian', 'format' => 'count']],
                'unique' => ['name' => 'suppliers'],
            ],
            'tables' => [
                'title' => 'Meja & QR', 'model' => DiningTable::class,
                'fields' => [
                    ['key' => 'table_number', 'label' => 'Nomor meja', 'type' => 'text'],
                    ['key' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['available' => 'Tersedia', 'occupied' => 'Terpakai']],
                ],
                'columns' => [['key' => 'table_number', 'label' => 'Meja'], ['key' => 'status', 'label' => 'Status'], ['key' => 'qr_token', 'label' => 'Token QR']],
                'unique' => ['table_number' => 'tables'],
            ],
            'recipes' => [
                'title' => 'Resep Menu & Bahan', 'model' => MenuIngredient::class,
                'fields' => [
                    ['key' => 'menu_id', 'label' => 'Menu', 'type' => 'select', 'options' => Menu::orderBy('name')->pluck('name', 'id')],
                    ['key' => 'ingredient_id', 'label' => 'Bahan baku', 'type' => 'select', 'options' => Ingredient::orderBy('name')->pluck('name', 'id')],
                    ['key' => 'qty_needed', 'label' => 'Jumlah per porsi', 'type' => 'number', 'step' => '0.001'],
                ],
                'columns' => [['key' => 'menu.name', 'label' => 'Menu'], ['key' => 'ingredient.name', 'label' => 'Bahan'], ['key' => 'qty_needed', 'label' => 'Jumlah per porsi']],
                'unique' => [],
            ],
            'users' => [
                'title' => 'Pengguna & Role', 'model' => User::class,
                'fields' => [
                    ['key' => 'name', 'label' => 'Nama', 'type' => 'text'],
                    ['key' => 'email', 'label' => 'Email', 'type' => 'email'],
                    ['key' => 'phone', 'label' => 'Telepon', 'type' => 'text'],
                    ['key' => 'role', 'label' => 'Role', 'type' => 'select', 'options' => ['admin' => 'Admin / Owner', 'kasir' => 'Kasir', 'dapur' => 'Dapur / Barista']],
                    ['key' => 'password', 'label' => 'Kata sandi', 'type' => 'password'],
                ],
                'columns' => [['key' => 'name', 'label' => 'Nama'], ['key' => 'email', 'label' => 'Email'], ['key' => 'role_label', 'label' => 'Role']],
                'unique' => ['email' => 'users'],
            ],
        ];
        abort_unless(isset($all[$resource]), 404);

        return $all[$resource] + ['resource' => $resource];
    }

    private function query(string $resource, array $config): Builder
    {
        $query = $config['model']::query();
        return match ($resource) {
            'menus' => $query->with('category')->withCount('ingredients'),
            'recipes' => $query->with(['menu', 'ingredient']),
            'suppliers' => $query->withCount('purchases'),
            default => $query,
        };
    }

    public function index(Request $request, string $resource): View
    {
        $config = $this->config($resource);
        $query = $this->query($resource, $config);
        $search = $resource === 'suppliers' ? trim((string) $request->query('search', '')) : '';
        if ($search !== '') {
            $query->where(function (Builder $query) use ($search) {
                foreach (['name', 'contact_person', 'phone', 'email', 'address'] as $column) {
                    $query->orWhere($column, 'like', '%'.$search.'%');
                }
            });
        }
        return view('admin.catalog.index', [
            'resource' => $resource, 'config' => $config,
            'items' => $query->latest('id')->paginate(15)->withQueryString(), 'search' => $search,
        ]);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $config = $this->config($resource);
        $data = $request->validate($this->rules($request, $resource, $config));
        $this->save($resource, $config, $data);
        return redirect()->route('catalog.index', $resource)->with('success', $config['title'].' berhasil ditambahkan.');
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        $config = $this->config($resource);
        $record = $config['model']::query()->findOrFail($id);
        $data = $request->validate($this->rules($request, $resource, $config, $record));
        $this->save($resource, $config, $data, $record);
        return redirect()->route('catalog.index', $resource)->with('success', 'Perubahan berhasil disimpan.');
    }

    public function destroy(string $resource, int $id): RedirectResponse
    {
        $config = $this->config($resource);
        try {
            $config['model']::query()->findOrFail($id)->delete();
        } catch (\Throwable $exception) {
            return back()->with('error', 'Data masih digunakan oleh transaksi atau resep sehingga tidak dapat dihapus.');
        }
        return redirect()->route('catalog.index', $resource)->with('success', 'Data berhasil dihapus.');
    }

    private function rules(Request $request, string $resource, array $config, ?object $record = null): array
    {
        $rules = [];
        foreach ($config['fields'] as $field) {
            $key = $field['key'];
            $base = match ($field['type']) {
                'select' => ['required', 'string'],
                'number' => ['required', 'numeric', 'min:0'],
                'email' => [$resource === 'suppliers' ? 'nullable' : 'required', 'email', 'max:255'],
                'password' => [$record ? 'nullable' : 'required', 'string', 'min:8'],
                'checkbox' => ['nullable', 'boolean'],
                default => [in_array($key, ['name', 'table_number'], true) ? 'required' : 'nullable', 'string', 'max:255'],
            };
            if (isset($config['unique'][$key])) {
                $base[] = Rule::unique($config['unique'][$key], $key)->ignore($record?->getKey());
            }
            if ($resource === 'suppliers' && $key === 'phone') {
                $base = ['nullable', 'string', 'max:30'];
            }
            if ($resource === 'tables' && $key === 'status') {
                $base = ['required', Rule::in(['available', 'occupied'])];
            }
            if ($resource === 'users' && $key === 'role') {
                $base = ['required', Rule::in(['admin', 'kasir', 'dapur'])];
            }
            if ($resource === 'recipes' && $key === 'qty_needed') {
                $base = ['required', 'numeric', 'gt:0'];
            }
            $rules[$key] = $base;
        }
        if ($resource === 'recipes') {
            $rules['menu_id'] = ['required', 'exists:menus,id'];
            $rules['ingredient_id'] = ['required', 'exists:ingredients,id'];
        }
        if ($resource === 'menus') {
            $rules['category_id'] = ['required', 'exists:categories,id'];
            $rules['price'] = ['required', 'numeric', 'min:0'];
            $rules['is_available'] = ['nullable', 'boolean'];
        }
        if ($resource === 'ingredients') {
            $rules['stock'] = ['required', 'numeric', 'min:0'];
            $rules['min_stock'] = ['required', 'numeric', 'min:0'];
        }
        return $rules;
    }

    private function save(string $resource, array $config, array $data, ?object $record = null): void
    {
        if ($resource === 'tables' && ! $record) {
            $data['qr_token'] = Str::lower(Str::random(16));
        }
        if ($resource === 'menus') {
            $data['is_available'] = (bool) ($data['is_available'] ?? false);
        }
        if ($resource === 'users' && empty($data['password'])) {
            unset($data['password']);
        }
        if ($resource === 'recipes') {
            MenuIngredient::query()->updateOrCreate(
                Arr::only($data, ['menu_id', 'ingredient_id']),
                Arr::only($data, ['qty_needed'])
            );
            return;
        }
        $record ? $record->update($data) : $config['model']::query()->create($data);
    }
}
