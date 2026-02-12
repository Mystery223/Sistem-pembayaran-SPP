@extends('layouts.app')

@section('title', 'Laporan Pemasukan')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Laporan Pemasukan</h1>
        <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
            <i class="fas fa-print mr-2"></i>
            Cetak
        </button>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-lg shadow-sm p-4">
        <form method="GET" action="{{ route('reports.income') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="px-4 py-2 border border-gray-300 rounded-lg" placeholder="Dari Tanggal">
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="px-4 py-2 border border-gray-300 rounded-lg" placeholder="Sampai Tanggal">
            <select name="payment_type_id" class="px-4 py-2 border border-gray-300 rounded-lg">
                <option value="">Semua Jenis</option>
                @foreach($paymentTypes as $type)
                    <option value="{{ $type->id }}" {{ request('payment_type_id') == $type->id ? 'selected' : '' }}>
                        {{ $type->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                <i class="fas fa-search mr-2"></i> Filter
            </button>
        </form>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow-sm border-l-4 border-green-500 p-6">
            <p class="text-xs font-semibold text-gray-600 uppercase">Total Pemasukan</p>
            <p class="text-2xl font-bold text-gray-900 mt-2">Rp {{ number_format($stats['total_income'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border-l-4 border-blue-500 p-6">
            <p class="text-xs font-semibold text-gray-600 uppercase">Total Transaksi</p>
            <p class="text-2xl font-bold text-gray-900 mt-2">{{ number_format($stats['total_transactions']) }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border-l-4 border-purple-500 p-6">
            <p class="text-xs font-semibold text-gray-600 uppercase">Rata-rata per Transaksi</p>
            <p class="text-2xl font-bold text-gray-900 mt-2">Rp {{ number_format($stats['total_transactions'] > 0 ? $stats['total_income'] / $stats['total_transactions'] : 0, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- By Payment Type -->
    @if($stats['by_payment_type']->count() > 0)
    <div class="bg-white rounded-lg shadow-sm">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold text-gray-800">Pemasukan per Jenis Pembayaran</h3>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($stats['by_payment_type'] as $typeData)
                <div class="flex items-center justify-between py-3 border-b last:border-0">
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $typeData['name'] }}</p>
                        <p class="text-xs text-gray-500">{{ $typeData['count'] }} transaksi</p>
                    </div>
                    <p class="text-sm font-semibold text-gray-900">Rp {{ number_format($typeData['total'], 0, ',', '.') }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Transactions Table -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold text-gray-800">Detail Transaksi ({{ $transactions->count() }})</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Transaksi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Siswa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($transactions as $transaction)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $transaction->transaction_number }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $transaction->payment_date->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $transaction->student->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $transaction->paymentType->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2 text-gray-300"></i>
                            <p>Tidak ada transaksi</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

