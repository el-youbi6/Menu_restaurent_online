<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'items' => MenuItem::query()->orderBy('id')->limit(8)->get(),
            'category' => null,
            'search' => '',
            'categories' => Category::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function index(Request $request, ?string $category = null): View
    {
        $validated = $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        $search = trim($validated['q'] ?? '');
        $selectedCategory = $category
            ? Category::query()->where('slug', $category)->firstOrFail()
            : null;

        $items = MenuItem::query()
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('name', 'like', '%'.$search.'%')
                ->orWhere('description', 'like', '%'.$search.'%')))
            ->when($selectedCategory, fn ($query) => $query->where('category', $selectedCategory->slug))
            ->orderBy('id')
            ->get();

        return view('menu.index', [
            'items' => $items,
            'search' => $search,
            'categories' => Category::query()->orderBy('sort_order')->orderBy('id')->get(),
            'category' => $selectedCategory,
        ]);
    }
}
