@extends('layouts.dash')

@section('content')
<div class="min-h-screen py-6">
    <!-- Header -->
    <div class="px-6 mb-6">
        <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Edit Jasa</h1>
        <p class="text-gray-500 mt-1">Lengkapi data untuk jasa.</p>
    </div>

    <!-- Card Form -->
    <div class="max-w-7xl mx-auto bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-200">
        <div class="p-8">
            <form action="{{ route('Jasa.update', $jasa->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PUT')
                <div class="border-b pb-4 mb-4">
                    <h2 class="text-xl font-semibold text-gray-800">Detail Informasi</h2>
                    <p class="text-gray-500 text-sm">Isi semua kolom di bawah ini.</p>
                </div>
                <div>
                    <label for="nama_paket" class="block text-sm font-medium text-gray-700 mb-1">Nama Paket</label>
                    <input type="text" name="nama_paket" id="nama_paket" value="{{ $jasa->nama_paket }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>

                <div>
                    <label for="meta_description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Meta <span class="text-gray-400 text-xs">(opsional)</span></label>
                    <input type="text" name="meta_description" id="meta_description" value="{{ old('meta_description', $jasa->meta_description) }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                
                

                <div>
                    <label for="detail_paket" class="block text-sm font-medium text-gray-700 mb-1">Detail Paket</label>
                    <textarea name="detail_paket" id="detail_paket" rows="4"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">{{ old('detail_paket', $jasa->detail_paket) }}</textarea>
                </div>

                     <div>
                        <label for="harga_jasa" class="block text-sm font-medium text-gray-700 mb-1 capitalize">harga jasa</label>
                        <input type="number" name="harga_jasa" id="harga_jasa"  value="{{ $jasa->harga_jasa }}"
                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500 capitalize">
                    </div>  

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2 mt-8 capitalize">
                        Fitur Jasa
                    </label>
                    <div id="fiturWrapper" class="space-y-3">
                        @php
                         $fiturRaw = old('fitur', $jasa->fitur ?? '[]');

                            // Jika string JSON → ubah ke array
                            $fiturList = is_string($fiturRaw) ? json_decode($fiturRaw, true) : $fiturRaw;

                            // Jika masih null → jadikan array kosong
                            $fiturList = $fiturList ?? [];
                        @endphp

                        @foreach ($fiturList as $fitur)
                        <div class="flex items-center gap-3 group">
                            <input
                                type="text"
                                name="fitur[]"
                                value="{{ $fitur }}"
                                placeholder="Masukkan fitur..."
                                
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50
                                    focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition
                                    group-hover:bg-white shadow-sm" >
                            
                            <button
                                type="button"
                                class="removeFitur flex items-center justify-center w-10 h-10 
                                    rounded-xl border border-red-200 text-red-500 bg-red-50
                                    hover:bg-red-500 hover:text-white transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 12H6" />
                                </svg>
                            </button>
                        </div>
                        @endforeach
                    </div>

                    <button type="button" id="addFitur"
                        class="w-full mt-3 px-4 py-2 border hover:bg-blue-600 transition text-blue-600 border-blue-600 hover:text-white rounded-lg">
                        Tambah fitur +
                    </button>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2 mt-8 capitalize">
                        Bonus Jasa
                    </label>
                    <div id="bonusWrapper" class="space-y-3">
                         @php
                         $bonusRaw = old('bonus', $jasa->bonus ?? '[]');

                            // Jika string JSON → ubah ke array
                            $bonusList = is_string($bonusRaw) ? json_decode($bonusRaw, true) : $bonusRaw;

                            // Jika masih null → jadikan array kosong
                            $bonusList = $bonusList ?? [];
                        @endphp

                        @foreach ($fiturList as $bonus)
                        <div class="flex items-center gap-3 group">
                            <input
                                type="text"
                                name="bonus[]"
                                value="{{ $bonus }}"
                                placeholder="Masukkan bonus..."
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50
                                    focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition
                                    group-hover:bg-white shadow-sm"
                            >
                            
                            <button
                                type="button"
                                class="removeBonus flex items-center justify-center w-10 h-10 
                                    rounded-xl border border-red-200 text-red-500 bg-red-50
                                    hover:bg-red-500 hover:text-white transition-all"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 12H6" />
                                </svg>
                            </button>
                        </div>
                        @endforeach
                    </div>

                    <button type="button" id="addBonus"
                        class="w-full mt-3 px-4 py-2 border hover:bg-blue-600 transition text-blue-600 border-blue-600 hover:text-white rounded-lg">
                        Tambah bonus +
                    </button>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Jasa</label>

                    <div 
                        class="border-2 border-dashed border-gray-300 rounded-xl p-6 bg-gray-50 flex flex-col items-center justify-center text-center cursor-pointer hover:border-blue-500 transition"
                        onclick="document.getElementById('image_jasa').click()"
                    >
                        <!-- Icon upload -->
                        <svg class="w-12 h-12 text-gray-400 mb-3" fill="none" stroke="currentColor" stroke-width="1.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-3.314 0-6 2.686-6 6v3h12v-3c0-3.314-2.686-6-6-6z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4a4 4 0 100 8 4 4 0 000-8z"/>
                        </svg>

                        <p class="text-gray-600 font-medium">Klik untuk upload gambar</p>
                        <p class="text-xs text-gray-400 mt-1">Format: JPG, JPEG, PNG</p>

                        <!-- PREVIEW GAMBAR (image lama + image baru) -->
                        <img 
                            id="previewImage" 
                            class="mt-4 w-40 rounded-lg shadow-md {{ $jasa->image_jasa ? '' : 'hidden' }}"
                            src="{{ $jasa->image_jasa ? asset('storage/'.$jasa->image_jasa) : '' }}"
                        />
                    </div>

                    <input type="file" name="image_jasa" id="image_jasa" accept=".jpg,.jpeg,.png"
                        class="hidden"
                        onchange="previewSelectedImage(event)">
                </div>


                <div class="flex justify-end gap-3 pt-4 border-t">
                    <a href="{{ route('Jasa.index') }}"
                        class="px-6 py-3 bg-gray-500 text-white rounded-xl hover:bg-gray-600 font-medium shadow-md transition">
                        Kembali
                    </a>

                    <button type="submit"
                        class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium shadow-md transition flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 13l4 4L19 7" />
                        </svg>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    function previewSelectedImage(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('previewImage');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        }
    }
