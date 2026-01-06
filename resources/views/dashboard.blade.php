@extends('layouts.dash')
@section('content')
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    .status-flash {
        animation: flash 0.4s ease;
    }

    @keyframes flash {
        0% { transform: scale(1); }
        50% { transform: scale(1.08); }
        100% { transform: scale(1); }
    }
</style>
<main class="flex-1 ">
    <!-- HEADER -->
    <div class="flex justify-center items-center mb-8">
        <h1 class="text-2xl font-semibold">Overview</h1>
    </div>

    <!-- METRIC CARDS -->
    <div class="grid md:grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

        <div class="bg-white/80 p-6 rounded-xl shadow">
            <p class="text-sm text-gray-500">Total visitor</p>
            <h3 id="totalVisitor" class="text-3xl font-semibold mt-2">{{ $totalVisitor }}</h3>
        </div>

        <div class="bg-white/80 p-6 rounded-xl shadow">
            <p class="text-sm text-gray-500">Visitor (Last 30 minute)</p>
            <h3 class="text-3xl font-semibold mt-2">{{ $liveVisitor }}</h3>
        </div>
    </div>

    <!-- CHARTS -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Revenue Chart -->
        <div class="bg-white/80 p-4 sm:p-6 rounded-xl shadow lg:col-span-2 w-full">
            <h2 class="text-base sm:text-lg font-semibold mb-4">Total Visitor</h2>

            <!-- Responsive Wrapper -->
            <div class="relative w-full h-[220px] sm:h-[260px] md:h-[320px]">
                <canvas id="visitorChart"></canvas>
            </div>
        </div>


        <!-- Traffic Chart -->
        <div class="bg-white/80 p-4 sm:p-6 rounded-xl shadow w-full">
            <h2 class="text-base sm:text-lg font-semibold mb-4">Content</h2>

            <!-- Responsive Wrapper -->
            <div class="relative w-full h-[220px] sm:h-[260px] md:h-[300px]">
                <canvas id="trafficChart"></canvas>
            </div>
        </div>
    </div>

    <!-- TABLES -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6 grid-reverse">

        <!-- Recent Leads -->
        <div class="bg-white/80 rounded-2xl shadow-sm border border-gray-100 lg:col-span-2 order-2 lg:order-1">
            <div class="flex items-center justify-between px-6 py-4 border-b">
                <h2 class="text-lg font-semibold text-gray-800">Recent Leads</h2>
                <span class="text-sm text-gray-400">Last update</span>
            </div>

            <div class="overflow-x-auto max-h-72">
                <table class="w-full text-sm">
                    <thead class="sticky top-0 bg-gray-50 z-10">
                        <tr class="text-gray-500 uppercase text-xs tracking-wide border-b">
                            <th class="py-3 px-4 text-left">Nama</th>
                            <th class="py-3 px-4 text-left">Package</th>
                            <th class="py-3 px-4 text-left">Sekolah / Layanan</th>
                            <th class="py-3 px-4 text-left">Pesan</th>
                            <th class="py-3 px-4 text-left">Tanggal</th>
                            <th class="py-3 px-4 text-left">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        @forelse($leads as $lead)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 font-medium capitalize">{{ $lead->nama }}</td>
                                <td class="px-4 py-3 capitalize text-gray-600">{{ $lead->kategori }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $lead->pesan }}</td>
                                <td class="px-4 py-3 text-gray-500 truncate max-w-xs">
                                    {{ $lead->deskripsi }}
                                </td>
                                <td class="px-4 py-3 text-gray-500 truncate max-w-xs">
                                    {{ $lead->created_at->format('d M Y') }}

                                </td>
                                <td class="px-4 py-3">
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
                                <td colspan="5" class="px-4 py-6 text-center text-gray-400">
                                    No leads available
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 🔥 STATUS DROPDOWN PORTAL (WAJIB DI LUAR TABLE) -->
        <div id="status-portal"
            class="fixed z-[9999] hidden w-40 rounded-xl bg-white/80 border border-gray-100 shadow-lg
            transition-all duration-200 ease-out origin-top scale-95 opacity-0">
            <button onclick="setStatus('diproses')"
                class="flex w-full items-center gap-2 px-4 py-2 text-sm text-yellow-700 hover:bg-yellow-50">
                <span class="w-2 h-2 bg-yellow-400 rounded-full"></span>
                Diproses
            </button>

            <button onclick="setStatus('selesai')"
                class="flex w-full items-center gap-2 px-4 py-2 text-sm text-green-700 hover:bg-green-50">
                <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                Selesai
            </button>
        </div>

        <!-- Recent Transactions -->
        <div class="bg-white/80 p-4 sm:p-6 rounded-xl shadow w-full order-1 lg:order-2">
            <h2 class="text-base sm:text-lg font-semibold mb-4">Most Click Element</h2>

            <!-- Responsive Wrapper -->
            <div class="relative w-full h-[220px] sm:h-[260px] md:h-[300px]">
                <canvas id="clickChart"></canvas>
            </div>
        </div>
    </div>
