<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="EvolutionIT adalah perusahaan yang menyediakan layanan IT terbaik untuk kebutuhan bisnis Anda.">

    <title>| Evolution</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
      <script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXX"></script>

        <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-XXXXXXX');
        </script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { poppins: ['Poppins', 'sans-serif'] }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous"/>
    <link rel="icon" type="image/png" href="{{ asset('user/logo.png') }}">

    <style>
        html{
            scroll-behavior: smooth;
        }
        .nav-hide {
            transform: translateY(-100%);
            opacity: 0;
        }
        .nav-show {
            transform: translateY(0);
            opacity: 1;
        }
        @keyframes slideDown {
            0% { opacity: 0; transform: translateY(-10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-slideDown {
            animation: slideDown .25s ease-out;
        }
    </style>
</head>

<body class="bg-[#D9D9D9] bg-opacity-10 font-poppins">
    <nav class="fixed top-4 inset-x-0 z-50 px-4">
        <div class="max-w-7xl mx-auto">

            <div class="bg-white/90 backdrop-blur-xl rounded-2xl shadow-lg border border-gray-200">
                <div class="flex items-center justify-between px-6 py-4">

                    <!-- LOGO -->
                    <a href="{{ route('index') }}"
                    class="flex items-center gap-3 font-extrabold text-gray-900">
                        <img src="{{ asset('user/logo.png') }}"
                            class="w-10 h-10 rounded-xl"
                            alt="EvolutionIT">
                        <span class="text-lg">EvolutionIT</span>
                    </a>

                    <!-- DESKTOP MENU -->
                    <div class="hidden md:flex items-center gap-8 text-sm font-semibold">

                        <a href="{{ route('index') }}"
                        class="{{ Request::is('/') ? 'text-pink-600' : 'text-gray-700 hover:text-pink-600' }}">
                            Magang
                        </a>

                        <!-- DROPDOWN -->
                        <div class="relative group">
                            <button
                                class="flex items-center gap-1
                                {{ Request::is('layanan*') ? 'text-pink-600' : 'text-gray-700 hover:text-pink-600' }}">
                                Layanan
                                <svg class="w-4 h-4 transition-transform group-hover:rotate-180"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <!-- DROPDOWN PANEL -->
                            <div class="absolute top-full left-0 mt-3 w-48
                                        bg-white rounded-xl shadow-xl border border-gray-100
                                        opacity-0 invisible group-hover:opacity-100 group-hover:visible
                                        group-focus-within:opacity-100 group-focus-within:visible
                                        transition-all duration-200">

                                <a href="/layanan#jasa"
                                class="block px-4 py-3 text-sm text-gray-700
                                        hover:bg-pink-50 hover:text-pink-600 rounded-t-xl">
                                    Jasa
                                </a>

                                <a href="/layanan#pelatihan"
                                class="block px-4 py-3 text-sm text-gray-700
                                        hover:bg-pink-50 hover:text-pink-600 rounded-b-xl">
                                    Pelatihan
                                </a>
                            </div>
                        </div>

                        <a href="{{ route('projects') }}"
                        class="{{ Request::is('projects*') ? 'text-pink-600' : 'text-gray-700 hover:text-pink-600' }}">
                            Project
                        </a>

                        <!-- CTA -->
                        <a href="/#contact"
                        class="ml-2 px-5 py-2.5 rounded-xl
                                bg-gradient-to-r from-pink-500 to-pink-600
                                text-white font-semibold
                                hover:from-pink-600 hover:to-pink-700 transition">
                            Daftar
                        </a>
                    </div>

                    <!-- MOBILE BUTTON -->
                    <button id="menuBtn"
                            class="md:hidden p-2 rounded-xl hover:bg-gray-100 transition">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>

                <!-- MOBILE MENU -->
                <div id="mobileMenu" class="hidden md:hidden px-6 pb-6 space-y-4">

                    <a href="{{ route('index') }}"
                    class="block py-2 font-medium text-gray-700 hover:text-pink-600">
                        Magang
                    </a>
                    
                    <!-- MOBILE DROPDOWN - CARD STYLE -->
                    <div class="space-y-2">
                        <button id="mobileDropdownBtn"
                            class="flex w-full items-center justify-between rounded-xl font-semibold text-gray-700 transition">
                            <span>Layanan</span>

                            <svg id="mobileDropdownIcon"
                                class="w-4 h-4 transition-transform duration-300"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div id="mobileDropdownMenu"
                            class="max-h-0 opacity-0 overflow-hidden transition-all duration-300
                                bg-white border border-gray-200 rounded-xl shadow-sm">

                            <a href="/layanan#jasa"
                                class="flex items-center gap-3 px-4 py-3 text-sm font-medium
                                    text-gray-700 hover:bg-pink-50 hover:text-pink-600 transition">
                                <i class="fa-solid fa-briefcase"></i>
                                <span>Jasa</span>
                            </a>

                            <a href="/layanan#pelatihan"
                                class="flex items-center gap-3 px-4 py-3 text-sm font-medium
                                    text-gray-700 hover:bg-pink-50 hover:text-pink-600 transition">
                                <i class="fa-solid fa-chalkboard-user"></i>
                                <span>Pelatihan</span>
                            </a>
                        </div>
                    </div>

                    <a href="{{ route('projects') }}"
                    class="block py-2 font-medium text-gray-700 hover:text-pink-600">
                        Project
                    </a>

                    <a href="#contact"
                    class="block text-center rounded-xl bg-pink-500 py-3 font-semibold text-white">
                        🚀 Daftar Sekarang
                    </a>

                    <!-- SOCIAL -->
                    <div class="flex gap-5 pt-4 text-xl text-gray-500">
                        <a target="_blank" href="https://www.instagram.com/evolutionitofficial/" class="hover:text-pink-500"><i class="fa-brands fa-instagram"></i></a>
                        <a target="_blank" href="https://www.tiktok.com/@evolutionitofficial" class="hover:text-cyan-400"><i class="fa-brands fa-tiktok"></i></a>
                        <a target="_blank" href="https://web.facebook.com/people/Evolution-I-T/" class="hover:text-blue-600"><i class="fa-brands fa-facebook"></i></a>
                        <a target="_blank" href="https://www.youtube.com/@Evolution_IT_Yogyakarta" class="hover:text-red-500"><i class="fa-brands fa-youtube"></i></a>
                    </div>

                </div>
            </div>
        </div>
    </nav>

    @yield('content')
    
    <footer class="relative w-full bg-gradient-to-b from-white to-gray-100 border-t border-gray-200 pt-16 pb-8 px-6">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-12">

            <!-- BRAND -->
            <div class="text-center md:text-left space-y-4">
                <div class="flex items-center justify-center md:justify-start gap-3">
                    <img src="{{ asset('user/logo.png') }}" class="w-14 h-14 rounded-xl shadow" alt="logo">
                    <h2 class="text-2xl font-extrabold text-gray-900">Evolution IT</h2>
                </div>
                <p class="text-gray-600 max-w-sm mx-auto md:mx-0 leading-relaxed">
                    Belajar • Berkembang • Menciptakan masa depan melalui teknologi & kreativitas digital.
                </p>

                <!-- CTA -->
                <a href="/#contact"
                    class="inline-block mt-4 px-6 py-3 rounded-xl text-sm font-semibold text-white
                        bg-gradient-to-r from-pink-500 to-pink-600
                        shadow-lg hover:scale-105 transition">
                    🚀 Daftar Magang
                </a>
            </div>

            <!-- MENU -->
            <div class="text-center md:text-left">
                <h3 class="font-bold text-lg text-gray-800 mb-4">Menu</h3>
                <ul class="space-y-3 text-gray-600 font-medium">
                    <li>
                        <a href="/#contact" class="hover:text-pink-600 transition">
                            Magang
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('layanan') }}" class="hover:text-pink-600 transition">
                            Layanan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('projects') }}" class="hover:text-pink-600 transition">
                            Project
                        </a>
                    </li>
                </ul>
            </div>

            <!-- CONTACT -->
            <div class="text-center md:text-left">
                <h3 class="font-bold text-lg text-gray-800 mb-4">Hubungi Kami</h3>

                <div class="space-y-3 text-gray-700">
                    <a href="https://wa.me/6281321349398" target="_blank"
                        class="flex items-center justify-center md:justify-start gap-3 hover:text-green-600 transition">
                        <i class="fa-brands fa-whatsapp text-xl"></i>
                        <span>+62 813-2134-9398</span>
                    </a>

                    <a href="mailto:evolutionitdigital@gmail.com" target="_blank"
                        class="flex items-center justify-center md:justify-start gap-3 hover:text-red-600 transition">
                        <i class="fa-solid fa-envelope text-xl"></i>
                        <span>evolutionitdigital@gmail.com</span>
                    </a>
                </div>

                <!-- SOCIAL -->
                <div class="flex justify-center md:justify-start gap-4 mt-6">
                    <a href="https://www.instagram.com/evolutionitofficial/" target="_blank"
                        class="p-3 rounded-full bg-white shadow hover:bg-pink-100 transition">
                        <i class="fa-brands fa-instagram text-pink-600"></i>
                    </a>
                    <a href="https://web.facebook.com/people/Evolution-I-T/pfbid02LNa3pNZYSbsskDvnq3KoPViCaezxfswTHn3Ho7Xdihkxc34EqN7wDExCQHBuxAEzl/"
                        target="_blank"
                        class="p-3 rounded-full bg-white shadow hover:bg-blue-100 transition">
                        <i class="fa-brands fa-facebook text-blue-600"></i>
                    </a>
                    <a href="https://www.tiktok.com/@evolutionitofficial?lang=id-ID"
                        target="_blank"
                        class="p-3 rounded-full bg-white shadow hover:bg-gray-200 transition">
                        <i class="fa-brands fa-tiktok text-black"></i>
                    </a>
                    <a href="https://www.youtube.com/@Evolution_IT_Yogyakarta/featured"
                        target="_blank"
                        class="p-3 rounded-full bg-white shadow hover:bg-red-100 transition">
                        <i class="fa-brands fa-youtube text-red-600"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- COPYRIGHT -->
        <div class="mt-14 pt-6 border-t border-gray-300 text-center text-sm text-gray-500">
            © 2025 <span class="font-semibold text-gray-700">Evolution IT</span> — All Rights Reserved.
        </div>
    </footer>

    <script>
        const menuBtn = document.getElementById("menuBtn");
        const mobileMenu = document.getElementById("mobileMenu");
        let isOpen = false;

        menuBtn.addEventListener("click", () => {
            isOpen = !isOpen;
            mobileMenu.classList.toggle("hidden");
            menuBtn.innerHTML = isOpen 
                ? '<i class="fa-solid fa-xmark"></i>' 
                : '<i class="fa-solid fa-bars"></i>';
        });
    </script>

    <script>
        document.addEventListener('click', function(event) {
            const el = event.target.closest('.track-click, .track_click');
            if (!el) return;

            const buttonKey = el.dataset.buttonKey;
            if (!buttonKey) return;

            if (el.type === 'submit') event.preventDefault();

            // Kirim ke GA4
            if (typeof gtag === 'function') {
                gtag('event', 'button_click', { 'button_key': buttonKey });
            }

            // Kirim ke backend
            fetch('/api/click-log', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({
                button_key: buttonKey,
                page: window.location.pathname,
                meta: { referrer: document.referrer }
            })
            })
            .then(res => res.json())
            .then(data => console.log("RESPON:", data))
            .catch(err => console.error("ERROR:", err));
        });


    </script>
    <script>
        const btn = document.getElementById('mobileDropdownBtn');
        const menu = document.getElementById('mobileDropdownMenu');
        const icon = document.getElementById('mobileDropdownIcon');

        btn.addEventListener('click', () => {
            const isOpen = menu.classList.contains('max-h-40');

            menu.classList.toggle('max-h-40');
            menu.classList.toggle('opacity-100');
            menu.classList.toggle('max-h-0');
            menu.classList.toggle('opacity-0');
            icon.classList.toggle('rotate-180');
        });
    </script>
</body>
</html>
