<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->string('category')->toString();

        $menus = Menu::query()
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->orderBy('id')
            ->get();

        $categories = ['Kopi', 'Non-Kopi', 'Makanan', 'Dessert'];

        return view('menus.index', compact('menus', 'categories', 'category'));
    }
}
