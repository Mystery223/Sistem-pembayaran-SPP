@extends('layouts.app')

@section('title', 'Edit Transaksi')
@section('page-title', 'Edit Transaksi')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.transactions.update', $transaction) }}" method="POST" id="transaction-form">
            @csrf
            @method('PUT')

            <input type="hidden" name="academic_year_id" value="{{ $transaction->academic_year_id }}">

            <div class="space-y-6">
                <div>
                    <label for="student_id" class="block text-sm font-medium text-gray-700 mb-2">Siswa *</label>
                    <select id="student_id" name="student_id" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Pilih Siswa</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ old('student_id', $transaction->student_id) == $student->id ? 'selected' : '' }}>
                                {{ $student->nis }} - {{ $student->name }} ({{ $student->class->name }})
                            </option>
                        @endforeach
                    </select>
                    @error('student_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="payment_type_id" class="block text-sm font-medium text-gray-700 mb-2">Jenis Pembayaran *</label>
                    <select id="payment_type_id" name="payment_type_id" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Pilih Jenis Pembayaran</option>
                        @foreach($paymentTypes as $type)
                            <option value="{{ $type->id }}" 
                                data-amount="{{ $type->amount }}" 
                                data-type="{{ $type->type }}"
                                {{ old('payment_type_id', $transaction->payment_type_id) == $type->id ? 'selected' : '' }}>
                                {{ $type->name }} - Rp {{ number_format($type->amount, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                    @error('payment_type_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div id="month-field" style="display: none;">
                    <label for="month" class="block text-sm font-medium text-gray-700 mb-2">Bulan</label>
                    <select id="month" name="month"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Pilih Bulan</option>
                        @php
                            $months = ['Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni'];
                        @endphp
                        @foreach($months as $month)
                            <option value="{{ $month }}" {{ old('month') == $month ? 'selected' : '' }}>{{ $month }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="expected_amount" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Tagihan *</label>
                    <input type="number" id="expected_amount" name="expected_amount" value="{{ old('expected_amount', $transaction->expected_amount ?? $transaction->amount) }}" required step="0.01"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('expected_amount')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Dibayar *</label>
                    <input type="number" id="amount" name="amount" value="{{ old('amount', $transaction->amount) }}" required step="0.01"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('amount')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="payment_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Pembayaran *</label>
                    <input type="date" id="payment_date" name="payment_date" value="{{ old('payment_date', $transaction->payment_date->format('Y-m-d')) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('payment_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                    <textarea id="notes" name="notes" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('notes', $transaction->notes) }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="flex-1 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Update
                    </button>
                    <a href="{{ route('admin.transactions.index') }}" class="flex-1 px-6 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 text-center">
                        Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('payment_type_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const amount = selectedOption.getAttribute('data-amount');
        const type = selectedOption.getAttribute('data-type');
        const monthField = document.getElementById('month-field');
        const expectedAmountField = document.getElementById('expected_amount');

        if (amount) {
            expectedAmountField.value = amount;
        }

        if (type === 'monthly') {
            monthField.style.display = 'block';
            document.getElementById('month').required = true;
        } else {
            monthField.style.display = 'none';
            document.getElementById('month').required = false;
            document.getElementById('month').value = '';
        }
    });

    // Trigger on load if payment type is already selected
    document.addEventListener('DOMContentLoaded', function() {
        const paymentTypeSelect = document.getElementById('payment_type_id');
        if (paymentTypeSelect.value) {
            paymentTypeSelect.dispatchEvent(new Event('change'));
        }
    });
</script>
@endsection

