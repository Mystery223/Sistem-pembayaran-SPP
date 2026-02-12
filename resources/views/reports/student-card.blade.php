@extends('layouts.app')

@section('title', 'Kartu SPP - ' . $student->name)

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Kartu SPP</h1>
            <p class="text-sm text-gray-600 mt-1">{{ $student->name }} - {{ $student->nis }} ({{ $student->class->name }})</p>
        </div>
        <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
            <i class="fas fa-print mr-2"></i>
            Cetak
        </button>
    </div>

    <!-- Student Info -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <p class="text-xs text-gray-600 uppercase">NIS</p>
                <p class="text-sm font-semibold text-gray-900 mt-1">{{ $student->nis }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-600 uppercase">Nama</p>
                <p class="text-sm font-semibold text-gray-900 mt-1">{{ $student->name }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-600 uppercase">Kelas</p>
                <p class="text-sm font-semibold text-gray-900 mt-1">{{ $student->class->name }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-600 uppercase">Tahun Ajaran</p>
                <p class="text-sm font-semibold text-gray-900 mt-1">{{ $activeYear->year }}</p>
            </div>
        </div>
    </div>

    <!-- Payment Details by Type -->
    @foreach($groupedPayments as $paymentTypeId => $details)
    <div class="bg-white rounded-lg shadow-sm">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold text-gray-800">{{ $details->first()->paymentType->name }}</h3>
            <p class="text-sm text-gray-600 mt-1">Jumlah: Rp {{ number_format($details->first()->paymentType->amount, 0, ',', '.') }}</p>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bulan</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah Tagihan</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah Dibayar</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($details as $detail)
                        <tr>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $detail->month }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">Rp {{ number_format($detail->amount_due, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">Rp {{ number_format($detail->amount_paid, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($detail->status === 'lunas')
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        LUNAS
                                    </span>
                                @elseif($detail->status === 'cicilan')
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        CICILAN
                                    </span>
                                @else
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        BELUM LUNAS
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endforeach

    @if($paymentDetails->isEmpty())
    <div class="bg-white rounded-lg shadow-sm p-12 text-center">
        <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
        <p class="text-gray-500">Tidak ada data pembayaran untuk siswa ini</p>
    </div>
    @endif
</div>
@endsection

