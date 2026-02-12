@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Laporan & Rekapitulasi</h1>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-sm border-l-4 border-blue-500 p-6">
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

        <div class="bg-white rounded-lg shadow-sm border-l-4 border-green-500 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-600 uppercase">Total Transaksi</p>
                    <p class="text-2xl font-bold text-gray-900 mt-2">{{ number_format($stats['total_transactions']) }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-lg">
                    <i class="fas fa-file-invoice text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border-l-4 border-purple-500 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-600 uppercase">Total Pemasukan</p>
                    <p class="text-2xl font-bold text-gray-900 mt-2">Rp {{ number_format($stats['total_income'], 0, ',', '.') }}</p>
                </div>
                <div class="p-3 bg-purple-100 rounded-lg">
                    <i class="fas fa-dollar-sign text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border-l-4 border-yellow-500 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-600 uppercase">Total Tunggakan</p>
                    <p class="text-2xl font-bold text-gray-900 mt-2">Rp {{ number_format($stats['total_outstanding'], 0, ',', '.') }}</p>
                </div>
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <i class="fas fa-exclamation-triangle text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Links -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Student Card Report -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center mb-4">
                <div class="p-3 bg-blue-100 rounded-lg mr-4">
                    <i class="fas fa-id-card text-blue-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Kartu SPP Per Siswa</h3>
                    <p class="text-sm text-gray-600">Lihat status pembayaran per siswa</p>
                </div>
            </div>
            <form onsubmit="event.preventDefault(); const studentId = document.getElementById('student-select').value; if(studentId) window.location.href = '{{ url('/reports/student') }}/' + studentId; return false;">
                <select id="student-select" class="w-full px-4 py-2 border border-gray-300 rounded-lg mb-3">
                    <option value="">Pilih Siswa</option>
                    @foreach(\App\Models\Student::with('class')->orderBy('name')->get() as $student)
                        <option value="{{ $student->id }}">{{ $student->nis }} - {{ $student->name }} ({{ $student->class->name }})</option>
                    @endforeach
                </select>
                <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Lihat Kartu SPP
                </button>
            </form>
        </div>

        <!-- Outstanding Report -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center mb-4">
                <div class="p-3 bg-red-100 rounded-lg mr-4">
                    <i class="fas fa-exclamation-circle text-red-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Laporan Tunggakan</h3>
                    <p class="text-sm text-gray-600">Daftar siswa yang belum membayar</p>
                </div>
            </div>
            <a href="{{ route('reports.outstanding') }}" class="block w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-center">
                Lihat Laporan Tunggakan
            </a>
        </div>

        <!-- Income Report -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center mb-4">
                <div class="p-3 bg-green-100 rounded-lg mr-4">
                    <i class="fas fa-chart-line text-green-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Laporan Pemasukan</h3>
                    <p class="text-sm text-gray-600">Rekapitulasi pemasukan per periode</p>
                </div>
            </div>
            <a href="{{ route('reports.income') }}" class="block w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-center">
                Lihat Laporan Pemasukan
            </a>
        </div>

        <!-- Class Summary -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center mb-4">
                <div class="p-3 bg-purple-100 rounded-lg mr-4">
                    <i class="fas fa-building text-purple-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Rekapitulasi Per Kelas</h3>
                    <p class="text-sm text-gray-600">Status pembayaran per kelas</p>
                </div>
            </div>
            <form onsubmit="event.preventDefault(); const classId = document.getElementById('class-select').value; if(classId) window.location.href = '{{ url('/reports/class') }}/' + classId; return false;">
                <select id="class-select" class="w-full px-4 py-2 border border-gray-300 rounded-lg mb-3">
                    <option value="">Pilih Kelas</option>
                    @foreach(\App\Models\SchoolClass::all() as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                    Lihat Rekapitulasi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

