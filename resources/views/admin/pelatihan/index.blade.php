@extends('layouts.dash')
@section('content')
    <section id="pelatihan" class="mb-12">
        <div class="flex items-start md:items-center justify-between flex-col md:flex-row mb-6 space-y-4 md:space-y-0">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 tracking-tight">Pelatihan</h2>
                <p class="text-sm text-gray-500 mt-1">Kelola semua layanan pelatihan yang kamu tawarkan.</p>
            </div>

            <a href="{{ route('PelatihanAdd') }}"
                class="px-4 py-2 bg-indigo-600 text-white rounded-xl shadow-md hover:bg-indigo-700 transition text-sm font-medium flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Pelatihan
            </a>
        </div>
        <div class="space-y-6">
            @forelse($pelatihan as $pelatihans)
                    <div class="bg-white border data-item border-gray-200 rounded-2xl hover:-translate-y-1 hover:shadow-md transition duration-300 p-6" data-server="{{ $pelatihans->pelatihan }} {{ $pelatihans->deskripsi_pelatihan }}">

                    <!-- Header -->
                    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6">

                        <!-- Nama & Deskripsi -->
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-900 leading-tight break-words">
                                {{ $pelatihans->pelatihan }}
                            </h3>

                            <p class="text-sm text-gray-600 mt-2 leading-relaxed break-words">
                                {{ $pelatihans->deskripsi_pelatihan }}
                            </p>
                        </div>

                        <!-- Gambar -->
                        <div class="flex justify-center lg:justify-end">
                            <img src="{{ asset('storage/' . $pelatihans->image_pelatihan) }}"
                                class="h-32 w-full max-w-[180px] rounded-xl object-cover border shadow-sm" />
                        </div>
                    </div>

                    <hr class="my-5">

                    <!-- Fitur -->
                    <div>
                        <h4 class="text-sm font-semibold text-gray-700 mb-3">Fitur Pelatihan:</h4>

                        @php
                            $fiturList = is_string($pelatihans->fitur)
                                ? json_decode($pelatihans->fitur, true)
                                : $pelatihans->fitur;
                        @endphp

                        <ul class="space-y-2 text-gray-700">
                            @foreach($fiturList as $fitur)
                                <li class="flex items-start gap-2">
                                    <span class="text-green-600 text-lg">✔</span>
                                    <span class="break-words leading-relaxed">{{ $fitur }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <hr class="my-5">

                    <!-- Footer -->
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">

                        <!-- Harga -->
                        <div class="text-lg font-bold text-gray-900">
                            Rp 120.000
                        </div>

                        <!-- Aksi -->
                        <div class="flex items-center gap-2">
                            <!-- Edit -->
                            <a href="{{ route('PelatihanEdit', $pelatihans->id) }}"
                                class="group flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium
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

                            <!-- Delete -->
                            <form action="{{ route('Pelatihan.destroy', $pelatihans->id) }}"
                                method="POST" class="deleteForm">
                                @csrf
                                @method('DELETE')

                                <button type="button"
                                    class="deleteBtn group flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium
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
                    </div>
                </div>
            @empty
                <div class="text-center py-16 text-gray-500">
                    <img src="https://cdn.pixabay.com/animation/2024/03/24/04/03/04-03-17-298__340.png"
                        class="w-32 h-32 mx-auto opacity-80 mb-4">
                    <h3 class="text-lg font-semibold text-gray-700">Belum Ada Data Pelatihan</h3>
                    <p class="text-sm mt-1">Tambahkan pelatihan baru untuk mulai mengelola layananmu.</p>
                </div>
            @endforelse
        </div>
    </section>
    <script>
        document.getElementById("searchInput").addEventListener("input", function () {
            const keyword = this.value.toLowerCase();
            const items = document.querySelectorAll(".data-item");

            items.forEach(item => {
                let text = item.dataset.server.toLowerCase();

                if (text.includes(keyword)) {
                    item.style.display = "block"; // tampil
                } else {
                    item.style.display = "none"; // sembunyi
                }
            });
        });
    </script>
@endsection
