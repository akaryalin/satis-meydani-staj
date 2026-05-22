<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finans ve Raporlar - SatışMeydanı Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .premium-shadow { box-shadow: 0 4px 20px rgba(0,0,0,0.03); }
        .stat-shadow { box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .gradient-text { background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        /* Özel Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-[#f4f7fb] font-sans text-gray-800">

<div class="flex h-screen overflow-hidden">
    @include('layouts.admin-sidebar')

    <div class="flex-1 flex flex-col overflow-y-auto">
        <header class="bg-white shadow-sm p-5 flex justify-between items-center border-b border-gray-100 sticky top-0 z-10">
            <div class="flex items-center gap-3">
                <div class="bg-blue-50 text-blue-600 p-2 rounded-lg"><i class="fas fa-chart-pie text-xl"></i></div>
                <h2 class="text-2xl font-black text-gray-800 tracking-tight">Finans Merkezi</h2>
            </div>
            <div class="flex items-center gap-4">
                <button onclick="showToast('Raporlama modülü çok yakında aktif edilecek!', 'info')" class="bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 px-4 py-2 rounded-lg font-bold text-sm transition flex items-center gap-2 shadow-sm">
    <i class="fas fa-file-export text-blue-500"></i> Rapor İndir
</button>
                <div class="text-sm font-semibold text-gray-500 bg-gray-50 px-4 py-2 rounded-full border border-gray-200">
                    Yetkili: <span class="text-[#1d2a5b] ml-1">{{ auth()->user()->name ?? 'Yönetici' }}</span>
                </div>
            </div>
        </header>

        <main class="p-8">
            
            {{-- 🚀 YENİ: En Üst Özet Kartları (Patron Görünümü) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                
                {{-- Kutu 1: Toplam Kasa --}}
                <div class="bg-gradient-to-br from-emerald-500 to-green-600 rounded-2xl stat-shadow p-6 text-white relative overflow-hidden group">
                    <div class="absolute -right-4 -bottom-4 opacity-10 group-hover:scale-110 transition-transform duration-500">
                        <i class="fas fa-vault text-9xl"></i>
                    </div>
                    <p class="text-emerald-100 font-bold uppercase tracking-wider text-sm mb-1">Toplam Kasa Hacmi</p>
                    <h3 class="text-4xl font-black mb-2">{{ number_format($totalRevenue ?? 0, 0, ',', '.') }} ₺</h3>
                    <p class="text-sm text-emerald-50"><i class="fas fa-arrow-up mr-1"></i> Tüm zamanların net geliri</p>
                </div>

                {{-- Kutu 2: Mağaza Gelirleri --}}
                <div class="bg-white rounded-2xl stat-shadow p-6 relative overflow-hidden border border-gray-100">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-400 font-bold uppercase tracking-wider text-sm mb-1">Kurumsal Mağazalar</p>
                            <h3 class="text-3xl font-black text-gray-800">{{ number_format($corporateRevenue ?? 0, 0, ',', '.') }} ₺</h3>
                        </div>
                        <div class="bg-indigo-50 text-indigo-500 p-3 rounded-xl"><i class="fas fa-store text-xl"></i></div>
                    </div>
                    <div class="mt-4 flex items-center gap-2 text-sm">
                        <span class="bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded font-bold">{{ $activeCorporateCount ?? 0 }}</span>
                        <span class="text-gray-500 font-medium">Aktif abone mağaza</span>
                    </div>
                </div>

                {{-- Kutu 3: Doping Gelirleri --}}
                <div class="bg-white rounded-2xl stat-shadow p-6 relative overflow-hidden border border-gray-100">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-400 font-bold uppercase tracking-wider text-sm mb-1">Vitrin & Doping</p>
                            <h3 class="text-3xl font-black text-gray-800">{{ number_format($dopingRevenue ?? 0, 0, ',', '.') }} ₺</h3>
                        </div>
                        <div class="bg-amber-50 text-amber-500 p-3 rounded-xl"><i class="fas fa-rocket text-xl"></i></div>
                    </div>
                    <div class="mt-4 text-sm text-gray-500 font-medium">
                        Tekil ilan öne çıkarma gelirleri.
                    </div>
                </div>
            </div>

            {{-- Orta Kısım: Grafikler --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                
                {{-- Grafık 1: Dağılım --}}
                <div class="bg-white border border-gray-100 rounded-2xl premium-shadow p-6 relative overflow-hidden">
                    <div class="flex justify-between items-center border-b border-gray-50 pb-4 mb-6">
                         <h3 class="font-black text-gray-800 text-lg flex items-center gap-2 uppercase tracking-wider">
                             <i class="fas fa-chart-pie text-blue-500"></i> Ağ Dağılımı
                         </h3>
                    </div>
                    <div class="relative w-full h-64 flex justify-center">
                        <canvas id="userDistributionChart"></canvas>
                    </div>
                </div>

                {{-- Grafık 2: Gelır Karsilastirma --}}
                <div class="bg-white border border-gray-100 rounded-2xl premium-shadow p-6 relative overflow-hidden">
                    <div class="flex justify-between items-center border-b border-gray-50 pb-4 mb-6">
                        <h3 class="font-black text-gray-800 text-lg flex items-center gap-2 uppercase tracking-wider">
                            <i class="fas fa-chart-bar text-indigo-500"></i> Gelir Kaynakları
                        </h3>
                    </div>
                    <div class="relative w-full h-64">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>

            </div>

            {{-- Alt Kısım: Son İşlemler Tablosu --}}
            <div class="bg-white border border-gray-100 rounded-2xl premium-shadow overflow-hidden mb-10">
                <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                    <div>
                        <h3 class="font-black text-gray-800 text-xl flex items-center gap-3 tracking-tight">
                            <i class="fas fa-stream text-emerald-500"></i> Son Başarılı İşlemler
                        </h3>
                        <p class="text-sm text-gray-500 mt-1 font-medium ml-8">Sistemden geçen güncel para akışı dökümü.</p>
                    </div>
                    <span class="bg-emerald-100 text-emerald-700 font-bold text-xs px-3 py-1.5 rounded-full uppercase tracking-wider shadow-sm border border-emerald-200">
                        <i class="fas fa-circle text-[8px] animate-pulse mr-1"></i> Sistem Aktif
                    </span>
                </div>

                @if(isset($recentTransactions) && $recentTransactions->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse whitespace-nowrap">
                            <thead>
                                <tr class="bg-white text-gray-400 text-[11px] uppercase tracking-widest border-b border-gray-100">
                                    <th class="py-4 px-6 font-bold">Referans / İyzico Token</th>
                                    <th class="py-4 px-6 font-bold">Ödeyen Müşteri</th>
                                    <th class="py-4 px-6 font-bold text-center">İşlem Kapsamı</th>
                                    <th class="py-4 px-6 font-bold text-center">İlan Numarası</th>
                                    <th class="py-4 px-6 font-bold text-right">Tarih</th>
                                    <th class="py-4 px-6 font-black text-right text-gray-800 text-sm">Net Tutar</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm divide-y divide-gray-50">
                                @foreach($recentTransactions as $transaction)
                                    <tr class="hover:bg-gray-50/80 transition duration-150 ease-in-out group">
                                        <td class="py-4 px-6">
                                            <div class="flex items-center gap-2">
                                                <i class="fas fa-file-invoice text-gray-300 group-hover:text-blue-400 transition"></i>
                                                <span class="text-gray-600 font-mono text-xs">{{ $transaction->iyzico_token }}</span>
                                            </div>
                                        </td>
                                        <td class="py-4 px-6">
                                            <div class="font-bold text-gray-800">{{ $transaction->user_name }}</div>
                                            <div class="text-xs text-gray-500">{{ $transaction->email }}</div>
                                        </td>
                                        <td class="py-4 px-6 text-center">
                                            @if($transaction->payment_type == 'doping')
                                                <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-600 font-bold px-3 py-1.5 rounded-md text-xs border border-amber-100">
                                                    <i class="fas fa-rocket"></i> Doping
                                                </span>
                                            @elseif($transaction->payment_type == 'subscription')
                                                <span class="inline-flex items-center gap-1.5 bg-indigo-50 text-indigo-600 font-bold px-3 py-1.5 rounded-md text-xs border border-indigo-100">
                                                    <i class="fas fa-crown"></i> Kurumsal Mağaza
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 bg-gray-50 text-gray-600 font-bold px-3 py-1.5 rounded-md text-xs border border-gray-200">
                                                    {{ strtoupper($transaction->payment_type) }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-6 text-center">
                                            @if($transaction->ad_id)
                                                <a href="#" class="text-blue-500 hover:text-blue-700 font-bold text-xs bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-md transition border border-blue-100">
                                                    #{{ $transaction->ad_id }} İncele
                                                </a>
                                            @else
                                                <span class="text-gray-300 font-bold">-</span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-6 text-right">
                                            <div class="font-bold text-gray-600">{{ \Carbon\Carbon::parse($transaction->created_at)->format('d.m.Y') }}</div>
                                            <div class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($transaction->created_at)->format('H:i') }}</div>
                                        </td>
                                        <td class="py-4 px-6 text-right">
                                            <span class="font-black text-emerald-600 text-lg tabular-nums">
                                                +{{ number_format($transaction->amount, 2, ',', '.') }} <span class="text-sm font-bold text-emerald-500">₺</span>
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-16 text-gray-400">
                        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gray-50 mb-4">
                            <i class="fas fa-file-invoice-dollar text-3xl text-gray-300"></i>
                        </div>
                        <h4 class="text-lg font-bold text-gray-500 mb-1">Kayıt Bulunamadı</h4>
                        <p class="text-sm">Henüz sisteme yansıyan başarılı bir işlem gözükmüyor.</p>
                    </div>
                @endif
            </div>

        </main>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        const dopingRev = parseFloat("{{ $dopingRevenue ?? 0 }}");
        const corpRev = parseFloat("{{ $corporateRevenue ?? 0 }}");
        const indivCount = parseInt("{{ $individualCount ?? 0 }}");
        const activeCorpCount = parseInt("{{ $activeCorporateCount ?? 0 }}");
        const pendingCorpCount = parseInt("{{ $pendingCorporateCount ?? 0 }}");

        // 1. BAR CHART - Gelir Kaynakları
        const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
        new Chart(ctxRevenue, {
            type: 'bar',
            data: {
                labels: ['Vitrin Doping', 'Kurumsal Abonelik'],
                datasets: [{
                    label: 'Gelir (TL)',
                    data: [dopingRev, corpRev],
                    backgroundColor: [
                        'rgba(245, 158, 11, 0.9)', 
                        'rgba(79, 70, 229, 0.9)'   
                    ],
                    borderRadius: 8,
                    barThickness: 45
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.04)', drawBorder: false },
                        ticks: { font: { family: "'Inter', sans-serif", weight: '600' } }
                    },
                    x: {
                        grid: { display: false, drawBorder: false },
                        ticks: { font: { family: "'Inter', sans-serif", weight: 'bold' } }
                    }
                }
            }
        });

        // 2. DOUGHNUT CHART - Ağ Dağılımı
        const ctxUser = document.getElementById('userDistributionChart').getContext('2d');
        new Chart(ctxUser, {
            type: 'doughnut',
            data: {
                labels: ['Bireysel', 'Aktif Mağaza', 'Pasif Mağaza'],
                datasets: [{
                    data: [indivCount, activeCorpCount, pendingCorpCount],
                    backgroundColor: ['#94a3b8', '#4f46e5', '#f43f5e'],
                    borderWidth: 0,
                    hoverOffset: 5
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false,
                cutout: '75%',
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { usePointStyle: true, padding: 20, font: { family: "'Inter', sans-serif", weight: 'bold' } }
                    }
                }
            }
        });
    });
</script>
</body>
</html>