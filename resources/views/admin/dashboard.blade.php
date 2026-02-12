@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
        <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
            <i class="fas fa-file-pdf mr-2"></i>
            Generate Report
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Earnings Monthly -->
        <div class="bg-white rounded-lg shadow-sm border-l-4 border-blue-500">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-600 uppercase">Earnings (Monthly)</p>
                        <p class="text-2xl font-bold text-gray-900 mt-2">Rp {{ number_format($stats['month_income'], 0, ',', '.') }}</p>
                    </div>
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <i class="fas fa-calendar text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Earnings Annual -->
        <div class="bg-white rounded-lg shadow-sm border-l-4 border-green-500">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-600 uppercase">Earnings (Annual)</p>
                        <p class="text-2xl font-bold text-gray-900 mt-2">Rp {{ number_format($stats['month_income'] * 12, 0, ',', '.') }}</p>
                    </div>
                    <div class="p-3 bg-green-100 rounded-lg">
                        <i class="fas fa-dollar-sign text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tasks -->
        <div class="bg-white rounded-lg shadow-sm border-l-4 border-cyan-500">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-xs font-semibold text-gray-600 uppercase">Tasks</p>
                        <div class="mt-2">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-2xl font-bold text-gray-900">{{ round(($stats['today_transactions'] / max($stats['total_students'], 1)) * 100) }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-cyan-600 h-2 rounded-full" style="width: {{ min(($stats['today_transactions'] / max($stats['total_students'], 1)) * 100, 100) }}%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="p-3 bg-cyan-100 rounded-lg ml-4">
                        <i class="fas fa-tasks text-cyan-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Requests -->
        <div class="bg-white rounded-lg shadow-sm border-l-4 border-yellow-500">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-600 uppercase">Pending Requests</p>
                        <p class="text-2xl font-bold text-gray-900 mt-2">{{ $stats['total_students'] - $stats['today_transactions'] }}</p>
                    </div>
                    <div class="p-3 bg-yellow-100 rounded-lg">
                        <i class="fas fa-comments text-yellow-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Earnings Overview -->
        <div class="bg-white rounded-lg shadow-sm">
            <div class="p-6 border-b flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Earnings Overview</h3>
                <button class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
            </div>
            <div class="p-6">
                <canvas id="earningsChart" height="100"></canvas>
            </div>
        </div>

        <!-- Revenue Sources -->
        <div class="bg-white rounded-lg shadow-sm">
            <div class="p-6 border-b flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Revenue Sources</h3>
                <button class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
            </div>
            <div class="p-6">
                <canvas id="revenueChart" height="100"></canvas>
            </div>
        </div>
    </div>

    <!-- Bottom Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Transactions -->
        <div class="bg-white rounded-lg shadow-sm">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Transaksi Terbaru</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($recentTransactions->take(5) as $transaction)
                    <div class="flex items-center justify-between py-3 border-b last:border-0">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-money-bill-wave text-blue-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $transaction->student->name }}</p>
                                <p class="text-xs text-gray-500">{{ $transaction->paymentType->name }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-gray-900">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-500">{{ $transaction->payment_date->format('d/m/Y') }}</p>
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-gray-500 text-center py-8">Tidak ada transaksi</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="bg-white rounded-lg shadow-sm">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Statistik Cepat</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fas fa-users text-blue-600 mr-3"></i>
                            <span class="text-sm text-gray-700">Total Siswa</span>
                        </div>
                        <span class="text-sm font-semibold text-gray-900">{{ number_format($stats['total_students']) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fas fa-file-invoice text-green-600 mr-3"></i>
                            <span class="text-sm text-gray-700">Transaksi Hari Ini</span>
                        </div>
                        <span class="text-sm font-semibold text-gray-900">{{ number_format($stats['today_transactions']) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fas fa-money-bill-wave text-yellow-600 mr-3"></i>
                            <span class="text-sm text-gray-700">Pemasukan Hari Ini</span>
                        </div>
                        <span class="text-sm font-semibold text-gray-900">Rp {{ number_format($stats['today_income'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fas fa-calendar-alt text-purple-600 mr-3"></i>
                            <span class="text-sm text-gray-700">Tahun Ajaran Aktif</span>
                        </div>
                        <span class="text-sm font-semibold text-gray-900">{{ $activeYear->year ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Earnings Overview Chart
    const earningsCtx = document.getElementById('earningsChart');
    if (earningsCtx) {
        new Chart(earningsCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Earnings',
                    data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, {{ $stats['month_income'] }}],
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    // Revenue Sources Chart
    const revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        new Chart(revenueCtx, {
            type: 'doughnut',
            data: {
                labels: ['Syahriyah', 'Uang Gedung', 'Lainnya'],
                datasets: [{
                    data: [60, 30, 10],
                    backgroundColor: [
                        'rgb(59, 130, 246)',
                        'rgb(34, 197, 94)',
                        'rgb(20, 184, 166)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
</script>
@endsection
