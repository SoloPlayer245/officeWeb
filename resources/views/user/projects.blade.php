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

    <article class="w-full pt-12 pb-8 px-6 mt-24">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-3xl font-bold mb-6">Projects</h1>
    
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <div class="flex flex-wrap items-center gap-3">
                    <button type="button" role="combobox" aria-controls="radix-:r0:" aria-expanded="false" aria-autocomplete="none" dir="ltr" data-state="closed" class="flex h-10 items-center justify-between rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring ring-pink-400 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 [&amp;&gt;span]:line-clamp-1 w-[200px]" fdprocessedid="2ema0k">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-filter w-4 h-4 mr-2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
                        <span style="pointer-events: none;">
                            <div class="flex items-center space-x-2">
                                <span>All Projects</span>
                            </div>
                        </span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down h-4 w-4 opacity-50" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg>
                    </button>
                </div>
                <div class="flex items-center space-x-2">
                    <div class="relative flex-1 min-w-[250px] max-w-md">
                        <input type="text" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-[#171717] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed ring-pink-400 disabled:opacity-50 pl-10 pr-10" placeholder="Search projects..." value="" fdprocessedid="lhjgba">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search absolute w-4 h-4 transform -translate-y-1/2 left-3 top-1/2 text-muted-foreground"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
                    </div>
                </div>
            </div>

            <div class="grid gap-6 grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
                @forelse($projects as $project)
                    <div class="group relative rounded-xl border bg-white shadow-sm hover:shadow-xl 
                        transition-all duration-300 overflow-hidden">

                        <!-- Badge -->
                        <div class="absolute top-4 left-4 z-10">
                            <span class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold
                                rounded-full bg-pink-50 text-pink-600 border border-pink-200/70 
                                backdrop-blur-sm shadow-sm capitalize">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline>
                                    <polyline points="16 7 22 7 22 13"></polyline>
                                </svg>
                                {{$project->tipe_project}}
                            </span>
                        </div>

                        <!-- Image -->
                        <div class="relative h-48 w-full overflow-hidden">
                            <img src="{{ asset('storage/' . $project->image_project) }}" alt="{{ $project->nama_project }}"
                                class="object-cover w-full h-full transition-transform duration-700 
                                group-hover:scale-110 group-hover:rotate-1">
                            
                            <!-- Subtle gradient overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent"></div>
                        </div>

                        <!-- Content -->
                        <div class="p-6 flex flex-col h-full">

                            <h3 class="text-lg font-semibold text-gray-800 
                                group-hover:text-pink-600 transition-colors duration-200">
                                {{ $project->nama_project }}
                            </h3>

                            <p class="mt-2 text-sm text-gray-500 line-clamp-2">
                                {{$project->deskripsi}}
                            </p>

                            <div class="mt-4 flex items-center justify-between text-sm">
                                <div class="flex items-center gap-2">
                                    <span class="w-7 h-7 rounded-full bg-pink-100 text-pink-600 flex 
                                        items-center justify-center">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="12" cy="7" r="4"></circle>
                                        </svg>
                                    </span>
                                    <span class="font-medium text-gray-600">Creator</span>
                                </div>

                                <div class="flex items-center gap-1 text-gray-600">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                    <span>{{\Carbon\Carbon::parse($project->created_at)->format('d M Y')}}</span>
                                </div>
                            </div>

                            <!-- Button -->
                            <a href="{{ route('detailsProject', $project->id) }}"
                            data-button-key="Detail-Project"
                                class="track-click mt-6 inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg font-semibold 
                                    bg-gradient-to-r from-pink-500 to-pink-600 text-white shadow-md 
                                    hover:shadow-lg hover:scale-[1.03] active:scale-[0.98]
                                    transition-all duration-200">
                                
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>

                                Details
                            </a>
                        </div>
                    </div>
                @empty
                <div class="col-span-full py-12 text-center border border-dashed rounded-lg bg-gray-200/10 border-border animate-fadeInUp opacity-100 translate-y-0">
                    <div class="max-w-md mx-auto space-y-6">
                        <div class="flex justify-center">
                            <svg class="w-16 h-16 text-pink-400 animate-bounce-slow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6h6v6m-3-3h.01M12 12V4m0 0L8 8m4-4l4 4"/>
                            </svg>
                        </div>

                        <h3 class="text-2xl font-bold text-gray-800">Oops! No Projects Yet</h3>
                        <p class="text-gray-600">We couldn't find any projects matching your search. Try exploring our curated projects or adjust the filters to discover amazing work!</p>

                        <div class="flex flex-wrap justify-center gap-4">
                            <button class="inline-flex items-center justify-center rounded-md bg-pink-600 text-white text-sm font-medium px-5 py-2 hover:bg-pink-700 transition">View Featured Projects</button>
                            <button class="inline-flex items-center justify-center rounded-md border border-pink-600 text-pink-600 text-sm font-medium px-5 py-2 hover:bg-pink-50 transition">Browse Latest</button>
                            <button class="inline-flex items-center justify-center rounded-md border border-gray-300 text-gray-700 text-sm font-medium px-5 py-2 hover:bg-gray-100 transition">Most Popular</button>
                        </div>
                    </div>
                </div>
                @endforelse
            </div>
            
            <div class="flex justify-center mt-8 space-x-2">
                <button class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-9 rounded-md px-3" disabled="">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left w-4 h-4 mr-1"><path d="m15 18-6-6 6-6"></path></svg> 
                    Previous
                </button>
                <div class="flex items-center space-x-2">
                    <span class="text-sm">Page 1 of 1</span>
                </div>
                <button class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-9 rounded-md px-3" disabled="">
                    Next 
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right w-4 h-4 ml-1"><path d="m9 18 6-6-6-6"></path></svg>
                </button>
            </div>
        </div>
    </article>
@endsection