</main>

<!-- CHART SCRIPT -->
<script>
    let activeLeadId = null;
    const portal = document.getElementById('status-portal');

    function openStatusMenu(event, leadId) {
        event.stopPropagation();
        activeLeadId = leadId;

        const rect = event.target.closest('button').getBoundingClientRect();

        portal.style.top = `${rect.top - portal.offsetHeight - 8}px`;
        portal.style.left = `${rect.left}px`;

        portal.classList.remove('hidden');
        requestAnimationFrame(() => {
            portal.classList.remove('scale-95', 'opacity-0');
            portal.classList.add('scale-100', 'opacity-100');
        });
    }

    function setStatus(status) {
        fetch(`/leads/${activeLeadId}/status`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ status })
        })
        .then(res => res.json())
        .then(() => {
            updateStatusUI(activeLeadId, status);
            closePortal();
        });
    }

    function updateStatusUI(id, status) {
        const btn = document.querySelector(
            `button[onclick="openStatusMenu(event, ${id})"]`
        );

        btn.className =
            'inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold transition-all duration-300';

        if (status === 'diproses') {
            btn.classList.add('bg-yellow-100', 'text-yellow-700');
        } else if (status === 'selesai') {
            btn.classList.add('bg-green-100', 'text-green-700');
        } else {
            btn.classList.add('bg-red-100', 'text-red-700');
        }

        btn.childNodes[0].textContent = status.charAt(0).toUpperCase() + status.slice(1);
        btn.classList.add('status-flash');
        setTimeout(() => btn.classList.remove('status-flash'), 400);
    }

    function closePortal() {
        portal.classList.add('scale-95', 'opacity-0');
        setTimeout(() => portal.classList.add('hidden'), 150);
    }

    document.addEventListener('click', closePortal);

    // Visitor Line Chart
    const labels = @json($hourLabels);
    const hourlyValues = @json($hourlyData);

    new Chart(document.getElementById('visitorChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Pengunjung per Jam',
                data: hourlyValues,
                borderWidth: 2,
                borderColor: 'rgba(75, 192, 192, 0.9)',
                backgroundColor: 'rgba(75, 192, 192, 0.3)',
                tension: 0.35,
                fill: true,
                pointRadius: 3,
                pointHoverRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // 🔥 WAJIB
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            }
        }
    });

    // Traffic Doughnut Chart
    const labelsA = ['Pelatihan', 'Paket Jasa', 'Project'];
    const dataValues = [
        {{ $jumlahPelatihan ?? 0 }},
        {{ $jumlahJasa ?? 0 }},
        {{ $jumlahProject ?? 0 }}
    ];

    new Chart(document.getElementById('trafficChart'), {
        type: 'doughnut',
        data: {
            labels: labelsA,
            datasets: [{
                data: dataValues,
                backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56'],
                borderWidth: 1,
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // 🔥 KUNCI RESPONSIVE
            cutout: '65%', // bikin modern
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 16,
                        boxWidth: 14
                    }
                }
            }
        }
    });

    document.addEventListener("DOMContentLoaded", async () => {

        // 1. Fetch data dari API
        const response = await fetch('/api/click-log/top');
        const json = await response.json();

        // 2. Siapkan labels & dataValues
        const labels = json.map(item => item.button_key);
        const dataValues = json.map(item => item.total_clicks);

        // 3. Render Chart
        new Chart(document.getElementById('clickChart'), {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: dataValues,
                    backgroundColor: [
                        '#FF6384',
                        '#36A2EB',
                        '#FFCE56',
                        '#9966FF',
                        '#4BC0C0'
                    ],
                    borderWidth: 1,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false, // 🔥 KUNCI
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 14,
                            boxWidth: 14
                        }
                    }
                }
            }
        });
    });

    // realtime update
    setInterval(() => {
        fetch('/dashboard/total-visitor')
            .then(res => res.json())
            .then(data => {
                document.getElementById('totalVisitor').innerText = data.total;
            });
    }, 5000);
</script>
@endsection