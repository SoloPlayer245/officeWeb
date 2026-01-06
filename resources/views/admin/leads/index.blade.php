@extends('layouts.dash')

@section('content')
<section id="leads_table" class="mb-12">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-3xl font-bold text-gray-800 tracking-tight">Leads</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola semua Leads yang kamu terima.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('export.bulanan', ['year' => now()->year, 'month' => now()->month]) }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-xl
                hover:bg-blue-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4v16m8-8H4"/>
                </svg>
                Export Bulanan
            </a>
</div>
    </div>

    <div class="bg-white shadow-md border border-gray-200 rounded-2xl overflow-hidden">
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50">
                    <tr class="text-gray-600 text-xs uppercase tracking-wide">
                        <th class="py-3 px-6">Nama</th>
                        <th class="py-3 px-6">Package</th>
                        <th class="py-3 px-6">Sekolah / Layanan</th>
                        <th class="py-3 px-6">Pesan</th>
                        <th class="py-3 px-6">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($leads as $lead)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-4 px-6 font-medium capitalize">
                                {{ $lead->nama }}
                            </td>

                            <td class="py-4 px-6 capitalize">
                                {{ $lead->kategori }}
                            </td>

                            <td class="py-4 px-6">
                                {{ $lead->pesan }}
                            </td>

                            <td class="py-4 px-6">
                                {{ $lead->deskripsi }}
                            </td>

                            <td class="px-6 py-4">
                                <button
                                    onclick="openStatusMenu(event, {{ $lead->id }})"
                                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold transition-all duration-300
                                    {{ $lead->status === 'diproses' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                    {{ $lead->status === 'selesai' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ !in_array($lead->status, ['diproses', 'selesai']) ? 'bg-red-100 text-red-700' : '' }}"
                                >
                                    {{ ucfirst($lead->status) }}
                                    <svg class="w-3 h-3 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-gray-500">
                                Belum ada Leads
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="md:hidden divide-y">
            @forelse($leads as $lead)
                <div class="p-4 space-y-3">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="font-semibold text-gray-900 capitalize">
                                {{ $lead->nama }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ $lead->kategori }}
                            </p>
                        </div>

                        <button
                            onclick="openStatusMenu(event, {{ $lead->id }})"
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold
                            @if($lead->status === 'diproses') bg-yellow-100 text-yellow-700
                            @elseif($lead->status === 'selesai') bg-green-100 text-green-700
                            @else bg-red-100 text-red-700 @endif">

                            <span class="status-text">{{ ucfirst($lead->status) }}</span>

                            <svg class="w-3 h-3 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </div>

                    <div class="text-sm">
                        <p class="text-xs text-gray-400">Sekolah / Layanan</p>
                        <p class="text-gray-700">{{ $lead->pesan }}</p>
                    </div>

                    <div class="text-sm">
                        <p class="text-xs text-gray-400">Pesan</p>
                        <p class="text-gray-700">{{ $lead->deskripsi }}</p>
                    </div>
                </div>
            @empty
                <div class="py-12 text-center text-gray-500">
                    Belum ada Leads
                </div>
            @endforelse
        </div>
    </div>
    @if ($leads->hasPages())
    <div class="mt-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <p class="text-sm text-gray-500">
            Menampilkan
            <span class="font-medium text-gray-800">{{ $leads->firstItem() }}</span>
            –
            <span class="font-medium text-gray-800">{{ $leads->lastItem() }}</span>
            dari
            <span class="font-medium text-gray-800">{{ $leads->total() }}</span>
            data
        </p>

        <nav class="flex items-center gap-1">
            @if ($leads->onFirstPage())
                <span class="px-3 py-2 rounded-xl text-gray-400 bg-gray-100">‹</span>
            @else
                <a href="{{ $leads->previousPageUrl() }}"
                    class="px-3 py-2 rounded-xl bg-white border hover:bg-gray-50">‹</a>
            @endif

            @for ($i = 1; $i <= $leads->lastPage(); $i++)
                @if ($i == $leads->currentPage())
                    <span class="px-3 py-2 rounded-xl bg-gray-900 text-white font-semibold">
                        {{ $i }}
                    </span>
                @else
                    <a href="{{ $leads->url($i) }}"
                        class="px-3 py-2 rounded-xl bg-white border hover:bg-gray-50">
                        {{ $i }}
                    </a>
                @endif
            @endfor

            @if ($leads->hasMorePages())
                <a href="{{ $leads->nextPageUrl() }}"
                    class="px-3 py-2 rounded-xl bg-white border hover:bg-gray-50">›</a>
            @else
                <span class="px-3 py-2 rounded-xl text-gray-400 bg-gray-100">›</span>
            @endif
        </nav>
    </div>
    @endif

    <div id="status-portal"
        class="fixed z-[9999] hidden w-40 rounded-xl bg-white border shadow-lg
        transition-all duration-200 origin-top scale-95 opacity-0">
        <button onclick="setStatus('diproses')"
            class="flex w-full items-center gap-2 px-4 py-2 text-sm text-yellow-700 hover:bg-yellow-50">
            <span class="w-2 h-2 bg-yellow-400 rounded-full"></span> Diproses
        </button>

        <button onclick="setStatus('selesai')"
            class="flex w-full items-center gap-2 px-4 py-2 text-sm text-green-700 hover:bg-green-50">
            <span class="w-2 h-2 bg-green-500 rounded-full"></span> Selesai
        </button>
    </div>

</section>

<script>
    let activeLeadId = null;
    let activeButton = null;

    const portal = document.getElementById('status-portal');

    function openStatusMenu(event, leadId) {
        event.stopPropagation();

        activeLeadId = leadId;
        activeButton = event.currentTarget; // 🔥 INI KUNCI

        const rect = activeButton.getBoundingClientRect();
        portal.style.top = `${rect.bottom + 8}px`;
        portal.style.left = `${rect.left}px`;

        portal.classList.remove('hidden');
        requestAnimationFrame(() => {
            portal.classList.remove('scale-95','opacity-0');
            portal.classList.add('scale-100','opacity-100');
        });
    }

    function setStatus(status) {
        fetch(`/leads/${activeLeadId}/status`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ status })
        })
        .then(res => {
            if (!res.ok) throw new Error('Gagal update');
            return res.json();
        })
        .then(() => {
            updateButton(activeButton, status);
            closePortal();
        })
        .catch(err => console.error(err));
    }

    function updateButton(btn, status) {
        // reset warna
        btn.classList.remove(
            'bg-yellow-100','text-yellow-700',
            'bg-green-100','text-green-700',
            'bg-red-100','text-red-700'
        );

        if (status === 'diproses') {
            btn.classList.add('bg-yellow-100','text-yellow-700');
        } else if (status === 'selesai') {
            btn.classList.add('bg-green-100','text-green-700');
        } else {
            btn.classList.add('bg-red-100','text-red-700');
        }

        // 🔥 UPDATE TEXT (PALING AMAN)
        for (let node of btn.childNodes) {
            if (node.nodeType === Node.TEXT_NODE && node.textContent.trim() !== '') {
                node.textContent = ' ' + capitalize(status) + ' ';
                break;
            }

            if (node.nodeType === Node.ELEMENT_NODE && node.tagName === 'SPAN') {
                node.textContent = capitalize(status);
                break;
            }
        }

        // animasi
        btn.classList.add('status-flash');
        setTimeout(() => btn.classList.remove('status-flash'), 400);
    }

    function capitalize(text) {
        return text.charAt(0).toUpperCase() + text.slice(1);
    }

    function closePortal() {
        portal.classList.add('scale-95','opacity-0');
        setTimeout(() => portal.classList.add('hidden'), 150);
    }

    document.addEventListener('click', closePortal);
</script>
@endsection