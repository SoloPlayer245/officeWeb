<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function landingpage()
    {
        $gallery1 = Gallery::where('status', 1)
            ->where('tipe', 'gambar_1')
            ->first();

        $gallery2 = Gallery::where('status', 1)
            ->where('tipe', 'gambar_2')
            ->first();

        $gallery3 = Gallery::where('status', 1)
            ->where('tipe', 'gambar_3')
            ->first();

        $article = Article::latest()->paginate(3);
        return view('user.index', compact('gallery1', 'gallery2', 'gallery3', 'article'));
    }

    public function index()
    {
        $gallery = gallery::all();
        return view('admin.gallery.index', compact('gallery'));
    }

    public function create()
    {
        return view('admin.gallery.add');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tipe' => 'required|in:gambar_1,gambar_2,gambar_3',
            'status' => 'required|in:active,nonactive',
        ]);

        // simpan ke storage/app/public/gallery_image
        $validatedData['gambar'] = $request->file('gambar')
            ->store('gallery_image', 'public');

        Gallery::create($validatedData);

        return redirect()->route('gallery')
            ->with('success', 'Gambar berhasil ditambahkan.');
    }


    public function publish($id)
        {
            $gallery = Gallery::findOrFail($id);

            // Jika sudah active → nonaktifkan
            if ($gallery->status === 'active') {
                $gallery->update([
                    'status' => 'nonactive'
                ]);

                return response()->json([
                    'success' => true,
                    'status' => 'nonactive',
                    'message' => 'Gallery berhasil dinonaktifkan'
                ]);
            }

            // Cek apakah sudah ada gallery ACTIVE di tipe yang sama
            $activeSameType = Gallery::where('tipe', $gallery->tipe)
                ->where('status', 'active')
                ->exists();

            if ($activeSameType) {
                return response()->json([
                    'success' => false,
                    'status' => $gallery->status,
                    'message' => 'Hanya boleh 1 gallery aktif untuk tipe ' . $gallery->tipe
                ], 400);
            }

            // Aktifkan gallery
            $gallery->update([
                'status' => 'active'
            ]);

            return response()->json([
                'success' => true,
                'status' => 'active',
                'message' => 'Gallery berhasil dipublish'
            ]);
        }


    public function edit($id)
    {
        $gallery=gallery::findOrFail($id);
        return view('admin.gallery.edit', compact('gallery'));
    }

    public function show($id)
    {
        return view('admin.gallery.add');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tipe' => 'required|in:gambar_1,gambar_2,gambar_3',
            'status' => 'required|in:active,nonactive',
        ]);

        $gallery = gallery::findOrFail($id);

        if ($request->hasFile('gambar')) {

            // hapus gambar lama
            if ($gallery->gambar) {
                Storage::disk('public')->delete($gallery->gambar);
            }

            // upload baru
            $validated['gambar'] = $request->file('gambar')
                ->store('gallery_image', 'public');
        }
        // Update data gallery
        $gallery->update($validated);

        // Redirect sukses
        return redirect()->route('gallery')
        ->with('success', 'gallery berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
            $gallery= gallery::findOrFail($id);

            if ($gallery->gambar && Storage::disk('public')->exists($gallery->gambar)) {
            Storage::disk('public')->delete($gallery->gambar);
        }

            $gallery->delete();
            return redirect()->route('gallery')
                ->with('success', 'gallery berhasil dihapus!');
    }
}
