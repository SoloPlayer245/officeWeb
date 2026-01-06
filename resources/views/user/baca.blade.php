@extends('layouts.user')

@section('content')

<!-- HERO -->
<section class="relative h-[55vh] min-h-[380px] md:h-[70vh] md:min-h-[480px] w-full overflow-hidden">
    <img
        src="{{ asset('storage/'.$news->image) }}"
        alt="{{ $news->judul }}"
        class="absolute inset-0 h-full w-full object-cover"
    >

    <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/70"></div>

    <div class="relative mx-auto flex h-full max-w-5xl items-end px-4 sm:px-6 pb-10 sm:pb-16 md:pb-20">
        <div>
            <span class="mb-3 inline-block rounded-full bg-pink-500/90 px-3 py-1
                         text-[10px] sm:text-xs font-semibold uppercase text-white">
                {{ $news->tipe_artikel }}
            </span>

            <h1 class="max-w-3xl text-2xl sm:text-3xl md:text-4xl lg:text-5xl
                       font-extrabold leading-tight text-white">
                {{ $news->judul }}
            </h1>

            <div class="mt-4 flex flex-wrap items-center gap-2 sm:gap-4 text-xs sm:text-sm text-gray-200">
                <span>{{ $news->created_at->format('d M Y') }}</span>
                <span>•</span>
                <span>Admin</span>
            </div>
        </div>
    </div>
</section>

<!-- CONTENT -->
<section class="relative mx-auto -mt-6 sm:-mt-12 md:-mt-16 max-w-3xl px-4 sm:px-6 mb-24 sm:mb-32">
    <div class="rounded-2xl sm:rounded-3xl bg-white p-6 sm:p-8 md:p-10 shadow-2xl">
        <nav class="mb-6 text-[11px] sm:text-xs text-gray-400 flex flex-wrap gap-1">
            <a href="/#artikel" class="hover:text-pink-600">Home</a>
            <span>/</span>
            <a href="{{ route('artikel') }}" class="hover:text-pink-600">Artikel</a>
            <span>/</span>
            <span class="text-gray-600 line-clamp-1">
                {{ $news->judul }}
            </span>
        </nav>

        <article class="prose prose-sm sm:prose-base md:prose-lg
                max-w-none prose-pink">
            {!! nl2br(e($news->konten)) !!}
        </article>


        <hr class="my-10 sm:my-12">

        <div class="flex flex-col sm:flex-row gap-4
                    items-start sm:items-center justify-between">
            <a
                href="/#artikel"
                class="text-sm font-semibold text-gray-500 transition hover:text-pink-600"
            >
                ← Kembali
            </a>

            <div class="flex gap-3">
                <button class="rounded-full bg-gray-100 px-4 py-2 text-sm transition hover:bg-gray-200">
                    👍 Like
                </button>
                <button class="rounded-full bg-gray-100 px-4 py-2 text-sm transition hover:bg-gray-200">
                    🔗 Share
                </button>
            </div>
        </div>
    </div>
</section>
@endsection