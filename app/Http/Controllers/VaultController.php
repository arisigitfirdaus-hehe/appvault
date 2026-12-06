<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Vault;
use Illuminate\Http\Request;

class VaultController extends Controller
{
    public function index(Request $request)
    {
        $allCategories = Category::orderByDesc('is_pinned')->orderBy('id')->get();

        $query = Vault::orderBy('is_pinned', 'desc')->latest();

        if ($request->filled('category') && $request->category !== 'Semua' && $allCategories->contains('name', $request->category)) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $vaults = $query->get();

        $pinnedCategories = $allCategories->where('is_pinned', true);

        return view('vaults.index', compact('vaults', 'allCategories', 'pinnedCategories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:50'],
            'content' => ['required', 'string'],
        ]);

        Vault::create($validated);

        return redirect()->route('vaults.index')->with('success', 'Catatan berhasil disimpan.');
    }

    public function togglePin(Vault $vault)
    {
        $vault->update(['is_pinned' => ! $vault->is_pinned]);

        return back();
    }

    public function destroy(Vault $vault)
    {
        $vault->delete();

        return redirect()->route('vaults.index')->with('success', 'Catatan berhasil dihapus.');
    }
}
