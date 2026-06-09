<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Traits\StoresPublicUploads;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class GalleryController extends Controller
{
    use StoresPublicUploads;

    public function index(): View
    {
        return view('admin.gallery.index', [
            'items' => Gallery::latest()->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'image' => ['required', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $validated['image'] = $this->storePublicUpload($request->file('image'), 'gallery');

        Gallery::create($validated);

        return redirect()->route('admin.gallery.index')->with('success', 'Imagen agregada correctamente.');
    }

    public function edit(Gallery $gallery): View
    {
        return view('admin.gallery.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'image' => ['nullable', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($request->hasFile('image')) {
            $this->deleteImage($gallery->image);
            $validated['image'] = $this->storePublicUpload($request->file('image'), 'gallery');
        }

        $gallery->update($validated);

        return redirect()->route('admin.gallery.index')->with('success', 'Imagen actualizada correctamente.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $this->deleteImage($gallery->image);
        $gallery->delete();

        return back()->with('success', 'Imagen eliminada correctamente.');
    }

    private function deleteImage(?string $path): void
    {
        if ($path && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }
}
