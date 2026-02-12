@extends('layouts.app')

@section('title', 'Detail Siswa')
@section('page-title', 'Detail Siswa')

@section('content')
<div class="space-y-6">
    <!-- Student Info Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $student->name }}</h2>
                <p class="text-gray-600 mt-1">NIS: {{ $student->nis }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.students.edit', $student) }}" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <a href="{{ route('admin.students.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-2">Kelas</h3>
                <p class="text-lg text-gray-900">{{ $student->class->name }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-2">Nama Wali</h3>
                <p class="text-lg text-gray-900">{{ $student->guardian_name }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-2">Kontak Wali</h3>
                <p class="text-lg text-gray-900">{{ $student->guardian_contact }}</p>
            </div>
            @if($student->address)
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-2">Alamat</h3>
                <p class="text-lg text-gray-900">{{ $student->address }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Payment Details Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Riwayat Pembayaran</h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Pembayaran</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bulan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tagihan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dibayar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($student->paymentDetails as $detail)
                    <tr>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $detail->paymentType->name }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $detail->month }}</td>
                        <td class="px-4 py-3">
                            @if($detail->status === 'lunas')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">LUNAS</span>
                            @elseif($detail->status === 'cicilan')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">CICILAN</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">BELUM LUNAS</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900">Rp {{ number_format($detail->amount_due, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">Rp {{ number_format($detail->amount_paid, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                            Belum ada riwayat pembayaran
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Transactions Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Transaksi</h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Transaksi</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($student->transactions as $transaction)
                    <tr>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $transaction->transaction_number }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $transaction->paymentType->name }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $transaction->payment_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-sm">
                            <a href="{{ route('admin.transactions.receipt', $transaction) }}" class="text-blue-600 hover:text-blue-900">
                                <i class="fas fa-print mr-1"></i>Kuitansi
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                            Belum ada transaksi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection


