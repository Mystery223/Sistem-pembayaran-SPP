@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
            <p class="text-sm text-gray-600 mt-1">Selamat datang, {{ $student->name }}</p>
        </div>
    </div>

    <!-- Student Info Card -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <p class="text-sm text-gray-600">NIS</p>
                <p class="text-lg font-semibold text-gray-900">{{ $student->nis }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Kelas</p>
                <p class="text-lg font-semibold text-gray-900">{{ $student->class->name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Tahun Ajaran</p>
                <p class="text-lg font-semibold text-gray-900">{{ $activeYear->year ?? '-' }}</p>
            </div>
        </div>
    </div>

    <!-- Payment Status -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold text-gray-800">Status Pembayaran</h3>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Pembayaran</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bulan</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dibayar</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($paymentDetails as $detail)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $detail->paymentType->name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $detail->month }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">Rp {{ number_format($detail->amount_due, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">Rp {{ number_format($detail->amount_paid, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($detail->status === 'lunas')
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        LUNAS
                                    </span>
                                @elseif($detail->status === 'cicilan')
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        CICILAN
                                    </span>
                                @else
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        BELUM LUNAS
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-2 text-gray-300"></i>
                                <p>Tidak ada data pembayaran</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold text-gray-800">Riwayat Transaksi Terbaru</h3>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @forelse($recentTransactions as $transaction)
                <div class="flex items-center justify-between py-3 border-b last:border-0">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-money-bill-wave text-blue-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $transaction->paymentType->name }}</p>
                            <p class="text-xs text-gray-500">{{ $transaction->transaction_number }} - {{ $transaction->payment_date->format('d/m/Y') }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold text-gray-900">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</p>
                        @if($transaction->month)
                            <p class="text-xs text-gray-500">{{ $transaction->month }}</p>
                        @endif
                    </div>
                </div>
                @empty
                <p class="text-sm text-gray-500 text-center py-8">Tidak ada transaksi</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

