<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::query()->withCount('menuItems')->orderBy('sort_order')->orderBy('name')->paginate(20),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:categories,name'],
        ]);
        $slug = Str::slug($validated['name']);

        if ($slug === '') {
            return back()->withErrors(['name' => 'Choisissez un nom de catégorie valide.'])->withInput();
        }

        if (Category::query()->where('slug', $slug)->exists()) {
            return back()->withErrors(['name' => 'Une catégorie utilise déjà ce nom.'])->withInput();
        }

        Category::query()->create([
            'name' => $validated['name'],
            'slug' => $slug,
            'sort_order' => ((int) Category::query()->max('sort_order')) + 1,
        ]);

        return to_route('admin.categories.index')->with('success', 'Catégorie créée.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:categories,name,'.$category->id],
        ]);
        $slug = Str::slug($validated['name']);

        if ($slug === '') {
            return back()->withErrors(['name' => 'Choisissez un nom de catégorie valide.'])->withInput();
        }

        $existingSlug = Category::query()
            ->where('slug', $slug)
            ->where('id', '!=', $category->id)
            ->exists();

        if ($existingSlug) {
            return back()->withErrors(['name' => 'Une catégorie utilise déjà ce nom.'])->withInput();
        }

        DB::transaction(function () use ($category, $validated, $slug): void {
            if ($category->slug !== $slug) {
                $category->menuItems()->update(['category' => $slug]);
            }

            $category->update(['name' => $validated['name'], 'slug' => $slug]);
        });

        return to_route('admin.categories.index')->with('success', 'Catégorie modifiée.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->menuItems()->exists()) {
            return back()->withErrors(['category' => 'Déplacez ou supprimez les plats de cette catégorie avant de la supprimer.']);
        }

        $category->delete();

        return to_route('admin.categories.index')->with('success', 'Catégorie supprimée.');
    }
}
