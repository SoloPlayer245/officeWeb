@extends('layouts.dash')

@section('content')

<style>
/* ===== TOGGLE STATUS ===== */
.toggle {
    width: 46px;
    height: 24px;
    border-radius: 999px;
    background-color: #e5e7eb;
    position: relative;
    cursor: pointer;
    transition: background 0.3s ease;
}

.toggle::after {
    content: "";
    width: 20px;
    height: 20px;
    background: #ffffff;
    border-radius: 50%;
    position: absolute;
    top: 2px;
    left: 2px;
    transition: transform 0.3s ease;
    box-shadow: 0 2px 6px rgba(0,0,0,.25);
}

.toggle.active {
    background: linear-gradient(135deg, #10b981, #059669);
}

.toggle.active::after {
    transform: translateX(22px);
}
</style>

<section class="mb-12">
    <!-- HEADER -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-3xl font-bold text-gray-800">Gallery</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola gallery yang akan ditampilkan</p>
        </div>

        <a href="{{ route('galleryAdd') }}"
           class="px-4 py-2 bg-indigo-600 text-white rounded-xl shadow hover:bg-indigo-700 transition text-sm font-medium flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Gambar
        </a>
    </div>

    <!-- TABLE -->
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="py-3 px-6">Status</th>
                        <th class="py-3 px-6">Gambar</th>
                        <th class="py-3 px-6">Tipe</th>
                        <th class="py-3 px-6 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                @forelse ($gallery as $gallerys)
                    <tr class="hover:bg-gray-50 transition">
                        <!-- STATUS -->
                        <td class="py-4 px-6 text-center">
                            <button
                                class="btnPublish toggle {{ $gallerys->status === 'active' ? 'active' : '' }}"
                                data-action="{{ route('galleryActive', $gallerys->id) }}">
                            </button>
                        </td>

                        <!-- GAMBAR -->
                        <td class="py-4 px-6 flex justify-center items-center">
                            <img src="{{ asset('storage/'.$gallerys->gambar) }}"
                                 class="h-14 w-24 rounded-xl object-cover border shadow-sm">
                        </td>

                        <!-- TIPE -->
                        <td class="py-4 px-6 text-gray-600 text-center font-medium capitalize">
                            {{ $gallerys->tipe }}
                        </td>

                        <td class="py-4 px-6">
                            <div class="flex justify-center gap-3">
                                <a href="{{ route('galleryEdit', $gallerys->id) }}"
                                    class="group flex items-center gap-2 px-3 py-1.5 rounded-xl text-xs font-medium
                                        bg-indigo-50 text-indigo-600
                                        hover:bg-indigo-600 hover:text-white
                                        transition-all duration-300">
                                    <svg class="w-4 h-4 group-hover:scale-110 transition" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.232 5.232l3.536 3.536M9 11l6.232-6.232a2.5 2.5 0 013.536 3.536L12.536 14.536A2.5 2.5 0 0110.768 15H9v-1.768A2.5 2.5 0 019.768 11z"/>
                                    </svg>
                                    Edit
                                </a>
                                <form action="{{ route('gallery.destroy', $gallerys->id) }}"
                                    method="POST" class="deleteForm">
                                    @csrf
                                    @method('DELETE')

                                    <button type="button"
                                        class="deleteBtn group flex items-center gap-2 px-3 py-1.5 rounded-xl text-xs font-medium
                                            bg-red-50 text-red-600
                                            hover:bg-red-600 hover:text-white
                                            transition-all duration-300">
                                        <svg class="w-4 h-4 group-hover:rotate-12 transition" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0H7m3-3h4a1 1 0 011 1v1H9V5a1 1 0 011-1z"/>
                                        </svg>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-16 text-center text-gray-500">
                            <div class="flex flex-col items-center gap-3">
                                <img src="https://cdn.pixabay.com/animation/2024/03/24/04/03/04-03-17-298__340.png"
                                     class="w-28 opacity-80">
                                <h3 class="text-lg font-semibold text-gray-700">Belum ada gambar</h3>
                                <p class="text-sm">Silakan tambahkan gambar baru</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- JS -->
<script>
document.querySelectorAll('.btnPublish').forEach(button => {
    button.addEventListener('click', async (e) => {
        e.preventDefault();
        const url = button.dataset.action;

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (!response.ok) {
                showToast(result.message, 'error');
                return;
            }

            button.classList.toggle('active', result.status === 'active');
            showToast(result.message, 'success');

        } catch (error) {
            console.error(error);
            showToast('Terjadi kesalahan sistem', 'error');
        }
    });
});
</script>

@endsection
