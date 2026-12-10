<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::whereNull('parent_id')
            ->withCount(['products', 'children'])
            ->with(['children' => function ($query) {
                $query->with('parent')
                    ->withCount(['products', 'children'])
                    ->orderBy('nama');
            }])
            ->orderBy('nama')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $parents = Category::whereNull('parent_id')->orderBy('nama')->get();

        return view('admin.categories.create', compact('parents'));
    }

    public function store(Request $request)
    {
        Category::create($this->validatedCategoryData($request));

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category)
    {
        $category->loadCount('children');

        $parents = Category::whereNull('parent_id')
            ->where('id', '!=', $category->getKey())
            ->orderBy('nama')
            ->get();

        return view('admin.categories.edit', compact('category', 'parents'));
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validatedCategoryData($request, $category));

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists() || $category->children()->exists()) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Kategori yang masih memiliki produk atau subkategori tidak dapat dihapus.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    private function validatedCategoryData(Request $request, ?Category $category = null): array
    {
        $parentId = $request->input('parent_id');
        $nameRule = Rule::unique('categories', 'nama')->where(function ($query) use ($parentId) {
            if ($parentId === null) {
                $query->whereNull('parent_id');
                return;
            }

            $query->where('parent_id', $parentId);
        });

        if ($category) {
            $nameRule->ignore($category->getKey());
        }

        $validator = Validator::make($request->all(), [
            'nama' => ['required', 'string', 'max:100', $nameRule],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->whereNull('parent_id'),
            ],
        ], [
            'nama.unique' => 'Nama kategori sudah digunakan pada tingkat yang sama.',
            'parent_id.exists' => 'Induk kategori harus berupa kategori utama yang tersedia.',
        ]);

        $validator->after(function ($validator) use ($category, $parentId) {
            if ($category && $parentId !== null && (int) $parentId === (int) $category->getKey()) {
                $validator->errors()->add('parent_id', 'Kategori tidak dapat menjadi induk bagi dirinya sendiri.');
            }

            if ($category && $category->children()->exists() && $parentId !== null) {
                $validator->errors()->add(
                    'parent_id',
                    'Kategori yang memiliki subkategori harus tetap menjadi kategori utama.'
                );
            }
        });

        return $validator->validate();
    }
}
