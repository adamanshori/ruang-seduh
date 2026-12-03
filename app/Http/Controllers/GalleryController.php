<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->string('category')->toString();

        $galleries = Gallery::query()
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->latest('id')
            ->get();

        $categories = ['Suasana', 'Seduhan', 'Menu', 'Kegiatan'];

        return view('galleries.index', compact('galleries', 'categories', 'category'));
    }
}
