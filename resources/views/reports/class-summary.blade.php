@extends('layouts.app')

@section('title', 'Rekapitulasi Kelas - ' . $class->name)

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Rekapitulasi Kelas</h1>
            <p class="text-sm text-gray-600 mt-1">{{ $class->name }} - Tahun Ajaran {{ $activeYear->year }}</p>
        </div>
        <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
            <i class="fas fa-print mr-2"></i>
            Cetak
        </button>
    </div>

    <!-- Summary Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-sm border-l-4 border-blue-500 p-6">
            <p class="text-xs font-semibold text-gray-600 uppercase">Total Siswa</p>
            <p class="text-2xl font-bold text-gray-900 mt-2">{{ count($summary) }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border-l-4 border-green-500 p-6">
            <p class="text-xs font-semibold text-gray-600 uppercase">Siswa Lunas</p>
            <p class="text-2xl font-bold text-gray-900 mt-2">{{ count(array_filter($summary, fn($s) => $s['percentage'] == 100)) }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border-l-4 border-yellow-500 p-6">
            <p class="text-xs font-semibold text-gray-600 uppercase">Siswa Cicilan</p>
            <p class="text-2xl font-bold text-gray-900 mt-2">{{ count(array_filter($summary, fn($s) => $s['cicilan'] > 0)) }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border-l-4 border-red-500 p-6">
            <p class="text-xs font-semibold text-gray-600 uppercase">Siswa Belum Lunas</p>
            <p class="text-2xl font-bold text-gray-900 mt-2">{{ count(array_filter($summary, fn($s) => $s['belum_lunas'] > 0)) }}</p>
        </div>
    </div>

    <!-- Students Table -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold text-gray-800">Daftar Siswa</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIS</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lunas</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cicilan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Belum Lunas</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Persentase</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($summary as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item['student']->nis }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item['student']->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item['lunas'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item['cicilan'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item['belum_lunas'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item['total'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $item['percentage'] }}%"></div>
                                </div>
                                <span class="text-sm text-gray-900">{{ $item['percentage'] }}%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($item['percentage'] == 100)
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    LUNAS
                                </span>
                            @elseif($item['percentage'] > 0)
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
                        <td colspan="8" class="px-6 py-8 text-center text-sm text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2 text-gray-300"></i>
                            <p>Tidak ada siswa di kelas ini</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

