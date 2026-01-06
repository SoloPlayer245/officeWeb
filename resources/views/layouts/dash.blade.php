<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dashboard EvolutionIT</title>
  
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <!-- Tailwind Play CDN (development) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous"/>
  <!-- Custom theme & utilities (converted from your CSS) -->
  <style>
    :root{
      /* Soft Indigo Theme (HSL values approximated to CSS variables) */
      --bg: #f7f9fb; /* background */
      --fg: #0f1724; /* foreground */
      --card: #ffffff;
      --primary: #6366f1; /* indigo-500 */
      --primary-foreground: #ffffff;
      --secondary: #f1f5f9; /* slate-50 */
      --muted-foreground: #94a3b8; /* slate-400 */
      --destructive: #ef4444;
      --border: #e6eef9;
      --radius: 12px;
    }

    body {
      margin: 0;
      background: var(--bg);
      color: var(--fg);
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }

    /* small utilities */
    .glass-panel { background: rgba(255,255,255,0.72); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.3); }
    .sidebar-item-active{
        background:#eff6ff;color:#2563eb;
        font-weight:600;position:relative;
    }
    .sidebar-item-active::before{
        content:'';position:absolute;left:0;top:10%;
        width:4px;height:80%;background:#2563eb;border-radius:999px;
    }
    .sidebar-item-inactive { color: var(--muted-foreground); }
    .card { background: var(--card); border-radius: var(--radius); border: 1px solid var(--border); }
    .muted { color: var(--muted-foreground); }
    .shadow-soft { box-shadow: 0 6px 18px rgba(15,23,36,0.06); }
    .rounded-xl-2 { border-radius: 14px; }

    /* make small icons align */
    .icon { width: 18px; height: 18px; display:inline-block; vertical-align:middle; }
  </style>
