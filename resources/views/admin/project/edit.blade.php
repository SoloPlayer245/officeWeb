@extends('layouts.dash')

@section('content')
<div class="min-h-screen py-6">
    <!-- Header -->
    <div class="px-6 mb-6">
        <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Update Project</h1>
        <p class="text-gray-500 mt-1">Lengkapi data untuk memperbarui project .</p>
    </div>

    <!-- Card Form -->
    <div class="max-w-6xl mx-auto bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-200">
        <div class="p-8">
            <form action="{{ route('Project.update', $project->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PUT')
                <div class="border-b pb-4 mb-4">
                    <h2 class="text-xl font-semibold text-gray-800">Detail Informasi</h2>
                    <p class="text-gray-500 text-sm">Isi semua kolom di bawah ini.</p>
                </div>
                <div>
                    <label for="nama_project" class="block text-sm font-medium text-gray-700 mb-1">Nama project</label>
                    <input type="text" name="nama_project" id="nama_project" value="{{ $project->nama_project }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Project</label>
                    <textarea name="deskripsi" id="deskripsi" rows="4" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">{{old('deskripsi', $project->deskripsi)}}</textarea>
                </div>

                <div>
                    <label for="tipe_project" class="block text-sm font-medium text-gray-700 mb-1">Tipe project</label>
                    <input type="text" name="tipe_project" id="tipe_project" value="{{ $project->tipe_project }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>

                <div>
                    <label for="link_project" class="block text-sm font-medium text-gray-700 mb-1">Link project</label>
                    <input type="text" name="link_project" id="link_project" value="{{ $project->link_project }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2 capitalize">
                        teknologi project
                    </label>

                    <div id="fiturWrapper" class="space-y-3">
                           @php
                         $techRaw = old('tech', $project->tech ?? '[]');

                            // Jika string JSON → ubah ke array
                            $techList = is_string($techRaw) ? json_decode($techRaw, true) : $techRaw;

                            // Jika masih null → jadikan array kosong
                            $techList = $techList ?? [];
                        @endphp
                        @foreach ($techList as $tech)
                        <div class="flex items-center gap-3 group">
                            <input
                                type="text"
                                name="tech[]"
                                value="{{ $tech }}"
                                placeholder="Masukkan teknologi yang digunakan..."
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50
                                    focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition
                                    group-hover:bg-white shadow-sm"
                            >
                            
                            <button
                                type="button"
                                class="removeFitur flex items-center justify-center w-10 h-10 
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

                    <button type="button" id="addFitur"
                        class="w-full mt-3 px-4 py-2 border hover:bg-blue-600 transition text-blue-600 border-blue-600 hover:text-white rounded-lg">
                        Tambah Tech +
                    </button>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Project</label>

                    <div 
                        class="border-2 border-dashed border-gray-300 rounded-xl p-6 bg-gray-50 flex flex-col items-center justify-center text-center cursor-pointer hover:border-blue-500 transition"
                        onclick="document.getElementById('image_project').click()"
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
                            class="mt-4 w-40 rounded-lg shadow-md {{ $project->image_project ? '' : 'hidden' }}"
                            src="{{ $project->image_project ? asset('storage/'.$project->image_project) : '' }}"
                        />
                    </div>

                    <input type="file" name="image_project" id="image_project" accept=".jpg,.jpeg,.png"
                        class="hidden"
                        onchange="previewSelectedImage(event)">
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t">
                    <a href="{{ route('adminProject') }}"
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
            <input type="text" name="tech[]" placeholder="Masukkan teknologi yang digunakan..."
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
@endsection
