<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $article = Article::latest()->get();
        return view('admin.article.index', compact('article'));
    }

    public function baca($id)
    {
        $news = Article::findOrFail($id);
        return view('user.baca', compact('news'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.article.add');
    }

    public function artikel()
    {
        $articles = Article::latest()->paginate(9);
        return view('user.artikel', compact('articles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'tipe_artikel' => 'required|in:berita,penginapan',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'meta_description' => 'nullable|string',
        ]);

        // simpan ke storage/app/public/article_image
        $validatedData['image'] = $request->file('image')
            ->store('article_image', 'public');

        Article::create($validatedData);

        return redirect()->route('article')
            ->with('success', 'Gambar berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $article = Article::findOrFail($id);
        return view('admin.article.edit', compact('article'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'tipe_artikel' => 'required|in:berita,penginapan',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'meta_description' => 'nullable|string',
        ]);

        $article = Article::findOrFail($id);

        if ($request->hasFile('image')) {

            // hapus gambar lama
            if ($article->image) {
                Storage::disk('public')->delete($article->image);
            }

            // upload baru
            $validatedData['image'] = $request->file('image')
                ->store('article_image', 'public');
        }
        // Update data article
        $article->update($validatedData);

        // Redirect sukses
        return redirect()->route('article')
        ->with('success', 'Artikel berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $article = Article::findOrFail($id);

        if ($article->image && Storage::disk('public')->exists($article->image)) {
            Storage::disk('public')->delete($article->image);
        }

        $article->delete();

        return redirect()->route('article')
            ->with('success', 'Artikel berhasil dihapus.');
    }
}
