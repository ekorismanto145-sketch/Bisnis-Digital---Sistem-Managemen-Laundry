<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Administrator Utama',
            'username' => 'admin',
            'email' => 'admin@ravflaundry.test',
            'phone' => '081200000001',
            'address' => 'Jl. Raya Telang Indah, Bangkalan',
            'role' => 'admin',
            'points' => 0,
            'password' => Hash::make('admin123'),
        ]);

        $kasir = User::create([
            'name' => 'ROFIKO',
            'username' => 'fiko',
            'email' => 'fiko@ravflaundry.test',
            'phone' => '081200000002',
            'address' => 'Jl. Raya Telang, Bangkalan',
            'role' => 'kasir',
            'points' => 0,
            'password' => Hash::make('fiko123'),
        ]);

        $eko = User::create([
            'name' => 'EKO RISMANTO',
            'username' => 'eko',
            'email' => 'eko@ravflaundry.test',
            'phone' => '08123456789',
            'address' => 'Telang Indah VI',
            'role' => 'pelanggan',
            'points' => 12,
            'password' => Hash::make('eko123'),
        ]);

        $s1 = Service::create([
            'name' => 'Cuci Basah',
            'description' => 'Cuci bersih tanpa pengeringan & setrika.',
            'price_per_kg' => 4000,
            'unit' => 'Kg',
            'estimated_duration' => '1 Hari',
        ]);

        $s2 = Service::create([
            'name' => 'Cuci Kering',
            'description' => 'Cuci bersih dan pengeringan mesin.',
            'price_per_kg' => 5000,
            'unit' => 'Kg',
            'estimated_duration' => '2 Hari',
        ]);

        $s3 = Service::create([
            'name' => 'Cuci Kering Lipat',
            'description' => 'Cuci bersih, kering, dan dilipat rapi.',
            'price_per_kg' => 7000,
            'unit' => 'Kg',
            'estimated_duration' => '2 Hari',
        ]);

        $s4 = Service::create([
            'name' => 'Cuci Setrika',
            'description' => 'Paket komplit cuci bersih, kering, dan setrika rapi.',
            'price_per_kg' => 10000,
            'unit' => 'Kg',
            'estimated_duration' => '3 Hari',
        ]);

        Voucher::create([
            'code' => 'HEMAT10',
            'discount_percent' => 10,
            'min_transaction' => 20000,
            'quota' => 100,
            'is_active' => true,
        ]);

        Voucher::create([
            'code' => 'MERDEKA20',
            'discount_percent' => 20,
            'min_transaction' => 50000,
            'quota' => 50,
            'is_active' => true,
        ]);

        Transaction::create([
            'invoice_code' => 'RAVF-20261205-001',
            'user_id' => $eko->id,
            'customer_name' => $eko->name,
            'customer_phone' => $eko->phone,
            'service_id' => $s4->id,
            'weight' => 3.5,
            'speed' => 'reguler',
            'delivery_type' => 'antar_jemput',
            'express_fee' => 0,
            'delivery_fee' => 5000,
            'points_used' => 0,
            'points_discount' => 0,
            'voucher_code' => null,
            'voucher_discount' => 0,
            'total_price' => 40000,
            'payment_method' => 'cash',
            'payment_status' => 'Lunas',
            'laundry_status' => 'Selesai',
            'notes' => 'Pisahkan baju putih',
            'estimated_finish' => now()->addDays(2),
        ]);

        Transaction::create([
            'invoice_code' => 'RAVF-20261205-002',
            'user_id' => $eko->id,
            'customer_name' => $eko->name,
            'customer_phone' => $eko->phone,
            'service_id' => $s3->id,
            'weight' => 2.0,
            'speed' => 'express',
            'delivery_type' => 'drop_point',
            'express_fee' => 4000,
            'delivery_fee' => 0,
            'points_used' => 0,
            'points_discount' => 0,
            'voucher_code' => null,
            'voucher_discount' => 0,
            'total_price' => 18000,
            'payment_method' => 'qris',
            'payment_status' => 'Belum Lunas',
            'laundry_status' => 'Dicuci',
            'notes' => null,
            'estimated_finish' => now()->addDay(),
        ]);

        Review::create([
            'user_id' => $eko->id,
            'rating' => 5,
            'comment' => 'Cucian bersih, wangi, dan prosesnya cepat. Sangat terbantu dengan fitur tracking!',
        ]);
    }
}
