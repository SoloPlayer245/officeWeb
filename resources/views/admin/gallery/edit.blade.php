@extends('layouts.dash')

@section('content')
<style>
.dropdown-trigger {
    width: 100%;
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 12px 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: all 0.3s ease;
}

.dropdown-trigger:hover {
    border-color: #3b82f6;
}

.dropdown-modern.open .dropdown-trigger {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgb(59 130 246 / 20%);
}

.dropdown-arrow {
    width: 18px;
    height: 18px;
    transition: transform 0.3s ease;
    color: #6b7280;
}

.dropdown-modern.open .dropdown-arrow {
    transform: rotate(180deg);
}

.dropdown-content {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.35s ease;
    margin-top: 8px;
}

.dropdown-modern.open .dropdown-content {
    max-height: 300px;
}

.dropdown-item {
    padding: 12px 14px;
    border-radius: 10px;
    cursor: pointer;
    transition: background 0.2s, transform 0.1s;
}

.dropdown-item:hover {
    background: rgba(99,102,241,0.10);
    transform: translateX(4px);
}
</style>
<div class="min-h-screen py-6">
    <!-- Header -->
    <div class="px-6 mb-6">
        <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Edit Gambar</h1>
        <p class="text-gray-500 mt-1">Lengkapi data untuk memperbarui gambar.</p>
    </div>

    <!-- Card Form -->
    <div class="max-w-7xl mx-auto bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-200">
        <div class="p-8">
            <form action="{{ route('gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PUT')
                <div class="border-b pb-4 mb-4">
                    <h2 class="text-xl font-semibold text-gray-800">Detail Informasi</h2>
                    <p class="text-gray-500 text-sm">Isi semua kolom di bawah ini.</p>
                </div>
                
                <div class="w-full dropdown-modern">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        ID Gambar
                    </label>

                    <input type="hidden" name="tipe" value="{{ $gallery->tipe }}" class="dropdown-value">

                    <button type="button" class="dropdown-trigger">
                        <span class="dropdown-text text-gray-500">{{ $gallery->tipe }}</span>
                        <svg class="dropdown-arrow" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div class="dropdown-content">
                        <div class="dropdown-item" data-value="gambar_1">Gambar 1</div>
                        <div class="dropdown-item" data-value="gambar_2">Gambar 2</div>
                        <div class="dropdown-item" data-value="gambar_3">Gambar 3</div>
                    </div>
                </div>

                <div class="w-full dropdown-modern">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Status Gambar
                    </label>

                    <input type="hidden" name="status" value="{{ $gallery->status }}" class="dropdown-value">

                    <button type="button" class="dropdown-trigger">
                        <span class="dropdown-text text-gray-500">{{ $gallery->status }}</span>
                        <svg class="dropdown-arrow" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div class="dropdown-content">
                        <div class="dropdown-item" data-value="active">Active</div>
                        <div class="dropdown-item" data-value="nonactive">Non Active</div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Gambar </label>

                    <div 
                        class="border-2 border-dashed border-gray-300 rounded-xl p-6 bg-gray-50 flex flex-col items-center justify-center text-center cursor-pointer hover:border-blue-500 transition"
                        onclick="document.getElementById('gambar').click()"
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
                            class="mt-4 w-40 rounded-lg shadow-md {{ $gallery->gambar ? '' : 'hidden' }}"
                            src="{{ $gallery->gambar ? asset('storage/'.$gallery->gambar) : '' }}"
                        />
                    </div>

                    <input type="file" name="gambar" id="gambar" accept=".jpg,.jpeg,.png"
                        class="hidden"
                        onchange="previewSelectedImage(event)">
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t">
                    <a href="{{ route('gallery') }}"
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
document.querySelectorAll('.dropdown-modern').forEach(dropdown => {
    const trigger = dropdown.querySelector('.dropdown-trigger');
    const text = dropdown.querySelector('.dropdown-text');
    const valueInput = dropdown.querySelector('.dropdown-value');

    trigger.addEventListener('click', () => {
        document.querySelectorAll('.dropdown-modern').forEach(d => {
            if (d !== dropdown) d.classList.remove('open');
        });
        dropdown.classList.toggle('open');
    });

    dropdown.querySelectorAll('.dropdown-item').forEach(item => {
        item.addEventListener('click', () => {
            text.textContent = item.textContent;
            text.classList.remove('text-gray-500');
            text.classList.add('text-gray-800');
            valueInput.value = item.dataset.value;
            dropdown.classList.remove('open');
        });
    });
});
</script>
@endsection
