@extends('layouts.user')
@section('content')
    <style>
        /* ===== Discord Input Style ===== */
        .discord-input {
            transition: 
                border-color .25s ease,
                box-shadow .25s ease,
                transform .15s ease;
        }

        .discord-input:focus {
            border-color: #5865F2;
            box-shadow: 0 0 0 3px rgba(88,101,242,.35);
        }

        /* Error state */
        .input-error {
            border-color: #ED4245 !important;
            box-shadow: 0 0 0 3px rgba(237,66,69,.35);
            animation: shake .3s ease;
        }

        /* Success state */
        .input-success {
            border-color: #57F287;
            box-shadow: 0 0 0 3px rgba(87,242,135,.35);
        }

        /* Shake animation */
        @keyframes shake {
            0%   { transform: translateX(0); }
            25%  { transform: translateX(-4px); }
            50%  { transform: translateX(4px); }
            75%  { transform: translateX(-4px); }
            100% { transform: translateX(0); }
        }
    </style>
    <header class="relative w-full bg-gradient-to-b from-white to-gray-50 mt-6 overflow-hidden">
        <!-- Background Accent -->
        <div class="absolute -top-24 -right-24 w-[420px] h-[420px] bg-pink-200/40 rounded-full blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-6 py-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

                <!-- TEXT -->
                <div class="text-center lg:text-left space-y-8 order-2 lg:order-1">
                    <span class="inline-block text-sm font-semibold text-pink-600 uppercase tracking-widest">
                        Evolution IT Jogja
                    </span>

                    <h1 class="text-4xl md:text-5xl xl:text-6xl font-extrabold text-gray-900 leading-tight">
                        Membangun Ekosistem Digital<br class="hidden sm:block">
                        Terdepan di Yogyakarta
                    </h1>

                    <p class="text-gray-600 text-base md:text-lg max-w-xl mx-auto lg:mx-0">
                        Memberdayakan UMKM untuk naik kelas dan mencetak generasi muda
                        yang mandiri secara finansial melalui keahlian digital.
                    </p>

                    <!-- CTA -->
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="/layanan#jasa"
                        class="inline-flex items-center justify-center gap-2 rounded-xl
                                bg-gradient-to-r from-pink-500 to-pink-600
                                text-white px-8 py-3 font-semibold
                                hover:pink--600 hover:pink-pink-700 transition">
                            Lihat Layanan
                            <span>→</span>
                        </a>

                        <a href="/layanan#pelatihan"
                        class="inline-flex items-center justify-center gap-2 rounded-xl
                                border border-gray-300 px-8 py-3 font-semibold text-gray-700
                                hover:bg-gray-100 transition">
                            Program Pelatihan
                        </a>
                    </div>
                </div>

                <!-- IMAGE -->
                <div class="relative flex justify-center lg:justify-end order-1 lg:order-2">
                    <div class="relative w-full max-w-lg">
                        <img
                            src="{{ asset('storage/'. $gallery1->gambar) }}"
                            alt="Evolution IT Jogja"
                            class="relative z-10 w-full rounded-3xl shadow-2xl object-cover
                                hover:scale-[1.02] transition duration-300"
                        />

                        <!-- Floating Card -->
                        <div class="absolute -bottom-6 -left-6 bg-white rounded-2xl shadow-lg px-6 py-4 z-40 hidden sm:block">
                            <p class="text-sm font-semibold text-gray-900">
                                Digital Agency & IT Training
                            </p>
                            <p class="text-xs text-gray-500">
                                Berbasis di Yogyakarta
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section id="siapa-kami" class="relative w-full py-24 px-6 bg-gradient-to-b from-gray-50 to-white">
        <div class="max-w-7xl mx-auto">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

                <!-- IMAGE SIDE -->
                <div class="relative flex justify-center lg:justify-start">
                    <div class="relative w-full max-w-lg">
                        <img
                            src="{{ asset('storage/'. $gallery2->gambar) }}"
                            alt="Evolution IT Jogja"
                            class="relative z-10 w-full h-auto rounded-3xl shadow-xl object-cover
                                hover:scale-[1.02] transition duration-300"
                        />
                        <!-- Floating Card -->
                        <div class="absolute -bottom-6 -left-6 bg-white rounded-2xl shadow-lg px-6 py-4 z-40 hidden sm:block">
                            <p class="text-sm font-semibold text-gray-900">
                                Tentang Kami
                            </p>
                            <p class="text-xs text-gray-500">
                                Berbasis di Yogyakarta
                            </p>
                        </div>
                    </div>
                </div>

                <!-- CONTENT CARD -->
                <div class="bg-white rounded-3xl shadow-lg p-8 md:p-10">

                    <span class="inline-block mb-4 text-sm font-semibold text-pink-600 uppercase tracking-wide">
                        Tentang Kami
                    </span>

                    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 leading-tight mb-6">
                        Mitra Transformasi Digital & Pengembangan Talenta
                    </h1>

                    <p class="text-gray-600 text-base md:text-lg leading-relaxed">
                        <strong class="text-gray-900">Evolution IT Jogja</strong> adalah perusahaan berbasis di Yogyakarta
                        yang bergerak di dua sektor strategis: <b>Digital Creative Agency</b> dan
                        <b>IT Training Center</b>.
                        <br><br>
                        Kami hadir sebagai jembatan antara kebutuhan industri akan pemasaran digital
                        yang efektif dan ketersediaan talenta muda yang kompeten.
                        <br><br>
                        Nama <b>“Evolution”</b> mencerminkan semangat kami untuk terus bertumbuh dan beradaptasi
                        dalam dunia digital yang bergerak cepat.
                    </p>

                </div>
            </div>
        </div>
    </section>
    
    <section class="relative w-full py-24 px-6 bg-gradient-to-b from-white to-gray-50">
        <div class="max-w-7xl mx-auto">

            <!-- Heading -->
            <div class="text-center mb-20">
                <span class="text-sm font-semibold text-pink-600 uppercase tracking-widest">
                    Program Magang
                </span>
                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-3">
                    Bidang Magang Kami
                </h1>
                <p class="text-gray-600 mt-4 max-w-2xl mx-auto">
                    Pilihan bidang magang yang dirancang untuk membentuk
                    skill profesional dan kesiapan kerja di dunia industri.
                </p>
            </div>

            <!-- Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

                <!-- Perhotelan -->
                <div class="group relative rounded-3xl border border-gray-200 bg-white p-10
                            shadow-sm hover:shadow-2xl transition-all duration-300">

                    <!-- Icon -->
                    <div class="w-16 h-16 rounded-2xl bg-pink-100 flex items-center justify-center mb-6
                                group-hover:bg-pink-200 transition">
                        <span class="text-3xl">🏨</span>
                    </div>

                    <h2 class="text-xl md:text-2xl font-bold mb-4 text-gray-900
                                group-hover:text-pink-600 transition">
                        Perhotelan
                    </h2>

                    <p class="text-gray-600 leading-relaxed">
                        Pelatihan dunia perhotelan mulai dari housekeeping, front office,
                        hingga service hospitality untuk membangun sikap profesional.
                    </p>
                </div>

                <!-- Tim Kreatif -->
                <div class="group relative rounded-3xl border border-gray-200 bg-white p-10
                            shadow-sm hover:shadow-2xl transition-all duration-300">

                    <div class="w-16 h-16 rounded-2xl bg-purple-100 flex items-center justify-center mb-6
                                group-hover:bg-purple-200 transition">
                        <span class="text-3xl">🎨</span>
                    </div>

                    <h2 class="text-xl md:text-2xl font-bold mb-4 text-gray-900
                                group-hover:text-purple-600 transition">
                        Tim Kreatif
                    </h2>

                    <p class="text-gray-600 leading-relaxed">
                        Mengembangkan skill desain grafis, fotografi, videografi,
                        dan produksi konten digital untuk kebutuhan branding modern.
                    </p>
                </div>

                <!-- Web Development -->
                <div class="group md:col-span-2 relative rounded-3xl border border-gray-200 bg-white p-12
                            shadow-sm hover:shadow-2xl transition-all duration-300">

                    <div class="w-16 h-16 rounded-2xl bg-emerald-100 flex items-center justify-center mb-6
                                group-hover:bg-emerald-200 transition">
                        <span class="text-3xl">💻</span>
                    </div>

                    <h2 class="text-xl md:text-2xl font-bold mb-4 text-gray-900
                                group-hover:text-emerald-600 transition">
                        Web Development
                    </h2>

                    <p class="text-gray-600 leading-relaxed max-w-3xl">
                        Pembelajaran pembuatan website modern dari dasar hingga lanjutan,
                        mencakup UI/UX, frontend & backend development,
                        serta pembangunan proyek profesional siap portofolio.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <section id="artikel" class="relative w-full py-24 px-6 bg-gradient-to-b from-gray-50 to-white">
        <div class="max-w-7xl mx-auto">

            <!-- Heading -->
            <div class="text-center mb-20">
                <span class="text-sm font-semibold text-pink-600 uppercase tracking-widest">
                    Artikel & Info Terbaru
                </span>
                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-3">
                    Update Terbaru Evolution IT
                </h1>
                <p class="text-gray-600 mt-4 max-w-2xl mx-auto">
                    Informasi terbaru seputar kegiatan, program magang, pelatihan,
                    dan dunia digital di Evolution IT Jogja.
                </p>
            </div>

            <!-- Artikel Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @forelse($article as $news)
                    <div class="group bg-white rounded-3xl border border-gray-200
                                shadow-sm hover:shadow-2xl transition-all duration-300 overflow-hidden">

                        <div class="h-52 overflow-hidden relative">
                            <img
                                src="{{ asset('storage/'. $news->image) }}"
                                alt="{{ $news->judul }}"
                                class="w-full h-full object-cover
                                    group-hover:scale-105 transition duration-300"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/10 to-transparent"></div>
                            <span class="text-xs absolute bottom-2 left-2 bg-white/80 rounded-md px-3 py-1 text-pink-600/80 font-semibold uppercase">
                                {{ $news->tipe_artikel }}
                            </span>
                        </div>

                        <div class="p-6 space-y-4">
                            <h2 class="text-lg font-bold text-gray-900 leading-snug
                                    group-hover:text-pink-600 transition">
                                {{ $news->judul }}
                            </h2>

                            <p class="text-gray-600 text-sm leading-relaxed line-clamp-3">
                                {{ $news->konten }}
                            </p>

                            <div class="flex items-center justify-between pt-4">
                                <span class="text-xs text-gray-500">
                                    {{ $news->created_at->format('d M Y') }}
                                </span>

                                <a href="{{ route('baca', $news->id) }}"
                                class="text-sm font-semibold text-pink-600 hover:underline">
                                    Baca →
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="relative overflow-hidden rounded-3xl border border-dashed border-pink-300
                                    bg-gradient-to-br from-pink-50 to-white p-10
                                    text-center transition">

                            <!-- Icon -->
                            <div class="mx-auto mb-6 w-20 h-20 rounded-full
                                        bg-pink-100 text-gray-900
                                        flex items-center justify-center text-4xl">
                                <i class="fa-regular fa-newspaper"></i>
                            </div>

                            <!-- Content -->
                            <h2 class="text-2xl font-extrabold text-gray-900 mb-3">
                                Belum Ada Artikel Terbaru
                            </h2>

                            <p class="text-gray-600 max-w-md mx-auto mb-8">
                                Kami sedang menyiapkan konten terbaru seputar kegiatan,
                                program magang, dan dunia digital di Evolution IT Jogja.
                                Stay tuned ya <i class="fa-solid fa-rocket"></i>
                            </p>

                            <!-- CTA -->
                            <div class="text-center mt-8">
                                <a href="#contact"
                                class="group relative inline-flex items-center justify-center gap-2
                                        rounded-xl px-8 py-3
                                        font-semibold text-gray-700
                                        bg-white border border-gray-300
                                        transition-all duration-300 ease-out
                                        hover:-translate-y-1
                                        hover:bg-gray-100
                                        hover:shadow-lg hover:shadow-gray-300/40">

                                    <!-- Text -->
                                    <span class="relative z-10">
                                        Daftar Magang Sekarang
                                    </span>

                                    <!-- Arrow anim -->
                                    <span class="relative z-10 transition-transform duration-300 group-hover:translate-x-1">
                                        →
                                    </span>

                                    <!-- Glow effect -->
                                    <span class="absolute inset-0 rounded-xl opacity-0
                                                group-hover:opacity-100
                                                transition duration-300
                                                bg-gradient-to-r from-transparent via-gray-200/40 to-transparent">
                                    </span>
                                </a>
                            </div>

                            <!-- Decorative Blobs -->
                            <div class="absolute -top-16 -left-16 w-40 h-40 bg-pink-200/40 rounded-full blur-3xl"></div>
                            <div class="absolute -bottom-16 -right-16 w-40 h-40 bg-pink-200/40 rounded-full blur-3xl"></div>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Button -->
            @if($article->count())
                <div class="text-center mt-16">
                    <a href="{{ route('artikel') }}"
                    class="group relative inline-flex items-center justify-center gap-2
                            rounded-xl px-8 py-3
                            font-semibold text-gray-700
                            bg-white border border-gray-300
                            transition-all duration-300 ease-out
                            hover:-translate-y-1
                            hover:bg-gray-100
                            hover:shadow-lg hover:shadow-gray-300/40">

                        <!-- Text -->
                        <span class="relative z-10">
                            Lihat Semua Artikel
                        </span>

                        <!-- Arrow anim -->
                        <span class="relative z-10 transition-transform duration-300 group-hover:translate-x-1">
                            →
                        </span>

                        <!-- Glow effect -->
                        <span class="absolute inset-0 rounded-xl opacity-0
                                    group-hover:opacity-100
                                    transition duration-300
                                    bg-gradient-to-r from-transparent via-gray-200/40 to-transparent">
                        </span>
                    </a>
                </div>
            @endif
        </div>
    </section>

    <section id="contact" class="w-full bg-gradient-to-b from-white to-gray-50 py-20 px-6 scroll-mt-28">
        <div class="max-w-7xl mx-auto">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 items-start">

                <!-- INFO SIDE -->
                <div class="space-y-6">
                    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900">
                        Daftar Magang
                    </h1>

                    <p class="text-gray-600 max-w-md">
                        Proses singkat dan cepat. Isi formulir di samping dan kami akan
                        menghubungi kamu melalui WhatsApp.
                    </p>

                    <!-- Steps -->
                    <div class="space-y-4 pt-4">
                        <div class="flex gap-4 items-start">
                            <span class="w-8 h-8 rounded-full bg-pink-500 text-white
                                        flex items-center justify-center font-bold text-sm">
                                1
                            </span>
                            <p class="text-gray-700">
                                Isi data diri dan asal sekolah / kampus
                            </p>
                        </div>

                        <div class="flex gap-4 items-start">
                            <span class="w-8 h-8 rounded-full bg-pink-500 text-white
                                        flex items-center justify-center font-bold text-sm">
                                2
                            </span>
                            <p class="text-gray-700">
                                Tuliskan minat dan bidang magang
                            </p>
                        </div>

                        <div class="flex gap-4 items-start">
                            <span class="w-8 h-8 rounded-full bg-pink-500 text-white
                                        flex items-center justify-center font-bold text-sm">
                                3
                            </span>
                            <p class="text-gray-700">
                                Tim kami akan menghubungi kamu
                            </p>
                        </div>
                    </div>

                    <!-- Contact -->
                    <div class="pt-6 text-sm text-gray-500">
                        📧 evolutionitdigital@gmail.com<br>
                        📞 +62 813-2134-9398
                    </div>
                </div>

                <!-- FORM SIDE -->
                <div class="bg-gray-50 rounded-3xl p-6 md:p-8 border border-gray-200">

                    <h3 class="text-xl font-bold text-gray-900 mb-6 text-center">
                        Form Pendaftaran
                    </h3>

                    <form id="WaForm" class="space-y-6">

                        <!-- Nama -->
                        <div class="relative">
                            <input
                                type="text"
                                id="nama"
                                placeholder=" "
                                class="peer discord-input w-full rounded-xl border border-gray-300 px-4 pt-6 pb-2
                                    focus:ring-2 focus:ring-pink-500 outline-none"
                            >
                            <label
                                for="nama"
                                class="absolute left-4 top-4 text-gray-500 text-sm
                                    peer-placeholder-shown:top-4
                                    peer-placeholder-shown:text-base
                                    peer-placeholder-shown:text-gray-400

                                    peer-focus:top-2
                                    peer-focus:text-xs
                                    peer-focus:text-pink-500

                                    peer-[&:not(:placeholder-shown)]:top-2
                                    peer-[&:not(:placeholder-shown)]:text-xs
                                    peer-[&:not(:placeholder-shown)]:text-gray-600

                                    transition-all duration-200 pointer-events-none">
                                Nama Lengkap
                            </label>

                        </div>

                        <!-- Asal -->
                        <div class="relative">
                            <input
                                type="text"
                                id="asal"
                                placeholder=" "
                                class="peer discord-input w-full rounded-xl border border-gray-300 px-4 pt-6 pb-2
                                    focus:ring-2 focus:ring-pink-500 outline-none"
                            >
                            <label
                                for="asal"
                                class="absolute left-4 top-4 text-gray-500 text-sm
                                    peer-placeholder-shown:top-4
                                    peer-placeholder-shown:text-base
                                    peer-placeholder-shown:text-gray-400

                                    peer-focus:top-2
                                    peer-focus:text-xs
                                    peer-focus:text-pink-500

                                    peer-[&:not(:placeholder-shown)]:top-2
                                    peer-[&:not(:placeholder-shown)]:text-xs
                                    peer-[&:not(:placeholder-shown)]:text-gray-600

                                    transition-all duration-200 pointer-events-none">
                                Asal Sekolah / Kampus
                            </label>
                        </div>

                        <!-- Pesan -->
                        <div class="relative">
                            <textarea
                                id="pesan"
                                rows="4"
                                placeholder=" "
                                class="peer discord-input w-full rounded-xl border border-gray-300 px-4 pt-6 pb-2
                                    focus:ring-2 focus:ring-pink-500 outline-none"
                            ></textarea>
                            <label
                                for="pesan"
                                class="absolute left-4 top-4 text-gray-500 text-sm
                                    peer-placeholder-shown:top-4
                                    peer-placeholder-shown:text-base
                                    peer-placeholder-shown:text-gray-400

                                    peer-focus:top-2
                                    peer-focus:text-xs
                                    peer-focus:text-pink-500

                                    peer-[&:not(:placeholder-shown)]:top-2
                                    peer-[&:not(:placeholder-shown)]:text-xs
                                    peer-[&:not(:placeholder-shown)]:text-gray-600

                                    transition-all duration-200 pointer-events-none">
                                Minat / Bidang Magang
                            </label>
                        </div>

                        <!-- Button -->
                        <button
                            data-button-key="Lamaran"
                            onclick="sendInquiry()"
                            type="button"
                            class="w-full rounded-xl bg-gradient-to-r from-pink-500 to-pink-600
                                py-3 text-white font-semibold
                                hover:from-pink-600 hover:to-pink-700 transition">
                            Kirim Pendaftaran
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
    
    <section id="maps" class="w-full bg-gradient-to-b from-gray-50 to-white py-20 px-6">
        <div class="max-w-7xl mx-auto">

            <!-- Header -->
            <div class="text-center mb-12">
                <span class="inline-block text-sm font-semibold text-pink-600 uppercase tracking-widest mb-2">
                    Lokasi
                </span>
                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900">
                    Kunjungi Kantor Kami
                </h1>
                <p class="text-gray-600 max-w-xl mx-auto mt-3">
                    Datang langsung ke kantor Evolution IT Jogja atau temukan kami melalui Google Maps.
                </p>
            </div>

            <!-- Card -->
            <div class="bg-white rounded-3xl shadow-lg overflow-hidden grid grid-cols-1 lg:grid-cols-5">

                <!-- MAP -->
                <div class="lg:col-span-3 h-[300px] sm:h-[360px] lg:h-[420px]">
                    <iframe
                        class="w-full h-full"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d247.04839946573537!2d110.36792039767244!3d-7.813690160326007!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a570042192845%3A0x1f9ba63dab38bebe!2sEvolutionIT!5e0!3m2!1sid!2sid!4v1764831583723!5m2!1sid!2sid"
                        style="border:0;"
                        allowfullscreen
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

                <!-- INFO -->
                <div class="lg:col-span-2 p-8 flex flex-col justify-center gap-6">

                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">
                            Evolution IT Jogja
                        </h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Jl. Kesatriyan No.13, RT.40/RW.11, Panembahan,
                            Kecamatan Kraton, Kota Yogyakarta,
                            Daerah Istimewa Yogyakarta 55131
                        </p>
                    </div>

                    <div class="space-y-3 text-sm text-gray-700">
                        <p class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center">
                                📍
                            </span>
                            Yogyakarta
                        </p>
                        <p class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center">
                                🕘
                            </span>
                            Setiap Hari, 07.30 – 20.00
                        </p>
                    </div>

                    <a
                        href="https://maps.google.com/?q=EvolutionIT Jogja"
                        target="_blank"
                        class="inline-flex items-center justify-center gap-2
                            rounded-xl bg-gradient-to-r from-pink-500 to-pink-600
                            text-white py-3 font-semibold
                            hover:from-pink-600 hover:to-pink-700 transition">
                        Buka di Google Maps
                        <span>↗</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <script>
        function sendInquiry() {
            const inputs = [
                document.getElementById('nama'),
                document.getElementById('asal'),
                document.getElementById('pesan')
            ];

            let valid = true;

            inputs.forEach(input => {
                input.classList.remove('input-error', 'input-success');
            });

            inputs.forEach(input => {
                if (!input.value.trim()) {
                    input.classList.add('input-error');
                    valid = false;
                } else {
                    input.classList.add('input-success');
                }
            });

            if (!valid) return;

            // === FETCH & WHATSAPP (AMAN)
            fetch('/lead/store', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    nama: inputs[0].value,
                    kategori: 'magang',
                    deskripsi: inputs[2].value,
                    pesan: inputs[1].value
                })
            });

            let message = `Halo kak, saya mau daftar magang!\n\n`;
            message += `Nama: ${inputs[0].value}\n`;
            message += `Asal: ${inputs[1].value}\n`;
            message += `Deskripsi: ${inputs[2].value}`;

            const adminPhone = "+6283848112466";
            const isMobile = /Android|iPhone/i.test(navigator.userAgent);
            const base = isMobile ? 'https://api.whatsapp.com/send' : 'https://web.whatsapp.com/send';

            window.open(`${base}?phone=${adminPhone}&text=${encodeURIComponent(message)}`, '_blank');
        }
    </script>
@endsection