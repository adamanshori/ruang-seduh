<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryRequest;
use App\Models\Gallery;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function __construct(private readonly ImageUploadService $imageUploadService) {}

    public function index(Request $request): View
    {
        $category = $request->string('category')->toString();

        $galleries = Gallery::query()
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.galleries.index', [
            'galleries' => $galleries,
            'categories' => ['Suasana', 'Seduhan', 'Menu', 'Kegiatan'],
            'selectedCategory' => $category,
        ]);
    }

    public function create(): View
    {
        return view('admin.galleries.create', [
            'categories' => ['Suasana', 'Seduhan', 'Menu', 'Kegiatan'],
        ]);
    }

    public function store(GalleryRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['image'] = $this->imageUploadService->replace($request->file('image'), 'galleries');

        Gallery::create($data);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery): View
    {
        return view('admin.galleries.edit', [
            'gallery' => $gallery,
            'categories' => ['Suasana', 'Seduhan', 'Menu', 'Kegiatan'],
        ]);
    }

    public function update(GalleryRequest $request, Gallery $gallery): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['image'] = $this->imageUploadService->replace(
            $request->file('image'),
            'galleries',
            $gallery->image
        );

        $gallery->update($data);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $this->imageUploadService->delete($gallery->image);
        $gallery->delete();

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}
