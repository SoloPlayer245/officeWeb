@extends('layouts.user')
@section('content')
    <!-- JASA -->
    <section id="jasa" class="w-full py-24 px-6 bg-gradient-to-b from-gray-50 to-white scroll-mt-20 mt-12">
        <div class="max-w-7xl mx-auto">

            <!-- Header -->
            <div class="text-center mb-16">
                <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 tracking-tight">
                    Layanan Jasa
                </h1>
                <p class="text-gray-600 max-w-xl mx-auto mt-4 text-base md:text-lg">
                    Solusi terbaik untuk kebutuhan website dan pengembangan digital Anda.
                </p>
            </div>

            <!-- Grid -->
            <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-3">

                @forelse($jasa as $J)
                    <div class="group bg-white rounded-2xl border border-gray-200 shadow-sm
                                hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden">

                        <!-- Image -->
                        <div class="relative h-60 overflow-hidden">
                            <img src="{{ asset('storage/' . $J->image_jasa) }}"
                                alt="{{ $J->nama_paket }}"
                                class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">

                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                        </div>

                        <!-- Content -->
                        <div class="p-6 flex flex-col flex-1">

                            <div class="mb-5">
                                <p class="text-sm font-semibold text-pink-600 uppercase tracking-wide">
                                    {{ $J->nama_paket }}
                                </p>

                                @if($J->harga_jasa != 0)
                                    <p class="text-3xl font-extrabold text-gray-900 mt-1">
                                        Rp {{ number_format($J->harga_jasa, 0, ',', '.') }}
                                    </p>
                                @else
                                    <p class="text-3xl font-extrabold text-gray-900 mt-1">
                                        Custom
                                    </p>
                                @endif
                            </div>

                            <!-- Fitur -->
                            <ul class="space-y-3 text-gray-700 text-sm flex-1">
                                @php
                                    $fiturList = is_string($J->fitur) ? json_decode($J->fitur, true) : $J->fitur;
                                @endphp

                                @foreach($fiturList as $fitur)
                                    <li class="flex gap-3 items-start">
                                        <span class="mt-0.5 flex-shrink-0 w-5 h-5 rounded-full bg-pink-100 text-pink-600
                                                    flex items-center justify-center text-xs font-bold">
                                            ✓
                                        </span>
                                        <span>{{ $fitur }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <!-- Button -->
                            <a href="{{ route('detailJasa', $J->id) }}"
                            data-button-key="Detail Jasa"
                            class="track-click mt-6 inline-flex items-center justify-center gap-2
                                    rounded-xl bg-gradient-to-r from-pink-500 to-pink-600
                                    text-white py-3 font-semibold text-sm
                                    hover:from-pink-600 hover:to-pink-700 transition">
                                Detail Jasa
                                <span class="text-lg">→</span>
                            </a>

                        </div>
                    </div>

                @empty
                    <div class="col-span-full py-24 bg-white border border-gray-200 rounded-2xl text-center">
                        <i class="fa-solid fa-box text-5xl text-gray-400 mb-6"></i>
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">
                            Belum Ada Jasa
                        </h3>
                        <p class="text-gray-600">
                            Silakan cek kembali nanti.
                        </p>
                    </div>
                @endforelse

            </div>
        </div>
    </section>
    
    <section id="pelatihan" class="w-full py-28 px-6 bg-white scroll-mt-20">
        <div class="max-w-7xl mx-auto">

            <!-- Header -->
            <div class="flex flex-col lg:flex-row items-start lg:items-end justify-between gap-10 mb-20">
                <div>
                    <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 tracking-tight">
                        Pelatihan Profesional
                    </h1>
                    <p class="text-gray-600 max-w-xl mt-4 text-base">
                        Program pelatihan intensif untuk meningkatkan skill digital Anda secara nyata.
                    </p>
                </div>
            </div>

            <!-- List -->
            <div class="space-y-10">

                @forelse($pelatihan as $P)
                    <div class="group relative rounded-3xl border border-gray-200 bg-white
                                shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden">

                        <div class="grid grid-cols-1 lg:grid-cols-5">

                            <!-- Image -->
                            <div class="relative h-64 lg:h-auto lg:col-span-2 bg-gray-100 overflow-hidden">
                                <img src="{{ asset('storage/' . $P->image_pelatihan) }}"
                                    alt="{{ $P->pelatihan }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                            </div>

                            <!-- Content -->
                            <div class="lg:col-span-3 p-8 flex flex-col">

                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                                    <p class="text-3xl font-extrabold text-gray-900">
                                        Rp {{ number_format($P->harga, 0, ',', '.') }}
                                    </p>

                                    <span class="text-xs uppercase tracking-widest text-gray-400">
                                        {{ $P->pelatihan }}
                                    </span>
                                </div>

                                <ul class="space-y-3 text-sm text-gray-700 flex-1">
                                    @php
                                        $fiturList = is_string($P->fitur) ? json_decode($P->fitur, true) : $P->fitur;
                                    @endphp

                                    @foreach($fiturList as $fitur)
                                        <li class="flex gap-3 items-start">
                                            <span class="mt-1 w-5 h-5 rounded-full bg-pink-100 text-pink-600
                                                        flex items-center justify-center text-xs font-bold">
                                                ✓
                                            </span>
                                            <span>{{ $fitur }}</span>
                                        </li>
                                    @endforeach
                                </ul>

                                <!-- CTA -->
                                <div class="mt-8 flex items-center gap-4">
                                    <a href="{{ route('details', $P->id) }}"
                                    data-button-key="Detail Pelatihan"
                                    class="track-click inline-flex items-center justify-center gap-2
                                            rounded-xl bg-gradient-to-r from-pink-500 to-pink-600
                                            text-white px-6 py-3 font-semibold text-sm
                                            hover:from-pink-600 hover:to-pink-700 transition">
                                        Lihat Detail
                                        <span>→</span>
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>

                @empty
                    <div class="py-24 border border-gray-200 rounded-3xl text-center">
                        <i class="fa-solid fa-box text-5xl text-gray-400 mb-6"></i>
                        <h3 class="text-2xl font-semibold text-gray-800 mb-2">
                            Belum Ada Pelatihan
                        </h3>
                        <p class="text-gray-600">
                            Silakan cek kembali nanti.
                        </p>
                    </div>
                @endforelse

            </div>
        </div>
    </section>

    <section id="contact" class="w-full bg-white pt-12 pb-8 px-6 scroll-mt-28">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col justify-center items-center gap-10">
                <h1 class="text-3xl font-extrabold leading-tight">Butuh Layanan?</h1>
                <div class="space-y-4 w-full max-w-2xl relative">
                    <div class="w-full ">
                        <input 
                            type="text" 
                            placeholder="Masukkan nama anda" id="nama"
                            class="w-full text-gray-500 border border-gray-300 rounded-lg px-4 py-3 outline-none focus:ring-2 placeholder:font-semibold placeholder:text-sm focus:ring-gray-400">
                    </div>
                    <div class="w-full mx-auto relative">
                        @php 
                        $selected = request('selected'); 
                        @endphp
                        <input 
                            type="text" name="jasa" value="{{ $selected }}" id="layanan"
                            placeholder="Silahkan masukkan jasa atau pelatihan yang dibutuhkan" 
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 text-gray-600 text-sm font-medium
                                placeholder:text-gray-400 focus:ring-2 focus:ring-gray-400 focus:outline-none"/>
                    </div>

                    
                    <textarea 
                        rows="5"
                        placeholder="Berikan deskripsi singkat..." id="deskripsi"
                        class="w-full border text-gray-500 border-gray-300 rounded-lg px-4 py-3 outline-none focus:ring-2 placeholder:font-semibold placeholder:text-sm focus:ring-gray-400"
                    ></textarea>
    
                    <div class="hidden md:block absolute w-[1px] h-[47px] bg-gray-300 left-1/2 bottom-5"></div>
    
                    <div class="hidden md:block absolute w-[170px] h-[2px] bg-gray-300 left-1/2 bottom-5 
                        after:content-['>'] after:absolute after:text-gray-300 after:-right-3
                        after:top-1/2 after:-translate-y-1/2">
                    </div>
    
                    <div class="text-center md:text-right">
                        <button data-button-key="Transaksi" type="submit" onclick="sendInquiry()" class="track-click px-12 py-3 shadow-md bg-gradient-to-b from-[#C3C3C3]/50 to-[#B1B1B1]/50 text-white font-bold text-sm rounded-lg hover:bg-gray-400 transition">
                            Kirim
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function sendInquiry(){
            let nama  = document.getElementById('nama').value;
            let layanan  = document.getElementById('layanan').value;
            let deskripsi = document.getElementById('deskripsi').value;

            fetch('/lead/store', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    nama: nama,
                    kategori: 'layanan',
                    deskripsi: `${deskripsi}`,
                    pesan: `${layanan}`
                })
            });

            let message = `✨ *Halo kak! Saya ingin menggunakan layanan digitalnya!*%0A%0A`;
            message += `• *Nama:* ${nama}%0A`;
            message += `• *Layanan yang Dibutuhkan:* ${layanan}%0A`;
            message += `• *Deskripsi:* ${deskripsi}%0A%0A`;
            
            message += `Boleh dibantu konfirmasi ketersediaan layanan digitalnya? Saya siap melanjutkan proses dan memberikan detail tambahan bila diperlukan. Terima kasih! 🙏`;

            const adminPhone = "6283848112466";
            const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
            const base = isMobile ? 'https://api.whatsapp.com/send' : 'https://web.whatsapp.com/send';

            const url = `${base}?phone=${encodeURIComponent(adminPhone)}&text=${encodeURIComponent(decodeURIComponent(message))}`;
            window.open(url, '_blank');
        }
    </script>
@endsection