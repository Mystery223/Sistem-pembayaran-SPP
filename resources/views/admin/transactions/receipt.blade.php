<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuitansi - {{ $transaction->transaction_number }}</title>
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body class="bg-gray-50 p-8">
    <div class="max-w-2xl mx-auto bg-white shadow-lg p-8">
        <!-- Header -->
        <div class="text-center mb-8 border-b pb-4">
            <h1 class="text-2xl font-bold text-gray-800">KUITANSI PEMBAYARAN</h1>
            <p class="text-sm text-gray-600 mt-2">Sistem Pembayaran Sekolah</p>
        </div>

        <!-- Transaction Info -->
        <div class="space-y-4 mb-6">
            <div class="flex justify-between">
                <span class="text-gray-600">No. Transaksi:</span>
                <span class="font-semibold">{{ $transaction->transaction_number }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Tanggal:</span>
                <span>{{ $transaction->payment_date->format('d F Y') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">NIS:</span>
                <span>{{ $transaction->student->nis }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Nama Siswa:</span>
                <span class="font-semibold">{{ $transaction->student->name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Kelas:</span>
                <span>{{ $transaction->student->class->name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Jenis Pembayaran:</span>
                <span class="font-semibold">{{ $transaction->paymentType->name }}</span>
            </div>
            @if($transaction->month)
            <div class="flex justify-between">
                <span class="text-gray-600">Bulan:</span>
                <span>{{ $transaction->month }}</span>
            </div>
            @endif
            <div class="flex justify-between border-t pt-2">
                <span class="text-gray-600 font-semibold">Jumlah Tagihan:</span>
                <span class="font-semibold">Rp {{ number_format($transaction->expected_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600 font-semibold">Jumlah Dibayar:</span>
                <span class="text-lg font-bold text-green-600">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</span>
            </div>
            @if($transaction->notes)
            <div class="mt-4 pt-4 border-t">
                <p class="text-sm text-gray-600"><strong>Catatan:</strong> {{ $transaction->notes }}</p>
            </div>
            @endif
        </div>

        <!-- Footer -->
        <div class="mt-8 pt-6 border-t">
            <div class="flex justify-between">
                <div class="text-center">
                    <p class="text-sm text-gray-600 mb-8">Penerima</p>
                    <p class="text-sm font-semibold">{{ $transaction->creator->name }}</p>
                </div>
                <div class="text-center">
                    <p class="text-sm text-gray-600 mb-8">Pembayar</p>
                    <p class="text-sm font-semibold">{{ $transaction->student->guardian_name }}</p>
                </div>
            </div>
        </div>

        <!-- Print Button -->
        <div class="mt-8 text-center no-print">
            <button onclick="window.print()" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Cetak Kuitansi
            </button>
            <a href="{{ route('admin.transactions.index') }}" class="ml-4 px-6 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">
                Kembali
            </a>
        </div>
    </div>
</body>
</html>

