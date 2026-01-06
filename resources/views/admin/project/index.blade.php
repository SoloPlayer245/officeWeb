@extends('layouts.dash')
@section('content')
    <section id="jasa" class="mb-12">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 tracking-tight">Project</h2>
                <p class="text-sm text-gray-500 mt-1">Kelola semua project yang kamu tawarkan.</p>
            </div>

            <a href="{{ route('ProjectAdd') }}"
                class="px-4 py-2 bg-indigo-600 text-white rounded-xl shadow-md hover:bg-indigo-700 transition text-sm font-medium flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Project
            </a>
        </div>
        <div class="bg-white shadow-md hover:shadow-xl transition border border-gray-200 rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="text-gray-600 text-xs uppercase tracking-wide">
                            <th class="py-3 px-6">nama project</th>
                            <th class="py-3 px-6">deskripsi</th>
                            <th class="py-3 px-6">tipe project</th>
                            <th class="py-3 px-6">link project</th>
                            <th class="py-3 px-6">image project</th>
                            <th class="py-3 px-6">tech</th>
                            <th class="py-3 px-6">view</th>
                            <th class="py-3 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        @forelse($project as $projects)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-4 px-6 font-medium text-gray-900">{{ $projects->nama_project }}</td>

                                <td class="py-4 px-6 text-gray-500">
                                    {{ Str::limit($projects->deskripsi, 20) }}
                                </td>

                                
                                <td class="py-4 px-6 font-semibold text-gray-800">
                                    {{$projects->tipe_project}}
                                </td>

                                
                                <td class="py-4 px-6 font-semibold text-gray-800">
                                    {{Str::limit($projects->link_project , 20)}}
                                </td>
                                
                                <td class="py-4 px-6">
                                    <img src="{{ asset('storage/' . $projects->image_project) }}" alt=""
                                    class="h-14 w-20 rounded-lg shadow object-cover border"/>
                                </td>

                                 <td class="py-4 px-6 font-semibold text-gray-800">
                                    <ul class="flex-1 text-gray-700 mb-6 space-y-2 text-left">
                                        @php
                                            $techList = is_string($projects->tech) ? json_decode($projects->tech, true) : $projects->tech;
                                        @endphp
                                        @foreach($techList as $tech)
                                            <li>✔ {{ $tech }}</li>
                                        @endforeach
                                    </ul>
                                </td>

                                <td class="py-4 px-6 font-semibold text-gray-800">
                                   {{$projects->view}}
                                </td>

                                <td class="py-4 px-6 space-x-2">
                                    <div class="flex justify-center gap-3">
                                        <a href="{{ route('ProjectEdit', $projects->id) }}"
                                            class="group flex items-center gap-2 px-3 py-1.5 rounded-xl text-xs font-medium
                                                bg-indigo-50 text-indigo-600
                                                hover:bg-indigo-600 hover:text-white
                                                transition-all duration-300">
                                            <svg class="w-4 h-4 group-hover:scale-110 transition" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15.232 5.232l3.536 3.536M9 11l6.232-6.232a2.5 2.5 0 013.536 3.536L12.536 14.536A2.5 2.5 0 0110.768 15H9v-1.768A2.5 2.5 0 019.768 11z"/>
                                            </svg>
                                            Edit
                                        </a>
                                        <form action="{{ route('Project.destroy', $projects->id) }}"
                                            method="POST" class="deleteForm">
                                            @csrf
                                            @method('DELETE')

                                            <button type="button"
                                                class="deleteBtn group flex items-center gap-2 px-3 py-1.5 rounded-xl text-xs font-medium
                                                    bg-red-50 text-red-600
                                                    hover:bg-red-600 hover:text-white
                                                    transition-all duration-300">
                                                <svg class="w-4 h-4 group-hover:rotate-12 transition" fill="none" stroke="currentColor" stroke-width="2"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0H7m3-3h4a1 1 0 011 1v1H9V5a1 1 0 011-1z"/>
                                                </svg>
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-12">
                                    <div class="flex flex-col items-center justify-center text-center text-gray-500">
                                        <img src="https://cdn.pixabay.com/animation/2024/03/24/04/03/04-03-17-298__340.png" alt="Data kosong" 
                                            class="w-32 h-32 object-contain opacity-80 mb-4" />

                                        <h3 class="text-lg font-semibold text-gray-700">Belum Ada Data project</h3>
                                        <p class="text-sm text-gray-500 max-w-sm mt-1">
                                            Tambahkan project baru untuk mulai mengelola layananmu.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
