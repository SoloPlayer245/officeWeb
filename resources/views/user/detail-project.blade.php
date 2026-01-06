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
        
        @keyframes bounceSlow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        .animate-bounce-slow {
            animation: bounceSlow 2s infinite;
        }
    </style>

    <main class="px-4 py-12 mx-auto max-w-7xl sm:px-6 lg:px-0">

    <!-- Back -->
    <div class="mb-10">
        <a href="{{ route('projects') }}"
           class="flex items-center text-slate-500 hover:text-slate-900 transition gap-2 group">
            <div class="p-1 rounded-full bg-slate-200 group-hover:bg-slate-300 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24"><path d="M15 18l-6-6 6-6"/></svg>
            </div>
            <span class="font-medium">Back to Projects</span>
        </a>
    </div>

    <!-- Header -->
    <div class="flex flex-col gap-10 lg:flex-row lg:justify-between">
        <div class="flex-1">
            <div class="flex items-center gap-3 mb-4"> 
                <span class="px-3 py-1 rounded-full text-xs border border-slate-400 text-slate-900 font-semibold capitalize">
                    {{$project->tipe_project}}
                </span>
            </div>

            <h1 class="text-5xl font-extrabold mb-6 tracking-tight text-[#171717] capitalize">
                {{$project->nama_project}}
            </h1>

            <a href="{{$project->link_project}}" target="_blank"
               class="inline-flex items-center px-6 py-3 border border-slate-900 text-slate-900 rounded-lg 
                      hover:bg-slate-900 transition shadow-md hover:text-white hover:shadow-lg cursor-not-allowed">
                ▶ Live Demo
            </a>
        </div>

        <!-- Creator Card -->
        <div class="w-full lg:w-80 bg-white/60 backdrop-blur-xl lg:space-y-8 border rounded-xl shadow-xl p-6">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 flex items-center justify-center rounded-full bg-slate-900/10">
                    <svg class="w-6 h-6 text-slate-900" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <circle cx="12" cy="7" r="4"/>
                        <path d="M5.5 21a6.5 6.5 0 0113 0"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-lg">N?A</h3>
                    <p class="text-sm text-slate-500">Project Creator</p>
                </div>
            </div>

            <div class="text-sm flex items-end gap-2 text-slate-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24"><path d="M8 2v4M16 2v4M3 10h18"/></svg>
                Created 10/20/2025
            </div>
        </div>
    </div>

    <!-- Image Preview -->
    <div class="relative mt-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <a href="{{asset('storage/'.$project->image_project)}}"
               target="_blank"
               class="rounded-2xl overflow-hidden group bg-slate-200 aspect-video shadow-xl">
                <img src="{{asset('storage/'.$project->image_project)}}"
                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 gap-10 mt-14 lg:grid-cols-3">

        <!-- Left -->
        <div class="space-y-8 lg:col-span-2">

            <div class="bg-white/70 backdrop-blur-xl border rounded-2xl shadow-md p-7">
                <h2 class="text-2xl font-bold mb-4">About This Project</h2>
                <p class="text-slate-600 leading-relaxed">
                   {{$project->deskripsi}}
                </p>
            </div>

        </div>

        <!-- Right Column -->
        <div class="space-y-7">

            <div class="bg-white/70 backdrop-blur-xl border rounded-2xl shadow-md p-7">
                <h3 class="text-xl font-bold mb-4">Tech Stack</h3>
                <div class="flex flex-wrap gap-2">
                    @php
                   $techList = is_string($project->tech) ? json_decode($project->tech, true) : $project->tech;
                   @endphp
                   @foreach($techList as $tech)
                    <span class="px-3 py-1 rounded-lg border border-slate-400 text-slate-900 text-xs font-semibold">

                        {{$tech}}
                    </span>
                    @endforeach
                </div>
            </div>

            <div class="bg-white/70 backdrop-blur-xl border rounded-2xl shadow-md p-7">
                <h3 class="text-xl font-bold mb-4">Project Stats</h3>

                <div class="space-y-4 text-sm text-slate-700">
                    <div class="flex justify-between">
                        <span>👁 Views</span>
                        <span class="font-semibold">1</span>
                    </div>
                    <div class="flex justify-between">
                        <span>📅 Created</span>
                        <span class="font-semibold">{{\Carbon\Carbon::parse($project->created_at)->format('d M Y')}}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>🕒 Last Updated</span>
                        <span class="font-semibold">{{\Carbon\Carbon::parse($project->updated_at)->format('d M Y')}}</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

</main>

@endsection
