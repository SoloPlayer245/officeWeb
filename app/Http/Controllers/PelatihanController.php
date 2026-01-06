<?php

namespace App\Http\Controllers;

use App\Models\Pelatihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PelatihanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pelatihan = Pelatihan::latest()->get();
        return view('admin.pelatihan.index' ,compact('pelatihan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pelatihan.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validatedData = $request->validate([
            'image_pelatihan' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'pelatihan' => 'required|string|max:255',
            'deskripsi_pelatihan' => 'required|string',
            'meta_description' => 'nullable|string|max:1000',
            'fitur' => 'required|array|max:10',
            'fitur.*' => 'string|max:255',
            'harga' => 'required|numeric',
        ]);

        // Handle file upload
        if ($request->hasFile('image_pelatihan')) {
            $imagePath = $request->file('image_pelatihan')->store('pelatihan_images', 'public');
            $validatedData['image_pelatihan'] = $imagePath;
        }

        // Convert fitur array to JSON
        $validatedData['fitur'] = json_encode($validatedData['fitur']);
        
        $validatedData['harga'] = preg_replace('/[^0-9]/', '', $request->harga);

        Pelatihan::create($validatedData);

        return redirect()->route('adminPelatihan')->with('success', 'Layanan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pelatihan = Pelatihan::findOrFail($id);
        return view('user.detail', compact('pelatihan'));
    }

    public function katalogPelatihan()
    {
       $pelatihan = Pelatihan::all();
        return view('layanan', compact('pelatihan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $id)
    {
        $pelatihan = Pelatihan::findOrFail($id);
        return view('admin.pelatihan.edit', compact('pelatihan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $validatedData = $request->validate([
        'image_pelatihan' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'pelatihan' => 'required|string|max:255',
        'deskripsi_pelatihan' => 'required|string',
        'meta_description' => 'nullable|string',
        'fitur' => 'required|array',
        'harga' => 'required|numeric',
    ]);

    $pelatihan = Pelatihan::findOrFail($id);

    // Jika ada gambar baru
    if ($request->hasFile('image_pelatihan')) {

        // hapus gambar lama
        if ($pelatihan->image_pelatihan) {
            Storage::disk('public')->delete($pelatihan->image_pelatihan);
        }

        // simpan gambar baru
        $validatedData['image_pelatihan'] = $request->file('image_pelatihan')
            ->store('pelatihan_images', 'public');
    }

    // update data + path gambar
    $pelatihan->update($validatedData);

    return redirect()->route('adminPelatihan')
        ->with('success', 'Pelatihan berhasil diperbarui!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
     {
        $pelatihan= Pelatihan::findOrFail($id);

         if ($pelatihan->image_pelatihan && Storage::disk('public')->exists($pelatihan->image_pelatihan)) {
        Storage::disk('public')->delete($pelatihan->image_pelatihan);
    }

        $pelatihan->delete();
        return redirect()->route('adminPelatihan')
            ->with('success', 'pelatihan berhasil dihapus!');
    }
}
