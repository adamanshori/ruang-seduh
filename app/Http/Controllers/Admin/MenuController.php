<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MenuRequest;
use App\Models\Menu;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function __construct(private readonly ImageUploadService $imageUploadService) {}

    public function index(Request $request): View
    {
        $category = $request->string('category')->toString();
        $search = $request->string('q')->toString();

        $menus = Menu::query()
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($search !== '', fn ($query) => $query->where('name', 'like', '%'.$search.'%'))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.menus.index', [
            'menus' => $menus,
            'categories' => ['Kopi', 'Non-Kopi', 'Makanan', 'Dessert'],
            'selectedCategory' => $category,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.menus.create', [
            'categories' => ['Kopi', 'Non-Kopi', 'Makanan', 'Dessert'],
            'servings' => ['Hot', 'Iced', 'Hot & Iced', '-'],
        ]);
    }

    public function store(MenuRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['is_best_seller'] = $request->boolean('is_best_seller');
        $data['image'] = $this->imageUploadService->replace($request->file('image'), 'menus');

        Menu::create($data);

        return redirect()
            ->route('admin.menus.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu): View
    {
        return view('admin.menus.edit', [
            'menu' => $menu,
            'categories' => ['Kopi', 'Non-Kopi', 'Makanan', 'Dessert'],
            'servings' => ['Hot', 'Iced', 'Hot & Iced', '-'],
        ]);
    }

    public function update(MenuRequest $request, Menu $menu): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['is_best_seller'] = $request->boolean('is_best_seller');
        $data['image'] = $this->imageUploadService->replace(
            $request->file('image'),
            'menus',
            $menu->image
        );

        $menu->update($data);

        return redirect()
            ->route('admin.menus.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $this->imageUploadService->delete($menu->image);
        $menu->delete();

        return redirect()
            ->route('admin.menus.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}
