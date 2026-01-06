<?php

namespace App\Http\Controllers;

use App\Models\Jasa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JasaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jasa = Jasa::latest()->get();;
        return view('admin.jasa.index', compact('jasa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.jasa.add');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    // Validasi Input
    
    $validatedData = $request->validate([
        'nama_paket' => 'required|string|max:255',
        'meta_description' => 'nullable|string',
        'detail_paket' => 'required|string',
        'fitur' => 'required|array|max:10',
        'fitur.*' => 'required|string|max:255',
        'bonus' => 'nullable|array|max:10',
        'bonus.*' => 'nullable|string|max:255',
        'image_jasa' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        'harga_jasa' => 'required|numeric',
    ]);

    // Upload Gambar
    if ($request->hasFile('image_jasa')) {
        $validatedData['image_jasa'] = $request->file('image_jasa')
            ->store('jasa_images', 'public');
    }

    $validatedData['fitur'] = json_encode($validatedData['fitur']);

    $validatedData['bonus'] = json_encode($validatedData['bonus']);

    $validatedData['harga_jasa'] = preg_replace('/[^0-9]/', '', $request->harga_jasa);
    // Simpan ke Database
    Jasa::create($validatedData);

    return redirect()->route('jasa')
        ->with('success', 'Jasa baru berhasil ditambahkan!');
}


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $jasa = Jasa::all();
        return view('layanan', compact('jasa'));
    }

    /**
     * Show the form for editin the specified resource.
     */
    public function edit( $id)
    {
        $jasa = Jasa::findOrFail($id);
        return view('admin.jasa.edit', compact('jasa'));
    }

    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, string $id)
{
    $validatedData = $request->validate([
        'nama_paket' => 'required|string|max:255',
        'meta_description' => 'nullable|string|max:1000',
        'detail_paket' => 'required|string',
        'fitur' => 'required|array|max:10',
        'fitur.*' => 'required|string|max:255',
        'bonus' => 'nullable|array|max:10',
        'bonus.*' => 'nullable|string|max:255',
        'image_jasa' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'harga_jasa' => 'required|numeric|max:1000000000',
    ]);

    $jasa = Jasa::findOrFail($id);

    // handle image
    if ($request->hasFile('image_jasa')) {
        if ($jasa->image_jasa) {
            Storage::disk('public')->delete($jasa->image_jasa);
        }

        $validatedData['image_jasa'] = $request
            ->file('image_jasa')
            ->store('jasa_images', 'public');
    }

    // PENTING: konsisten simpan JSON
   $validatedData['fitur'] = json_encode($validatedData['fitur']);

    $validatedData['bonus'] = json_encode($validatedData['bonus']);

    $validatedData['harga_jasa'] = preg_replace('/[^0-9]/', '', $request->harga_jasa);

    $jasa->update($validatedData);

    return redirect()->route('jasa')
        ->with('success', 'Jasa berhasil diperbarui!');
}



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $jasa= Jasa::findOrFail($id);

         if ($jasa->image_jasa && Storage::disk('public')->exists($jasa->image_jasa)) {
        Storage::disk('public')->delete($jasa->image_jasa);
    }

        $jasa->delete();
        return redirect()->route('jasa')
            ->with('success', 'Jasa berhasil dihapus!');
    }

    public function detail($id)
    {

        $jasa= Jasa::FindorFail($id);
        return view('user.DetailPaket', compact('jasa'));

    }
}
