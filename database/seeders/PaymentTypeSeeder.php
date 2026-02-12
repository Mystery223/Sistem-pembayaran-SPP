<?php

namespace Database\Seeders;

use App\Models\PaymentType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paymentTypes = [
            [
                'name' => 'Syahriyah Bulanan',
                'amount' => 150000,
                'type' => 'monthly',
                'description' => 'Pembayaran bulanan syahriyah',
                'is_active' => true,
            ],
            [
                'name' => 'Uang Gedung',
                'amount' => 5000000,
                'type' => 'one_time',
                'description' => 'Pembayaran uang gedung sekali',
                'is_active' => true,
            ],
            [
                'name' => 'LKS',
                'amount' => 250000,
                'type' => 'one_time',
                'description' => 'Pembayaran LKS per semester',
                'is_active' => true,
            ],
            [
                'name' => 'Infaq',
                'amount' => 100000,
                'type' => 'one_time',
                'description' => 'Infaq tahunan',
                'is_active' => true,
            ],
            [
                'name' => 'SPP',
                'amount' => 200000,
                'type' => 'monthly',
                'description' => 'SPP bulanan',
                'is_active' => true,
            ],
        ];

        foreach ($paymentTypes as $type) {
            PaymentType::create($type);
        }
    }
}
