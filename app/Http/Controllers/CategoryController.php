<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Vault;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:30', 'unique:categories,name'],
            'color' => ['required', 'string', 'regex:/^(?:blue|purple|teal|amber|rose|emerald|#[0-9A-Fa-f]{6})$/'],
            'is_pinned' => ['boolean'],
        ], [
            'color.regex' => 'Warna badge harus berupa nama preset atau kode HEX yang valid.',
        ]);

        $validated['is_pinned'] = $request->boolean('is_pinned');

        Category::create($validated);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function togglePin(Category $category)
    {
        $category->update(['is_pinned' => ! $category->is_pinned]);

        return back()->with('success', 'Filter kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->name === 'Catatan') {
            return back()->withErrors([
                'category_delete' => 'Kategori Catatan adalah fallback default dan tidak dapat dihapus.',
            ]);
        }

        DB::transaction(function () use ($category) {
            Vault::where('category', $category->name)->update(['category' => 'Catatan']);
            $category->delete();
        });

        return back()->with('success', 'Kategori berhasil dihapus. Vault terkait dipindahkan ke Catatan.');
    }
}