</script>
<script>
    document.getElementById('addFitur').addEventListener('click', () => {
        const wrapper = document.getElementById('fiturWrapper');
        const row = document.createElement('div');

        row.className = "flex items-center gap-3 group";
        row.innerHTML = `
            <input type="text" name="fitur[]" placeholder="Masukkan fitur..."
                class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50
                    focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition
                    group-hover:bg-white shadow-sm">
            <button type="button" class="removeFitur flex items-center justify-center w-10 h-10 rounded-xl border border-red-200 text-red-500 bg-red-50 hover:bg-red-500 hover:text-white transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 12H6" />
                </svg>
            </button>
        `;
        wrapper.appendChild(row);
    });

    document.getElementById('fiturWrapper').addEventListener('click', (e) => {
        if (e.target.classList.contains('removeFitur')) {
            e.target.closest('div').remove();
         }
    });
</script>

<script>
    document.getElementById('addBonus').addEventListener('click', () => {
        const wrapper = document.getElementById('bonusWrapper');
        const row = document.createElement('div');

        row.className = "flex items-center gap-3 group";
        row.innerHTML = `
            <input type="text" name="bonus[]" placeholder="Masukkan bonus..."
                class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50
                    focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition
                    group-hover:bg-white shadow-sm">
            <button type="button" class="removeBonus flex items-center justify-center w-10 h-10 rounded-xl border border-red-200 text-red-500 bg-red-50 hover:bg-red-500 hover:text-white transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 12H6" />
                </svg>
            </button>
        `;
        wrapper.appendChild(row);
    });

    document.getElementById('bonusWrapper').addEventListener('click', (e) => {
        if (e.target.classList.contains('removeBonus')) {
            e.target.closest('div').remove();
         }
    });
</script>
@endsection
