@extends('layouts.app')

@section('title', 'Dashboard Pimpinan')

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
        <!-- Total Students -->
        <div class="bg-white rounded-lg shadow-sm border-l-4 border-blue-500">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-600 uppercase">Total Siswa</p>
                        <p class="text-2xl font-bold text-gray-900 mt-2">{{ number_format($stats['total_students']) }}</p>
                    </div>
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <i class="fas fa-users text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Month Income -->
        <div class="bg-white rounded-lg shadow-sm border-l-4 border-green-500">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-600 uppercase">Pemasukan Bulan Ini</p>
                        <p class="text-2xl font-bold text-gray-900 mt-2">Rp {{ number_format($stats['month_income'], 0, ',', '.') }}</p>
                    </div>
                    <div class="p-3 bg-green-100 rounded-lg">
                        <i class="fas fa-calendar text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Year Income -->
        <div class="bg-white rounded-lg shadow-sm border-l-4 border-purple-500">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-600 uppercase">Pemasukan Tahun Ini</p>
                        <p class="text-2xl font-bold text-gray-900 mt-2">Rp {{ number_format($stats['year_income'], 0, ',', '.') }}</p>
                    </div>
                    <div class="p-3 bg-purple-100 rounded-lg">
                        <i class="fas fa-dollar-sign text-purple-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Outstanding -->
        <div class="bg-white rounded-lg shadow-sm border-l-4 border-yellow-500">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-600 uppercase">Tunggakan</p>
                        <p class="text-2xl font-bold text-gray-900 mt-2">Rp {{ number_format($stats['outstanding'], 0, ',', '.') }}</p>
                    </div>
                    <div class="p-3 bg-yellow-100 rounded-lg">
                        <i class="fas fa-exclamation-triangle text-yellow-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Monthly Income Chart -->
        <div class="bg-white rounded-lg shadow-sm">
            <div class="p-6 border-b flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Pemasukan Bulanan</h3>
                <button class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
            </div>
            <div class="p-6">
                <canvas id="monthlyIncomeChart" height="100"></canvas>
            </div>
        </div>

        <!-- Summary Card -->
        <div class="bg-white rounded-lg shadow-sm">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Ringkasan</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between py-3 border-b">
                        <div class="flex items-center">
                            <i class="fas fa-calendar-check text-blue-600 mr-3"></i>
                            <span class="text-sm text-gray-700">Tahun Ajaran Aktif</span>
                        </div>
                        <span class="text-sm font-semibold text-gray-900">{{ $activeYear->year ?? '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-3 border-b">
                        <div class="flex items-center">
                            <i class="fas fa-users text-green-600 mr-3"></i>
                            <span class="text-sm text-gray-700">Total Siswa</span>
                        </div>
                        <span class="text-sm font-semibold text-gray-900">{{ number_format($stats['total_students']) }}</span>
                    </div>
                    <div class="flex items-center justify-between py-3 border-b">
                        <div class="flex items-center">
                            <i class="fas fa-money-bill-wave text-purple-600 mr-3"></i>
                            <span class="text-sm text-gray-700">Pemasukan Bulan Ini</span>
                        </div>
                        <span class="text-sm font-semibold text-gray-900">Rp {{ number_format($stats['month_income'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle text-yellow-600 mr-3"></i>
                            <span class="text-sm text-gray-700">Total Tunggakan</span>
                        </div>
                        <span class="text-sm font-semibold text-gray-900">Rp {{ number_format($stats['outstanding'], 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Monthly Income Chart
    const monthlyCtx = document.getElementById('monthlyIncomeChart');
    if (monthlyCtx) {
        const monthlyData = @json($monthlyIncome);
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const data = Array(12).fill(0);
        
        monthlyData.forEach(item => {
            if (item.month >= 1 && item.month <= 12) {
                data[item.month - 1] = parseFloat(item.total);
            }
        });

        new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Pemasukan',
                    data: data,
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
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    }
</script>
@endsection

