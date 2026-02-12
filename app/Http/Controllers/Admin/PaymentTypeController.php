<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentType;
use Illuminate\Http\Request;

class PaymentTypeController extends Controller
{
    public function index()
    {
        $paymentTypes = PaymentType::latest()->paginate(15);
        return view('admin.payment-types.index', compact('paymentTypes'));
    }

    public function create()
    {
        return view('admin.payment-types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'type' => 'required|in:monthly,one_time',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        PaymentType::create($validated);

        return redirect()->route('admin.payment-types.index')
            ->with('success', 'Jenis pembayaran berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        // Show method - bisa diimplementasikan nanti jika diperlukan
        return redirect()->route('admin.payment-types.index');
    }

    public function edit(string $id)
    {
        $paymentType = PaymentType::findOrFail($id);
        return view('admin.payment-types.edit', compact('paymentType'));
    }

    public function update(Request $request, string $id)
    {
        $paymentType = PaymentType::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'type' => 'required|in:monthly,one_time',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $paymentType->update($validated);

        return redirect()->route('admin.payment-types.index')
            ->with('success', 'Jenis pembayaran berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $paymentType = PaymentType::findOrFail($id);
        if ($paymentType->transactions()->count() > 0) {
            return redirect()->route('admin.payment-types.index')
                ->with('error', 'Jenis pembayaran tidak dapat dihapus karena masih memiliki transaksi.');
        }

        $paymentType->delete();

        return redirect()->route('admin.payment-types.index')
            ->with('success', 'Jenis pembayaran berhasil dihapus.');
    }
}
