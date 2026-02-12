@extends('layouts.app')

@section('title', 'Detail Kelas')
@section('page-title', 'Detail Kelas')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Kelas</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Nama Kelas</p>
                    <p class="text-lg font-medium text-gray-900">{{ $class->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Level</p>
                    <p class="text-lg font-medium text-gray-900">{{ $class->level ?? '-' }}</p>
                </div>
            </div>
        </div>

        <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Daftar Siswa ({{ $class->students->count() }})</h3>
            @if($class->students->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIS</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($class->students as $student)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $student->nis }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $student->name }}</td>
                                <td class="px-4 py-3 text-sm">
                                    <a href="{{ route('admin.students.show', $student) }}" class="text-blue-600 hover:text-blue-900">Lihat</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-sm text-gray-500">Belum ada siswa di kelas ini</p>
            @endif
        </div>

        <div class="mt-6 flex gap-4">
            <a href="{{ route('admin.classes.edit', $class) }}" class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
                Edit
            </a>
            <a href="{{ route('admin.classes.index') }}" class="px-6 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection

