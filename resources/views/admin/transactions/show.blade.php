@extends('layouts.app')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')

@section('content')
<div class="space-y-6">
    <!-- Transaction Info Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Transaksi #{{ $transaction->transaction_number }}</h2>
                <p class="text-gray-600 mt-1">{{ $transaction->payment_date->format('d F Y') }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.transactions.receipt', $transaction) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-print mr-2"></i>Cetak Kuitansi
                </a>
                <a href="{{ route('admin.transactions.edit', $transaction) }}" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <a href="{{ route('admin.transactions.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-2">Siswa</h3>
                <p class="text-lg text-gray-900">{{ $transaction->student->name }}</p>
                <p class="text-sm text-gray-600">NIS: {{ $transaction->student->nis }}</p>
                <p class="text-sm text-gray-600">Kelas: {{ $transaction->student->class->name }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-2">Jenis Pembayaran</h3>
                <p class="text-lg text-gray-900">{{ $transaction->paymentType->name }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-2">Tahun Ajaran</h3>
                <p class="text-lg text-gray-900">{{ $transaction->academicYear->year }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-2">Jumlah Dibayar</h3>
                <p class="text-2xl font-bold text-green-600">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</p>
            </div>
            @if($transaction->notes)
            <div class="md:col-span-2">
                <h3 class="text-sm font-medium text-gray-500 mb-2">Catatan</h3>
                <p class="text-gray-900">{{ $transaction->notes }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

