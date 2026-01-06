@extends('layouts.user')
@section('content')
    <style>
        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(24px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease forwards;
        }
        .active {
            background-color: #ec4899; /* pink-500 */
            color: white;
            border-color: transparent;
        }
        @keyframes bounceSlow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        .animate-bounce-slow {
            animation: bounceSlow 2s infinite;
        }
        @keyframes fadeSlideUp {
            0% {
                opacity: 0;
                transform: translateY(30px) scale(.95);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        .swiper-slide {
            animation: fadeSlideUp .6s ease-in-out forwards;
            opacity: 0;
        }
    </style>

    <section class="w-full pt-12 pb-10 px-6">
        <div class="max-w-4xl mx-auto">
            <div class="mb-10">
                <h2 class="text-2xl font-semibold text-gray-900">Data Diri</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Isi data berikut untuk melanjutkan proses pemesanan.
                </p>
            </div>
            <div class="space-y-8">
                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700">Nama Lengkap*</label>
                    <input
                        type="text"
                        placeholder="Masukkan nama lengkap"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-transparent
                            focus:border-pink-500 focus:ring-2 focus:ring-pink-200 transition outline-none"
                    >
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-700">Nomor Handphone*</label>
                        <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden
                                    focus-within:border-pink-500 focus-within:ring-2 focus-within:ring-pink-200 transition">
                            <span class="px-4 py-3 text-gray-700 text-sm border-r border-gray-300 bg-gray-50">
                                +62
                            </span>
                            <input
                                type="tel"
                                placeholder="812 3456 7890"
                                class="flex-1 px-3 py-3 bg-transparent focus:ring-0 border-none outline-none"
                            >
                        </div>
                        <p class="text-xs text-gray-500">Pastikan nomor yang dimasukkan aktif Whatsapp</p>
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-700">Email*</label>
                        <input
                            type="email"
                            placeholder="emailkamu@domain.com"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-transparent
                                focus:border-pink-500 focus:ring-2 focus:ring-pink-200 transition outline-none"
                        >
                        <p class="text-xs text-gray-500">Pastikan email kamu aktif untuk cek pesanan</p>
                    </div>
                </div>
            </div>
            <div class="space-y-6 mt-6">
                <label class="text-sm font-medium text-gray-700">Pilih Kebutuhan Kamu*</label>
                <div class="flex justify-start items-center flex-wrap gap-4">
                    <button id="btnJasa" class="filter-btn px-7 py-3 rounded-xl bg-white/70 backdrop-blur border border-gray-200 text-gray-800 font-semibold shadow-md transition active">
                        Jasa
                    </button>
                    <button id="btnPelatihan" class="filter-btn px-7 py-3 rounded-xl bg-white/70 backdrop-blur border border-gray-200 text-gray-800 font-semibold shadow-md transition">
                        Pelatihan
                    </button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @foreach ($jasa as $item)
                        <div data-category="jasa" class="package-card rounded-2xl border border-gray-200 bg-white shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 overflow-hidden w-full">
                                <div class="aspect-video w-full overflow-hidden">
                                    <img 
                                        src="{{ asset('storage/'.$item->image_jasa) }}"
                                        class="w-full h-full object-cover"
                                    >
                                </div>
                                <div class="p-5 md:p-6">
                                    <h3 class="text-lg md:text-xl font-semibold text-gray-900 text-center">
                                        {{$item->nama_jasa}}
                                    </h3>
                                    <div class="mt-4 text-center">
                                        <p class="text-xl md:text-2xl font-bold text-gray-900">RP {{ number_format($item->harga_jasa, 0, ',', '.') }}</p>
                                        <p class="text-xs text-gray-500 mt-1">belum termasuk PPN</p>
                                    </div>
                                    <div class="mt-6">
                                        <button class="select-btn w-full py-3 rounded-xl border border-pink-600 text-pink-600 font-semibold hover:bg-pink-700 hover:text-white transition">Select</button>
                                    </div>
                                </div>
                                <div class="border-t bg-gray-50 px-5 md:px-6 py-4">
                                    <div class="group">
                                        <div class="flex items-center justify-between cursor-pointer text-sm font-semibold text-pink-600">
                                            Fitur & Benefit
                                            <svg class="w-5 h-5 transition-transform group-open:rotate-180" fill="none" stroke="currentColor">
                                                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                                            </svg>
                                        </div>

                                        <p class="mt-3 select-none space-y-2 text-sm md:text-base text-gray-700 line-clamp-2">
                                            {{ $item->deskripsi_jasa }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                     
                    @foreach ($pelatihan as $item)
                        <div data-category="pelatihan" class="package-card hidden rounded-2xl border border-gray-200 bg-white shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 overflow-hidden w-full">
                            <div class="aspect-video w-full overflow-hidden">
                                <img 
                                    src="{{ asset('storage/'.$item->image_pelatihan) }}"
                                    class="w-full h-full object-cover"
                                >
                            </div>
                            <div class="p-5 md:p-6">
                                <h3 class="text-lg md:text-xl font-semibold text-gray-900 text-center">
                                    {{$item->pelatihan}}
                                </h3>
                                <div class="mt-4 text-center">
                                    <p class="text-xl md:text-2xl font-bold text-gray-900">RP {{ number_format($item->harga, 0, ',', '.') }} </p>
                                    <p class="text-xs text-gray-500 mt-1">/ bulan • belum termasuk PPN</p>
                                </div>
                                <div class="mt-6">
                                    <button class="select-btn w-full py-3 rounded-xl border border-pink-600 text-pink-600 font-semibold hover:bg-pink-700 hover:text-white transition">Select</button>
                                </div>
                            </div>
                            <div class="border-t bg-gray-50 px-5 md:px-6 py-4">
                                <div class="group">
                                    <div class="flex items-center justify-between cursor-pointer text-sm font-semibold text-pink-600">
                                        Fitur & Benefit
                                        <svg class="w-5 h-5 transition-transform group-open:rotate-180" fill="none" stroke="currentColor">
                                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                                        </svg>
                                    </div>

                                    <ul class="mt-3 select-none space-y-2 text-sm md:text-base text-gray-700">
                                        @php
                                            $fiturList = is_string($item->fitur) ? json_decode($item->fitur, true) : $P->fitur;
                                        @endphp
                                        @foreach($fiturList as $fitur)
                                            <li>✔ {{ $fitur }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <div class="w-full p-6 max-md:relative max-md:border-none max-md:mt-6">
        <div class="max-w-5xl mx-auto flex flex-col items-center text-center gap-5">
            <div class="space-y-2">
                <p class="text-sm text-gray-600">
                    Pastikan semua data sudah terisi sebelum mengirim.
                </p>
                <p class="text-sm text-gray-600">
                    Dengan menekan tombol 
                    <span class="font-semibold text-pink-600">Kirim</span>, kamu menyetujui 
                    <a href="/terms-and-conditions-subscription" target="_blank"
                        class="text-pink-600 font-semibold underline hover:text-pink-700">
                        syarat dan ketentuan
                    </a>.
                </p>
            </div>
            <button
                class="w-full max-w-md flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl
                    bg-gradient-to-r from-pink-500 to-pink-600 text-white font-semibold shadow-md
                    hover:from-pink-600 hover:to-pink-700 active:scale-[0.97] transition-all">

                <span>Kirim Data</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                    viewBox="0 0 24 24" fill="none" class="fill-white">
                    <path d="M22.126 12.665a1.5 1.5 0 0 0 0-1.33c-.182-.369-.503-.562-.668-.655a9 9 0 0 0-.636-.306L4.038 2.82a9 9 0 0 0-.662-.278c-.18-.062-.543-.177-.945-.065a1.5 1.5 0 0 0-.994.898c-.153.388-.076.76-.033.946.048.202.129.445.21.688l1.624 4.894c.13.394.196.591.317.737a1 1 0 0 0 .402.29c.176.069.384.069.8.069H12a1 1 0 1 1 0 2H4.775c-.414 0-.621 0-.797.07a1 1 0 0 0-.401.288c-.122.145-.188.341-.32.734L1.62 18.984c-.081.243-.162.486-.21.688-.045.186-.123.56.03.948.17.44.54.773.994.9.402.112.766-.002.946-.065.197-.068.430-.173.664-.278l16.778-7.55c.228-.103.457-.206.636-.306.166-.094.486-.287.668-.656"></path>
                </svg>
            </button>
        </div>
    </div>

    <script>
        document.querySelectorAll(".select-btn").forEach(button => {
            button.addEventListener("click", () => {

                // Reset semua card
                document.querySelectorAll(".select-btn").forEach(btn => {
                    btn.classList.remove("bg-pink-600", "text-white");
                    btn.classList.add("border-pink-600", "text-pink-600");
                    btn.textContent = "Select";
                });

                // Set active card
                button.classList.add("bg-pink-600", "text-white");
                button.classList.remove("text-pink-600");
                button.textContent = "Selected";
            });
        });
    </script>
    <script>
        const btnJasa = document.getElementById('btnJasa');
        const btnPel = document.getElementById('btnPelatihan');
        const buttons = document.querySelectorAll('.filter-btn');
        const cards = document.querySelectorAll('.package-card');

        function filterCard(category, activeButton) {
            // Filter Card
            cards.forEach(card => {
                card.classList.toggle('hidden', card.dataset.category !== category);
            });

            // Ganti Active Button
            buttons.forEach(btn => btn.classList.remove('active'));
            activeButton.classList.add('active');
        }

        btnJasa.addEventListener('click', () => filterCard('jasa', btnJasa));
        btnPel.addEventListener('click', () => filterCard('pelatihan', btnPel));
    </script>
@endsection