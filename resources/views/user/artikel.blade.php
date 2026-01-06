@extends('layouts.user')

@section('content')
<section class="relative w-full bg-white px-4 sm:px-6 py-32 overflow-hidden">

    <!-- Background Accent -->
    <div class="absolute -top-32 -right-32 w-[420px] h-[420px] bg-pink-200/40 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-32 -left-32 w-[420px] h-[420px] bg-purple-200/30 rounded-full blur-3xl"></div>

    <div class="relative max-w-6xl mx-auto">

        <!-- Header -->
        <div class="mb-20 max-w-3xl">
            <span class="inline-flex items-center gap-2
                         rounded-full bg-pink-50 px-4 py-1
                         text-xs font-semibold text-pink-600">
                ✦ Insight & Update
            </span>

            <h1 class="mt-6 text-4xl sm:text-5xl font-extrabold text-gray-900 leading-tight">
                Semua Artikel
            </h1>

            <p class="mt-5 text-gray-600 text-lg">
                Artikel, berita, dan insight terbaru seputar dunia teknologi,
                magang, pelatihan, dan perkembangan digital di Evolution IT.
            </p>
        </div>

        <!-- Article List -->
        <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($articles as $news)
                <article
                    class="group relative
                        flex flex-col overflow-hidden
                        rounded-3xl border border-gray-200 bg-white
                        hover:-translate-y-1 hover:shadow-2xl
                        hover:border-pink-500/40
                        transition-all duration-300">

                    <!-- Image -->
                    <div class="relative h-56 overflow-hidden">
                        <img
                            src="{{ asset('storage/'.$news->image) }}"
                            alt="{{ $news->judul }}"
                            class="h-full w-full object-cover
                                transition duration-700 group-hover:scale-110"
                        >

                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>

                        <!-- Category -->
                        <span class="absolute top-4 left-4
                                    rounded-full bg-pink-600/90 backdrop-blur
                                    px-4 py-1 text-xs font-semibold text-white shadow">
                            {{ $news->tipe_artikel }}
                        </span>
                    </div>

                    <!-- Content -->
                    <div class="flex flex-1 flex-col p-6">
                        <span class="text-xs text-gray-500">
                            {{ $news->created_at->format('d M Y') }}
                        </span>

                        <h2
                            class="mt-2 text-lg font-bold text-gray-900
                                leading-snug
                                group-hover:text-pink-600 transition">
                            {{ $news->judul }}
                        </h2>

                        <p class="mt-3 text-gray-600 text-sm leading-relaxed line-clamp-3">
                            {{ $news->konten }}
                        </p>

                        <div class="mt-6">
                            <a href="{{ route('baca', $news->id) }}"
                            class="inline-flex items-center gap-2
                                    font-semibold text-pink-600 text-sm
                                    group-hover:gap-4
                                    transition-all duration-300">
                                Baca Selengkapnya
                                <span class="text-lg">→</span>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center text-gray-500 py-24">
                    Belum ada artikel tersedia.
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($articles->hasPages())
            <div class="mt-20 flex justify-center">
                {{ $articles->links('components.pagination') }}
            </div>
        @endif

    </div>
</section>
@endsection