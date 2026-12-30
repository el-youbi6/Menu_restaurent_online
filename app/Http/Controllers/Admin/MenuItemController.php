<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MenuItemController extends Controller
{
    public function index(): View
    {
        return view('admin.menu-items.index', [
            'items' => MenuItem::query()->with('menuCategory')->orderByDesc('id')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.menu-items.form', [
            'item' => new MenuItem(['rating' => 5]),
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request, true);
        $imagePath = $request->file('image')->store('menu-items', 'public');

        unset($validated['image']);
        MenuItem::query()->create([
            ...$validated,
            'image' => $imagePath,
            'has_detail_wrapper' => true,
        ]);

        return to_route('admin.menu-items.index')->with('success', 'Plat ajouté.');
    }

    public function edit(MenuItem $menuItem): View
    {
        return view('admin.menu-items.form', [
            'item' => $menuItem,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $validated = $this->validatedData($request, false);
        $oldImage = $menuItem->image;
        $newImage = $request->hasFile('image')
            ? $request->file('image')->store('menu-items', 'public')
            : null;

        unset($validated['image']);
        $menuItem->fill($validated);

        if ($newImage !== null) {
            $menuItem->image = $newImage;
        }

        $menuItem->save();

        if ($newImage !== null) {
            $this->deleteUploadedImage($oldImage);
        }

        return to_route('admin.menu-items.index')->with('success', 'Plat modifié.');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $image = $menuItem->image;
        $menuItem->delete();
        $this->deleteUploadedImage($image);

        return to_route('admin.menu-items.index')->with('success', 'Plat supprimé.');
    }

    private function validatedData(Request $request, bool $imageRequired): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'category' => ['required', 'exists:categories,slug'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'image' => [
                $imageRequired ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp,avif',
                'max:5120',
            ],
        ]);
    }

    private function deleteUploadedImage(string $path): void
    {
        if (str_starts_with($path, 'menu-items/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
