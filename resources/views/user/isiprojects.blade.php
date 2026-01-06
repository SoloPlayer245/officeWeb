<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evolution of Web Development</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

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
</head>

<body class="bg-[#D9D9D9] bg-opacity-10 font-poppins">
    <nav class="w-full bg-[#fafafa] shadow-sm sticky top-0 z-50">
        <div id="topBarWrapper">
            <div id="topBar" class="nav-show max-w-7xl mx-auto px-4 lg:px-0 py-4 hidden md:flex justify-between items-center">
                <div class="flex items-center gap-6">
                    <a href="Index.html" class="font-semibold text-xs text-black">Magang</a>
                    <a href="jasa.html" class="font-semibold text-xs text-black">Layanan</a>
                    <a href="#" class="font-semibold text-xs text-[#F86BB9] px-3 py-1 rounded-md bg-gradient-to-b from-[#F86BB9]/20 to-[#FF008D]/20">Project</a>
                </div>
                <div class="flex items-center gap-4 text-xl text-black">
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>
        </div>

        <div class="w-full h-[0.5px] bg-[#e0e0e0]"></div>

        <div class="max-w-7xl mx-auto px-4 lg:px-0 py-2 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <img src="assets/logo.png" alt="EvolutionIT" class="w-12 h-12 object-cover">
                <h1 class="text-2xl">EvolutionIT</h1>
            </div>
            <a href="#contact" class="hidden md:block font-bold text-sm text-[#171717] px-4 py-2 shadow-md rounded-md bg-gradient-to-r from-[#F4B335] to-[#FFE2AA]">Daftar Sekarang</a>
            <button id="menuBtn" class="md:hidden text-2xl"><i class="fa-solid fa-bars"></i></button>
        </div>

        <div class="w-full h-[1px] bg-[#e0e0e0]"></div>

        <div id="mobileMenu" class="hidden md:hidden px-6 py-4 space-y-4 bg-white shadow-inner animate-slideDown">
            <a href="#" class="block font-semibold text-[#F86BB9]">Magang</a>
            <a href="#" class="block font-semibold text-black">Layanan</a>
            <a href="#" class="block font-semibold text-black">Project</a>
            <div class="flex gap-4 text-xl pt-2">
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-tiktok"></i></a>
            </div>
            <a href="#contact" class="block text-center font-bold text-sm text-[#171717] px-4 py-2 shadow-md rounded-md bg-gradient-to-r from-[#F4B335] to-[#FFE2AA] mt-2">Daftar Sekarang</a>
        </div>
    </nav>

    <article class="w-full pt-12 pb-8 px-6">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-3xl font-bold mb-6">Projects</h1>
    
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <div class="flex flex-wrap items-center gap-3">
                    <button type="button" role="combobox" aria-controls="radix-:r0:" aria-expanded="false" aria-autocomplete="none" dir="ltr" data-state="closed" class="flex h-10 items-center justify-between rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 [&amp;&gt;span]:line-clamp-1 w-[200px]" fdprocessedid="2ema0k">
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
                        <input type="text" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-[#171717] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 pl-10 pr-10" placeholder="Search projects..." value="" fdprocessedid="lhjgba">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search absolute w-4 h-4 transform -translate-y-1/2 left-3 top-1/2 text-muted-foreground"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
                    </div>
                </div>
            </div>
            <div class="grid gap-6 grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
                <div class="col-span-full py-12 text-center border border-dashed rounded-lg bg-gray-200/10 border-border 
                            opacity-0 translate-y-6 animate-fadeInUp">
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
            </div>
            <div class="grid gap-6 grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-lg border text-card-foreground shadow-sm group hover:shadow-xl transition-all duration-300 border-border h-full flex flex-col relative hover:border-primary/20 bg-gradient-to-br from-card/50 to-card">
                    <div class="absolute z-10 flex flex-col space-y-1 top-3 left-3">
                        <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent hover:bg-primary/80 shadow-sm bg-gradient-to-l from-[#016BB6] to-[#3395DA] text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trending-up w-3 h-3 mr-1"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline><polyline points="16 7 22 7 22 13"></polyline></svg>
                            Featured
                        </div>
                    </div>
                    <div class="relative overflow-hidden flex-shrink-0 w-full h-48 rounded-t-lg group-hover:shadow-inner">
                        <img src="https://files.123freevectors.com/wp-content/original/155469-abstract-dark-grey-background-design.jpg" alt="Projects Images" class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-110" loading="lazy">
                    </div>
                    <div class="flex flex-col flex-1 min-w-0">
                        <div class="flex flex-col space-y-1.5 p-6 pb-3">
                            <div class="flex items-start justify-between">
                                <div class="flex-1 min-w-0">
                                    <h3 class="tracking-tight text-lg font-semibold leading-tight transition-colors font-heading text-foreground group-hover:text-primary">Project Name</h3>
                                    <p class="text-sm text-muted-foreground mt-1 leading-relaxed line-clamp-2">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dolorem quia natus sunt porro dignissimos! Sed soluta laboriosam, maxime ipsa magni minima modi animi inventore adipisci deleniti voluptates eos consequuntur magnam?</p>
                                </div>
                                <div class="flex items-center flex-shrink-0 ml-4 space-x-3 text-sm text-muted-foreground">
                                    <div class="flex items-center space-x-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye w-4 h-4 text-blue-500"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                        <span>1</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-6 flex flex-col flex-1 pt-0">
                            <div class="flex items-center justify-between mb-4 text-sm py-1">
                                <div class="flex items-center min-w-0 space-x-2">
                                    <div class="rounded-full bg-[#016BB6]/20 flex items-center justify-center w-6 h-6">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="w-3 h-3 text-[#016BB6]"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="12" cy="7" r="4"></circle>
                                        </svg>
                                    </div>
                                    <span class="font-medium truncate text-muted-foreground">Creator</span>
                                </div>
                                <div class="flex items-center flex-shrink-0 space-x-1 text-[#171717]">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock w-3 h-3"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                    <span class="">Oct 20, 2025</span>
                                </div>
                            </div>
                            <div class="flex space-x-2 mt-auto ">
                                <a href="#" class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 text-white hover:bg-primary/90 h-9 rounded-md px-3 flex-1 transition-all duration-200 shadow-md bg-gradient-to-r from-[#016BB6] to-[#3395DA] hover:shadow-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye w-4 h-4 mr-2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    <span class="">View Details</span>
                                    <span class="hidden">View</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="rounded-lg border text-card-foreground shadow-sm group hover:shadow-xl transition-all duration-300 border-border h-full flex flex-col relative hover:border-primary/20 bg-gradient-to-br from-card/50 to-card">
                    <div class="absolute z-10 flex flex-col space-y-1 top-3 left-3">
                        <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent hover:bg-primary/80 shadow-sm bg-gradient-to-l from-[#016BB6] to-[#3395DA] text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trending-up w-3 h-3 mr-1"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline><polyline points="16 7 22 7 22 13"></polyline></svg>
                            Featured
                        </div>
                    </div>
                    <div class="relative overflow-hidden flex-shrink-0 w-full h-48 rounded-t-lg group-hover:shadow-inner">
                        <img src="https://files.123freevectors.com/wp-content/original/155469-abstract-dark-grey-background-design.jpg" alt="Projects Images" class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-110" loading="lazy">
                    </div>
                    <div class="flex flex-col flex-1 min-w-0">
                        <div class="flex flex-col space-y-1.5 p-6 pb-3">
                            <div class="flex items-start justify-between">
                                <div class="flex-1 min-w-0">
                                    <h3 class="tracking-tight text-lg font-semibold leading-tight transition-colors font-heading text-foreground group-hover:text-primary">Project Name</h3>
                                    <p class="text-sm text-muted-foreground mt-1 leading-relaxed line-clamp-2">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dolorem quia natus sunt porro dignissimos! Sed soluta laboriosam, maxime ipsa magni minima modi animi inventore adipisci deleniti voluptates eos consequuntur magnam?</p>
                                </div>
                                <div class="flex items-center flex-shrink-0 ml-4 space-x-3 text-sm text-muted-foreground">
                                    <div class="flex items-center space-x-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye w-4 h-4 text-blue-500"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                        <span>1</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-6 flex flex-col flex-1 pt-0">
                            <div class="flex items-center justify-between mb-4 text-sm py-1">
                                <div class="flex items-center min-w-0 space-x-2">
                                    <div class="rounded-full bg-[#016BB6]/20 flex items-center justify-center w-6 h-6">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="w-3 h-3 text-[#016BB6]"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="12" cy="7" r="4"></circle>
                                        </svg>
                                    </div>
                                    <span class="font-medium truncate text-muted-foreground">Creator</span>
                                </div>
                                <div class="flex items-center flex-shrink-0 space-x-1 text-[#171717]">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock w-3 h-3"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                    <span class="">Oct 20, 2025</span>
                                </div>
                            </div>
                            <div class="flex space-x-2 mt-auto ">
                                <a href="#" class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 text-white hover:bg-primary/90 h-9 rounded-md px-3 flex-1 transition-all duration-200 shadow-md bg-gradient-to-r from-[#016BB6] to-[#3395DA] hover:shadow-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye w-4 h-4 mr-2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    <span class="">View Details</span>
                                    <span class="hidden">View</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="rounded-lg border text-card-foreground shadow-sm group hover:shadow-xl transition-all duration-300 border-border h-full flex flex-col relative hover:border-primary/20 bg-gradient-to-br from-card/50 to-card">
                    <div class="absolute z-10 flex flex-col space-y-1 top-3 left-3">
                        <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent hover:bg-primary/80 shadow-sm bg-gradient-to-l from-[#016BB6] to-[#3395DA] text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trending-up w-3 h-3 mr-1"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline><polyline points="16 7 22 7 22 13"></polyline></svg>
                            Featured
                        </div>
                    </div>
                    <div class="relative overflow-hidden flex-shrink-0 w-full h-48 rounded-t-lg group-hover:shadow-inner">
                        <img src="https://files.123freevectors.com/wp-content/original/155469-abstract-dark-grey-background-design.jpg" alt="Projects Images" class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-110" loading="lazy">
                    </div>
                    <div class="flex flex-col flex-1 min-w-0">
                        <div class="flex flex-col space-y-1.5 p-6 pb-3">
                            <div class="flex items-start justify-between">
                                <div class="flex-1 min-w-0">
                                    <h3 class="tracking-tight text-lg font-semibold leading-tight transition-colors font-heading text-foreground group-hover:text-primary">Project Name</h3>
                                    <p class="text-sm text-muted-foreground mt-1 leading-relaxed line-clamp-2">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dolorem quia natus sunt porro dignissimos! Sed soluta laboriosam, maxime ipsa magni minima modi animi inventore adipisci deleniti voluptates eos consequuntur magnam?</p>
                                </div>
                                <div class="flex items-center flex-shrink-0 ml-4 space-x-3 text-sm text-muted-foreground">
                                    <div class="flex items-center space-x-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye w-4 h-4 text-blue-500"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                        <span>1</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-6 flex flex-col flex-1 pt-0">
                            <div class="flex items-center justify-between mb-4 text-sm py-1">
                                <div class="flex items-center min-w-0 space-x-2">
                                    <div class="rounded-full bg-[#016BB6]/20 flex items-center justify-center w-6 h-6">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="w-3 h-3 text-[#016BB6]"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="12" cy="7" r="4"></circle>
                                        </svg>
                                    </div>
                                    <span class="font-medium truncate text-muted-foreground">Creator</span>
                                </div>
                                <div class="flex items-center flex-shrink-0 space-x-1 text-[#171717]">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock w-3 h-3"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                    <span class="">Oct 20, 2025</span>
                                </div>
                            </div>
                            <div class="flex space-x-2 mt-auto ">
                                <a href="#" class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 text-white hover:bg-primary/90 h-9 rounded-md px-3 flex-1 transition-all duration-200 shadow-md bg-gradient-to-r from-[#016BB6] to-[#3395DA] hover:shadow-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye w-4 h-4 mr-2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    <span class="">View Details</span>
                                    <span class="hidden">View</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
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
    
    
    <footer class="w-full bg-gray-50 border-t border-gray-200 pt-12 pb-8 px-6">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10">
            <div class="text-center md:text-left space-y-3">
                <img src="assets/logo.png" class="w-14 h-14 mx-auto md:mx-0" alt="logo">
                <h2 class="text-xl font-bold text-gray-800">Evolution IT</h2>
                <p class="text-sm text-gray-500 max-w-xs mx-auto md:mx-0">
                    Belajar • Berkembang • Menciptakan masa depan
                </p>
            </div>
            <div class="text-center md:text-left">
                <h3 class="font-bold text-lg text-gray-700 mb-3">Layanan</h3>
                <ul class="space-y-2 text-gray-600">
                    <li><a href="#" class="hover:text-black">Ingin Magang</a></li>
                    <li><a href="#" class="hover:text-black">Layanan Project</a></li>
                    <li><a href="#" class="hover:text-black">Katalog Jasa</a></li>
                </ul>
            </div>
            <div class="text-center md:text-left">
                <h3 class="font-bold text-lg text-gray-700 mb-3">Hubungi Kami</h3>
                <ul class="space-y-2 text-gray-600">
                    <li>Email: evolutionitdigital@gmail.com </li>
                    <li>Telp: +62 812-3456-7890</li>
                </ul>
    
                <div class="flex items-center justify-center md:justify-start gap-4 mt-4 text-2xl text-gray-700">
                    <a href="#" class="hover:text-black"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="hover:text-black"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>
        </div>
        <div class="mt-10 pt-6 border-t border-gray-300 text-center text-sm text-gray-500">
            © 2025 Evolution IT — All Rights Reserved.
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
        const topBar = document.getElementById("topBar");
        const wrapper = document.getElementById("topBarWrapper");

        let lastScroll = 0;
        let threshold = 120;   // jarak minimal sebelum topbar boleh disembunyikan
        let sensitivity = 10;  // jarak minimal pergerakan scroll

        wrapper.style.height = topBar.scrollHeight + "px";

        window.addEventListener("scroll", () => {
            let current = window.pageYOffset;
            let diff = current - lastScroll;

            // Scroll turun cukup jauh → sembunyikan
            if (diff > sensitivity && current > threshold) {
                topBar.classList.add("nav-hide");
                wrapper.style.height = "0px";
            }
            // Scroll naik → tampilkan lagi
            else if (diff < -sensitivity) {
                topBar.classList.remove("nav-hide");
                wrapper.style.height = topBar.scrollHeight + "px";
            }

            lastScroll = current;
        });
    </script>
</body>
</html>
