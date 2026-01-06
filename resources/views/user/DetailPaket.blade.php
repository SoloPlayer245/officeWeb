@extends('layouts.user')
@section('content')
    @php
        $fiturList = is_string($jasa->fitur) ? json_decode($jasa->fitur, true) : $jasa->fitur;
        $bonusList = is_string($jasa->bonus) ? json_decode($jasa->bonus, true) : $jasa->bonus;
    @endphp
    <head>
        <title>Detail Paket | EvolutionIT</title>
        <meta name="description" content="{{ $jasa->meta_description }}">
    </head>

    <div class="flex flex-col lg:flex-row items-start justify-center gap-10 lg:gap-16 my-10 px-4 mt-32">
        <div class="flex flex-col gap-5 w-full lg:max-w-4xl rounded-2xl bg-white shadow-xl border border-gray-100 p-7 
            opacity-0 translate-y-5 will-change-transform will-change-opacity
            transition-all duration-[900ms] ease-[cubic-bezier(0.23,1,0.32,1)] hover:shadow-2xl hover:scale-[1.01]"
            id="cardLeft">
            <h2 class="font-bold text-2xl text-gray-900">{{$jasa->nama_paket}}</h2>
            <p class="text-gray-700 text-sm md:text-base">{{ $jasa->detail_paket }}</p>
            <p>Fitur Utama</p>
            <ul class="space-y-3 text-gray-700 text-sm md:text-base leading-relaxed">
                @foreach($fiturList as $fitur)
                    <li class="flex items-start gap-3"><span class="text-emerald-500 font-bold text-lg">✓</span> {{ $fitur }}</li>
                @endforeach
            </ul>
                @if($jasa->bonus !== "[null]")
                    <p>Fitur Bonus</p>
                    <ul class="space-y-3 text-gray-700 text-sm md:text-base leading-relaxed">
                        @foreach($bonusList as $bonus)
                            <li class="flex items-start gap-3">
                                <span class="text-emerald-500 font-bold text-lg"></span> {{ $bonus }}
                            </li>
                        @endforeach
                    </ul>
                @endif

            <div class="flex justify-end">
                <a href="{{ route('layanan') }}" class="w-full text-center px-5 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-700 font-medium hover:bg-gray-100 transition">
                    Tutup
                </a>
            </div>
        </div>
        <div class="flex flex-col w-full lg:max-w-xs gap-4 
            opacity-0 translate-y-5 will-change-transform will-change-opacity
            transition-all duration-[950ms] ease-[cubic-bezier(0.23,1,0.32,1)] delay-200"
            id="cardRight">
            <img src="{{ asset('storage/' . $jasa->image_jasa) }}" 
                 alt="Standard Package" 
                 class="relative w-full h-52 md:h-60 lg:h-64 rounded-2xl bg-gray-100 shadow-md overflow-hidden flex items-center justify-center transition hover:scale-[1.02] hover:shadow-lg">
            
            <div class="w-full p-4 rounded-2xl bg-white border border-gray-200 text-center shadow-sm transition hover:scale-[1.03] hover:shadow-md">
                <p class="text-gray-500 text-sm">Harga</p>
                <p class="text-gray-900 font-bold text-xl mt-1">RP {{ number_format($jasa->harga_jasa, 0, ',', '.') }}</p>
            </div>
            
            <a href="/layanan?selected={{ urlencode($jasa->nama_paket) }}#contact"
                    class="w-full flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-blue-300 
                        bg-white/90 text-blue-700 font-semibold hover:bg-blue-50 hover:border-blue-400
                        transition-all shadow-sm hover:shadow-md">
                    
                    <!-- Icon Customer Service -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path d="M3 10a7 7 0 0 1 14 0v4a2 2 0 0 1-2 2h-1" />
                        <path d="M3 10v4a2 2 0 0 0 2 2h1" />
                        <path d="M21 10v3a2 2 0 0 1-2 2h-1" />
                        <path d="M21 10a7 7 0 0 0-14 0" />
                        <path d="M7 19a4 4 0 0 0 10 0" />
                    </svg>

                    Hubungi Kami
                </a>
        </div>
    </div>

    <script>
        window.addEventListener("load", () => {
            document.getElementById("cardLeft").classList.remove("opacity-0", "translate-y-5");
            document.getElementById("cardRight").classList.remove("opacity-0", "translate-y-5");
        });
    </script>
@endsection