</head>
<body class="min-h-screen">
    <!-- Popup Konfirmasi Delete -->
    <div id="confirmModal" 
        class="fixed inset-0 hidden bg-black/40 backdrop-blur-sm z-[999] flex items-center justify-center opacity-0 transition-opacity duration-300">

        <div id="confirmBox"
            class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2
                bg-white/20 backdrop-blur-xl border border-white/30 text-white
                p-7 rounded-2xl shadow-2xl w-[90%] max-w-sm text-center
                scale-75 opacity-0 transition-all duration-300">

            <h3 class="text-xl font-bold">Konfirmasi Hapus</h3>
            <p class="text-sm mt-2 text-white/80">Apakah kamu yakin ingin menghapus data ini?<br> Tindakan ini dapat dibatalkan.</p>

            <div class="flex items-center justify-center gap-3 mt-6">
                <button id="cancelDelete"
                    class="px-4 py-2 bg-white/20 border border-white/30 rounded-xl hover:bg-white/30 transition">
                    Batal
                </button>

                <button id="confirmDelete"
                    class="px-4 py-2 bg-red-600 rounded-xl hover:bg-red-700 transition">
                    Hapus
                </button>
            </div>
        </div>
    </div>

    <div class="flex min-h-screen">
        <aside class="hidden lg:flex fixed inset-y-0 w-64 flex-col bg-white border-r z-30 py-2.5 px-4">
            <div class="px-6 py-5 flex items-center gap-3 border-b">
                <img src="{{ asset('user/logo.png') }}" class="w-9 h-9">
                <span class="text-lg font-bold">EvolutionIT</span>
            </div>
            <nav class="flex flex-col h-full gap-1 mt-4">
                <div class="flex flex-col gap-1 flex-1">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ Request::is('dashboard') ? 'sidebar-item-active' : 'sidebar-item-inactive hover:bg-[#f3f4f6] hover:text-[#111827] ' }} transition duration-300">
                        <svg class="icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h7v7H3V3zM14 3h7v7h-7V3zM3 14h7v7H3v-7zM14 14h7v7h-7v-7z"/></svg>
                        <span class="text-sm">Dashboard</span>
                    </a>

                    <a href="{{ route('jasa') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ Request::is('jasa*') ? 'sidebar-item-active' : 'sidebar-item-inactive hover:bg-[#f3f4f6] hover:text-[#111827]' }} transition duration-300">
                        <svg class="icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-3.314 0-6 2.686-6 6v3h12v-3c0-3.314-2.686-6-6-6z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 4a4 4 0 100 8 4 4 0 000-8z"/></svg>
                        <span class="text-sm">Jasa</span>
                    </a>

                    <a href="{{ route('adminPelatihan') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ Request::is('pelatihan*') ? 'sidebar-item-active' : 'sidebar-item-inactive hover:bg-[#f3f4f6] hover:text-[#111827]' }} transition duration-300">
                        <svg class="icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422A12.083 12.083 0 0112 21.5a12.08 12.08 0 01-6.16-10.922L12 14z"/></svg>
                        <span class="text-sm">Pelatihan</span>
                    </a>

                    <a href="{{route('adminProject')}}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ Request::is('projecttable*') ? 'sidebar-item-active' : 'sidebar-item-inactive hover:bg-[#f3f4f6] hover:text-[#111827]' }} transition duration-300">
                        <svg class="icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M3 12h18M3 17h18"/></svg>
                        <span class="text-sm">Project</span>
                    </a>
                    <a href="{{route('gallery')}}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ Request::is('gallery*') ? 'sidebar-item-active' : 'sidebar-item-inactive hover:bg-[#f3f4f6] hover:text-[#111827]' }} transition duration-300">
                        <svg class="icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16c.552 0 1 .448 1 1v12c0 .552-.448 1-1 1H4c-.552 0-1-.448-1-1V6c0-.552.448-1 1-1z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 11l3 3 5-5" />
                        </svg>
                        <span class="text-sm">Galleri</span>
                    </a>
                    <a href="{{ route('leads') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ Request::is('leads*') ? 'sidebar-item-active' : 'sidebar-item-inactive hover:bg-[#f3f4f6] hover:text-[#111827]' }} transition duration-300">
                        <i class="fa-regular fa-user"></i>
                        <span class="text-sm">Leads</span>
                    </a>
                    <a href="{{ route('article') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ Request::is('article*') ? 'sidebar-item-active' : 'sidebar-item-inactive hover:bg-[#f3f4f6] hover:text-[#111827]' }} transition duration-300">
                        <i class="fa-regular fa-newspaper"></i>
                        <span class="text-sm">Article</span>
                    </a>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="pt-4 border-t">
                    @csrf
                    <button type="submit" class="w-full text-left flex items-center gap-3 px-4 py-3 rounded-lg text-sm text-red-600 hover:bg-red-50">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Log Out
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Backdrop -->
        <div id="mobileOverlay" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40 hidden lg:hidden"></div>

        <!-- Mobile Sidebar -->
        <aside id="mobileSidebar"
            class="fixed inset-y-0 left-0 w-64 bg-white/90 glass-panel border-r border-gray-100 z-50
                transform -translate-x-full transition-transform duration-300 ease-in-out lg:hidden px-4 py-6">

            <div class="px-6 py-5 flex justify-between items-center border-b">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('user/logo.png') }}" class="w-8 h-8">
                    <span class="font-bold">EvolutionIT</span>
                </div>
                <button id="closeSidebar" class="text-xl">✕</button>
            </div>
            <nav class="flex flex-col gap-1 mt-4">
                <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-lg
                {{ Request::is('dashboard') ? 'sidebar-item-active' : 'hover:bg-[#f3f4f6] hover:text-[#111827]' }} transition duration-300">
                    <svg class="icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h7v7H3V3zM14 3h7v7h-7V3zM3 14h7v7H3v-7zM14 14h7v7h-7v-7z"/></svg>
                    <span class="text-sm">Dashboard</span>
                </a>

                <a href="{{ route('jasa') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-lg
                {{ Request::is('jasa*') ? 'sidebar-item-active' : 'hover:bg-[#f3f4f6] hover:text-[#111827]' }} transition duration-300">
                    <svg class="icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-3.314 0-6 2.686-6 6v3h12v-3c0-3.314-2.686-6-6-6z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 4a4 4 0 100 8 4 4 0 000-8z"/></svg>
                    <span class="text-sm">Jasa</span>
                </a>

                <a href="{{ route('adminPelatihan') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-lg
                {{ Request::is('pelatihan*') ? 'sidebar-item-active' : 'hover:bg-[#f3f4f6] hover:text-[#111827]' }} transition duration-300">
                    <svg class="icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422A12.083 12.083 0 0112 21.5a12.08 12.08 0 01-6.16-10.922L12 14z"/></svg>
                    <span class="text-sm">Pelatihan</span>
                </a>

                <a href="{{ route('adminProject') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-lg
                {{ Request::is('projecttable*') ? 'sidebar-item-active' : 'hover:bg-[#f3f4f6] hover:text-[#111827]' }} transition duration-300">
                    <svg class="icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M3 12h18M3 17h18"/></svg>
                    <span class="text-sm">Project</span>
                </a>

                <a href="{{ route('gallery') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-lg
                {{ Request::is('gallery*') ? 'sidebar-item-active' : 'hover:bg-[#f3f4f6] hover:text-[#111827]' }} transition duration-300">
                    <svg class="icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16c.552 0 1 .448 1 1v12c0 .552-.448 1-1 1H4c-.552 0-1-.448-1-1V6c0-.552.448-1 1-1z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 11l3 3 5-5" />
                    </svg>
                    <span class="text-sm">Galleri</span>
                </a>

                <a href="{{ route('leads') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-lg
                {{ Request::is('leads*') ? 'sidebar-item-active' : 'hover:bg-[#f3f4f6] hover:text-[#111827]' }} transition duration-300">
                    <i class="fa-regular fa-user"></i>
                    <span class="text-sm">Leads</span>
                </a>

                <a href="{{ route('article') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-lg
                {{ Request::is('article*') ? 'sidebar-item-active' : 'hover:bg-[#f3f4f6] hover:text-[#111827]' }} transition duration-300">
                    <i class="fa-regular fa-newspaper"></i>
                    <span class="text-sm">Article</span>
                </a>

                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-lg text-red-600 hover:bg-red-50">
                        Log Out
                    </button>
                </form>
            </nav>
        </aside>

        <div class="flex-1 lg:ml-64 min-h-screen">
            <header class="sticky top-0 z-20 w-full border-b bg-white/60 glass-panel supports-backdrop-blur px-4 md:px-8 py-3">
                <div class="flex items-center justify-between gap-4">
                    <div class="hidden lg:block"></div>
                    <button id="openSidebar" class="lg:hidden p-2 rounded-lg hover:bg-gray-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M3 12h18M3 18h18"/>
                        </svg>
                    </button>
                    <form class="flex-1 max-w-md">
                        <label for="searchInput" class="sr-only">Search</label>
                        <div class="relative">
                            <svg class="absolute left-3 top-3 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z"/></svg>
                            <input id="searchInput" type="search" placeholder="Search projects, services..." class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-200 bg-white text-sm focus:ring-1 focus:ring-indigo-300" />
                        </div>
                    </form>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('settings') }}"
                        class="group flex items-center gap-3 rounded-xl px-4 py-3
                                hover:bg-gray-100/70 transition-all duration-300">
                            
                                <!-- Avatar -->
                            <div class="relative">
                                <img
                                    src="https://github.com/shadcn.png"
                                    alt="Avatar"
                                    class="h-9 w-9 rounded-full border-2 border-white shadow-sm
                                        group-hover:scale-105 transition"
                                />
                                <span class="absolute bottom-0 right-0 h-2.5 w-2.5 bg-green-500
                                            border-2 border-white rounded-full"></span>
                            </div>

                            <!-- Name -->
                            <div class="hidden lg:flex flex-col leading-tight">
                                <span class="text-sm font-semibold text-gray-800">
                                    {{ Auth::user()->name }}
                                </span>
                                <span class="text-xs text-gray-500">
                                    Administrator
                                </span>
                            </div>
                        </a>
                    </div>
                </div>
            </header>

            <!-- PAGE CONTENT -->
            <main class="p-6 md:p-8">
                @yield('content')
            </main>
        </div>
    </div>
    <div id="toastStack" class="fixed top-4 right-4 z-[60] space-y-3"></div>
    <script>
        let selectedForm = null;

        const modal = document.getElementById("confirmModal");
        const box = document.getElementById("confirmBox");

        document.querySelectorAll(".deleteBtn").forEach(btn => {
            btn.addEventListener("click", function () {
                selectedForm = this.closest("form");

                modal.classList.remove("hidden");

                setTimeout(() => {
                    modal.classList.remove("opacity-0");
                    box.classList.remove("scale-75", "opacity-0");
                }, 20);
            });
        });

        document.getElementById("cancelDelete").addEventListener("click", closeModal);

        function closeModal() {
            modal.classList.add("opacity-0");
            box.classList.add("scale-75", "opacity-0");

            setTimeout(() => {
                modal.classList.add("hidden");
            }, 250);
        }

        document.getElementById("confirmDelete").addEventListener("click", () => {
            if (selectedForm) selectedForm.submit(), closeModal();
        });

        function showToast(message, variant = 'success') {
            if (toastStack.children.length >= 3) {
                toastStack.firstChild.remove(); // hapus toast paling lama
            }

            const el = document.createElement('div');
            el.className = `pointer-events-auto w-80 rounded-2xl shadow-lg ring-1 ring-black/5 bg-white overflow-hidden animate-[fadeIn_.2s_ease-out]`;
            el.innerHTML = `
                <div class="p-4 flex gap-3 items-start">
                    <div class="mt-0.5">
                        ${variant === 'success' ? `
                        <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='currentColor' class='w-5 h-5 text-emerald-600'>
                            <path fill-rule='evenodd' d='M2.25 12a9.75 9.75 0 1 1 19.5 0 9.75 9.75 0 0 1-19.5 0Zm14.03-2.28a.75.75 0 0 0-1.06-1.06l-4.72 4.72-1.72-1.72a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.06 0l5.25-5.25Z' clip-rule='evenodd' />
                        </svg>` : `
                        <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='currentColor' class='w-5 h-5 text-red-600'>
                            <path fill-rule='evenodd' d='M10.29 3.86a2.25 2.25 0 0 1 3.42 0l7.36 9.18c1.12 1.39.12 3.46-1.71 3.46H4.64c-1.83 0-2.83-2.07-1.71-3.46l7.36-9.18ZM12 8.25a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5a.75.75 0 0 1-.75-.75Zm0 8.25a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z' clip-rule='evenodd' />
                        </svg>`}
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">${message}</p>
                    </div>
                    <button class="shrink-0 rounded-lg p-1 text-gray-400 hover:text-gray-500" aria-label="Tutup" onclick="dismiss(this)">
                        <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='currentColor' class='w-5 h-5'>
                        <path fill-rule='evenodd' d='M5.47 5.47a.75.75 0 0 1 1.06 0L12 10.94l5.47-5.47a.75.75 0 1 1 1.06 1.06L13.06 12l5.47 5.47a.75.75 0 0 1-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 0 1-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 0 1 0-1.06Z' clip-rule='evenodd' />
                        </svg>
                    </button>
                </div>`;
            
            toastStack.appendChild(el);
            setTimeout(() => fadeOutAndRemove(el), 2500);
        }
        window.showToast = showToast;
        window.dismiss = function(btn){
                const el = btn.closest('div.pointer-events-auto');
                fadeOutAndRemove(el);
            };

            function fadeOutAndRemove(el){
                if(!el) return;
                el.style.transition = 'opacity .2s ease-in, transform .2s ease-in';
                el.style.opacity = '0';
                el.style.transform = 'translateY(-4px)';
                setTimeout(() => el.remove(), 200);
            }
    </script>
    <script>
        const openBtn = document.getElementById('openSidebar');
        const closeBtn = document.getElementById('closeSidebar');
        const sidebar = document.getElementById('mobileSidebar');
        const overlay = document.getElementById('mobileOverlay');

        openBtn.addEventListener('click', () => {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        });

        closeBtn.addEventListener('click', closeSidebar);
        overlay.addEventListener('click', closeSidebar);

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        }
    </script>
</body>
</html>