@extends('layouts.app')

@section('title', 'Input Pembayaran')
@section('page-title', 'Input Pembayaran')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.transactions.store') }}" method="POST" id="transaction-form">
            @csrf

            <input type="hidden" name="academic_year_id" value="{{ $activeYear->id }}">

            <div class="space-y-6">
                <div>
                    <label for="student_id" class="block text-sm font-medium text-gray-700 mb-2">Siswa *</label>
                    <select id="student_id" name="student_id" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Pilih Siswa</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" data-nis="{{ $student->nis }}" data-class="{{ $student->class->name }}">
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
                            <option value="{{ $type->id }}" data-amount="{{ $type->amount }}" data-type="{{ $type->type }}">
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
                        <option value="Juli">Juli</option>
                        <option value="Agustus">Agustus</option>
                        <option value="September">September</option>
                        <option value="Oktober">Oktober</option>
                        <option value="November">November</option>
                        <option value="Desember">Desember</option>
                        <option value="Januari">Januari</option>
                        <option value="Februari">Februari</option>
                        <option value="Maret">Maret</option>
                        <option value="April">April</option>
                        <option value="Mei">Mei</option>
                        <option value="Juni">Juni</option>
                    </select>
                </div>

                <div>
                    <label for="expected_amount" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Tagihan *</label>
                    <input type="number" id="expected_amount" name="expected_amount" value="{{ old('expected_amount') }}" required step="0.01"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('expected_amount')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Dibayar *</label>
                    <input type="number" id="amount" name="amount" value="{{ old('amount') }}" required step="0.01"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('amount')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="payment_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Pembayaran *</label>
                    <input type="date" id="payment_date" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('payment_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                    <textarea id="notes" name="notes" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="flex-1 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Simpan & Cetak Kuitansi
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
    const paymentTypeSelect = document.getElementById('payment_type_id');
    const studentSelect = document.getElementById('student_id');
    const monthSelect = document.getElementById('month');
    const expectedAmountField = document.getElementById('expected_amount');
    const amountField = document.getElementById('amount');
    const monthField = document.getElementById('month-field');
    const activeYearId = {{ $activeYear->id }};

    // Payment details info container
    const paymentInfoContainer = document.createElement('div');
    paymentInfoContainer.id = 'payment-info';
    paymentInfoContainer.className = 'bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4';
    paymentInfoContainer.style.display = 'none';
    monthField.parentNode.insertBefore(paymentInfoContainer, monthField);

    function updatePaymentType() {
        const selectedOption = paymentTypeSelect.options[paymentTypeSelect.selectedIndex];
        const amount = selectedOption.getAttribute('data-amount');
        const type = selectedOption.getAttribute('data-type');

        if (amount) {
            expectedAmountField.value = amount;
        }

        if (type === 'monthly') {
            monthField.style.display = 'block';
            monthSelect.required = true;
        } else {
            monthField.style.display = 'none';
            monthSelect.required = false;
            monthSelect.value = '';
            paymentInfoContainer.style.display = 'none';
        }

        checkPaymentDetail();
    }

    function checkPaymentDetail() {
        const studentId = studentSelect.value;
        const paymentTypeId = paymentTypeSelect.value;
        const month = monthSelect.value;

        if (!studentId || !paymentTypeId || !month) {
            paymentInfoContainer.style.display = 'none';
            return;
        }

        // Fetch payment detail via AJAX
        fetch(`/api/payment-detail?student_id=${studentId}&payment_type_id=${paymentTypeId}&academic_year_id=${activeYearId}&month=${month}`)
            .then(response => response.json())
            .then(data => {
                if (data.exists) {
                    const remaining = data.amount_due - data.amount_paid;
                    const status = data.status;
                    
                    let statusText = '';
                    let statusClass = '';
                    if (status === 'lunas') {
                        statusText = 'LUNAS';
                        statusClass = 'bg-green-100 text-green-800';
                    } else if (status === 'cicilan') {
                        statusText = 'CICILAN';
                        statusClass = 'bg-yellow-100 text-yellow-800';
                    } else {
                        statusText = 'BELUM LUNAS';
                        statusClass = 'bg-red-100 text-red-800';
                    }

                    paymentInfoContainer.innerHTML = `
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-700">Status Pembayaran: <span class="px-2 py-1 rounded ${statusClass}">${statusText}</span></p>
                                <p class="text-xs text-gray-600 mt-1">
                                    Tagihan: Rp ${parseFloat(data.amount_due).toLocaleString('id-ID')} | 
                                    Dibayar: Rp ${parseFloat(data.amount_paid).toLocaleString('id-ID')} | 
                                    Sisa: Rp ${remaining > 0 ? remaining.toLocaleString('id-ID') : '0'}
                                </p>
                            </div>
                        </div>
                    `;
                    paymentInfoContainer.style.display = 'block';
                    
                    if (remaining > 0) {
                        expectedAmountField.value = data.amount_due;
                        amountField.value = remaining;
                    }
                } else {
                    paymentInfoContainer.style.display = 'none';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                paymentInfoContainer.style.display = 'none';
            });
    }

    paymentTypeSelect.addEventListener('change', updatePaymentType);
    studentSelect.addEventListener('change', checkPaymentDetail);
    monthSelect.addEventListener('change', checkPaymentDetail);
</script>
@endsection

