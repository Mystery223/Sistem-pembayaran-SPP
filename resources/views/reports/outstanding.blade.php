@extends('layouts.app')

@section('title', 'Laporan Tunggakan')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Laporan Tunggakan</h1>
        <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
            <i class="fas fa-print mr-2"></i>
            Cetak
        </button>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-lg shadow-sm p-4">
        <form method="GET" action="{{ route('reports.outstanding') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <select name="month" class="px-4 py-2 border border-gray-300 rounded-lg">
                <option value="">Semua Bulan</option>
                <option value="Juli" {{ request('month') == 'Juli' ? 'selected' : '' }}>Juli</option>
                <option value="Agustus" {{ request('month') == 'Agustus' ? 'selected' : '' }}>Agustus</option>
                <option value="September" {{ request('month') == 'September' ? 'selected' : '' }}>September</option>
                <option value="Oktober" {{ request('month') == 'Oktober' ? 'selected' : '' }}>Oktober</option>
                <option value="November" {{ request('month') == 'November' ? 'selected' : '' }}>November</option>
                <option value="Desember" {{ request('month') == 'Desember' ? 'selected' : '' }}>Desember</option>
                <option value="Januari" {{ request('month') == 'Januari' ? 'selected' : '' }}>Januari</option>
                <option value="Februari" {{ request('month') == 'Februari' ? 'selected' : '' }}>Februari</option>
                <option value="Maret" {{ request('month') == 'Maret' ? 'selected' : '' }}>Maret</option>
                <option value="April" {{ request('month') == 'April' ? 'selected' : '' }}>April</option>
                <option value="Mei" {{ request('month') == 'Mei' ? 'selected' : '' }}>Mei</option>
                <option value="Juni" {{ request('month') == 'Juni' ? 'selected' : '' }}>Juni</option>
            </select>
            <select name="payment_type_id" class="px-4 py-2 border border-gray-300 rounded-lg">
                <option value="">Semua Jenis</option>
                @foreach($paymentTypes as $type)
                    <option value="{{ $type->id }}" {{ request('payment_type_id') == $type->id ? 'selected' : '' }}>
                        {{ $type->name }}
                    </option>
                @endforeach
            </select>
            <select name="class_id" class="px-4 py-2 border border-gray-300 rounded-lg">
                <option value="">Semua Kelas</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                <i class="fas fa-search mr-2"></i> Filter
            </button>
        </form>
    </div>

    <!-- Outstanding Table -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold text-gray-800">Daftar Tunggakan ({{ $outstandingPayments->count() }} siswa)</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIS</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Siswa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kelas</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Pembayaran</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bulan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah Tagihan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah Dibayar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kekurangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($outstandingPayments as $payment)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $payment->student->nis }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $payment->student->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $payment->student->class->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $payment->paymentType->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $payment->month }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp {{ number_format($payment->amount_due, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-red-600">
                            Rp {{ number_format($payment->amount_due - $payment->amount_paid, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-8 text-center">
                            <div class="text-sm text-gray-500">
                                <i class="fas fa-check-circle text-4xl mb-2 text-green-300"></i>
                                <p>Tidak ada tunggakan</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

