<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DummyResiSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();
        $adminId = DB::table('users')->value('id') ?? 1;
        $jakartaId = DB::table('subdivisions')->where('name', 'Jakarta')->value('id') ?? 1;
        $meraukeId = DB::table('subdivisions')->where('name', 'Merauke')->value('id') ?? 2;

        // Dummy Customers
        $customers = [
            'budi' => [
                'name' => 'Budi Santoso',
                'phone' => '082238670001',
                'address' => 'Jl. Raya Mandala No. 12, Merauke',
            ],
            'siti' => [
                'name' => 'Siti Rahmawati',
                'phone' => '082238670002',
                'address' => 'Jl. Brawijaya No. 45, Merauke',
            ],
            'andi' => [
                'name' => 'Andi Pratama',
                'phone' => '082238670003',
                'address' => 'Jl. Ahmad Yani No. 8, Merauke',
            ],
        ];

        $customerIds = [];
        foreach ($customers as $key => $c) {
            $existing = DB::table('customers')->where('phone', $c['phone'])->first();
            if ($existing) {
                $customerIds[$key] = $existing->id;
            } else {
                $customerIds[$key] = DB::table('customers')->insertGetId(array_merge($c, [
                    'created_at' => $now,
                    'updated_at' => $now,
                ]));
            }
        }

        // Remove previous dummy orders so seeder is safely re-runnable
        $dummyResiList = [
            'JH-EXP-2026001',
            'JH-REG-2026002',
            'JH-LAUT-2026003',
            'JH-DONE-2026004',
            'JH-NEW-2026005',
        ];
        $oldOrderIds = DB::table('orders')->whereIn('no_resi', $dummyResiList)->pluck('id');
        if ($oldOrderIds->isNotEmpty()) {
            DB::table('proof_payments')->whereIn('order_id', $oldOrderIds)->delete();
            DB::table('order_status')->whereIn('order_id', $oldOrderIds)->delete();
            DB::table('orders')->whereIn('id', $oldOrderIds)->delete();
        }

        $orders = [
            [
                'customer_key' => 'budi',
                'no_resi' => 'JH-EXP-2026001',
                'price' => 110000,
                'weight_item' => 0.75,
                'weight' => 1,
                'postal_fee' => 82500,
                'total_fee' => 82500,
                'date' => $now->copy()->subDays(2)->format('Y-m-d'),
                'transportation_type' => 1, // Udara
                'description' => 'Aksesoris Elektronik & Skincare (Udara Express 750 gram)',
                'info' => 'Paket fragile, simpan di tempat kering',
                'statuses' => [
                    [1, 2, 'Paket diterima di gudang Puri Beta 2 Jakarta (berat aktual 750 gram)'],
                    [2, 2, 'Paket selesai dikemas & masuk karung kargo udara Express'],
                    [3, 1, 'Paket dalam perjalanan penerbangan Jakarta menuju Merauke'],
                ],
                'proof_payment' => null,
            ],
            [
                'customer_key' => 'budi',
                'no_resi' => 'JH-REG-2026002',
                'price' => 85000,
                'weight_item' => 1.25,
                'weight' => 1,
                'postal_fee' => 106250,
                'total_fee' => 106250,
                'date' => $now->copy()->subDays(5)->format('Y-m-d'),
                'transportation_type' => 1, // Udara
                'description' => 'Pakaian & Sepatu Olahraga (Udara Reguler 1.250 gram)',
                'info' => 'Tagihan menunggu pembayaran',
                'statuses' => [
                    [1, 5, 'Paket diterima di gudang Jakarta (berat aktual 1.250 gram)'],
                    [2, 4, 'Paket selesai dikemas untuk jadwal penerbangan Reguler'],
                    [3, 3, 'Paket diberangkatkan via kargo udara menuju Merauke'],
                    [4, 1, 'Paket telah sampai di gudang Jastip Habibi Merauke (Jl. Gak)'],
                ],
                'proof_payment' => null,
            ],
            [
                'customer_key' => 'budi',
                'no_resi' => 'JH-LAUT-2026003',
                'price' => 14000,
                'weight_item' => 5.0,
                'weight' => 1,
                'postal_fee' => 70000,
                'total_fee' => 70000,
                'date' => $now->copy()->subDays(12)->format('Y-m-d'),
                'transportation_type' => 2, // Laut
                'description' => 'Perlengkapan Rumah Tangga (Kapal Laut 5.000 gram)',
                'info' => 'Pembayaran lunas, siap diambil di gudang Merauke',
                'statuses' => [
                    [1, 12, 'Paket diterima di gudang Jakarta (berat aktual 5.000 gram)'],
                    [2, 11, 'Paket selesai dikemas & masuk kontainer kapal laut'],
                    [3, 10, 'Paket dalam pelayaran kapal laut Jakarta – Merauke'],
                    [4, 2, 'Paket tiba di gudang Merauke dalam kondisi baik'],
                    [5, 1, 'Pembayaran transfer BCA telah diverifikasi (Lunas)'],
                    [6, 1, 'Paket sudah siap diambil di gudang Merauke'],
                ],
                'proof_payment' => [
                    'bank' => 'BCA',
                    'is_verified' => 1,
                    'point' => 5,
                ],
            ],
            [
                'customer_key' => 'siti',
                'no_resi' => 'JH-DONE-2026004',
                'price' => 110000,
                'weight_item' => 0.5,
                'weight' => 1,
                'postal_fee' => 55000,
                'total_fee' => 55000,
                'date' => $now->copy()->subDays(7)->format('Y-m-d'),
                'transportation_type' => 1, // Udara
                'description' => 'Kosmetik & Hijab (Udara Express 500 gram)',
                'info' => 'Paket sudah diterima langsung oleh pelanggan',
                'statuses' => [
                    [1, 7, 'Paket diterima di gudang Jakarta (berat aktual 500 gram)'],
                    [2, 6, 'Paket selesai dikemas untuk pengiriman Express'],
                    [3, 5, 'Paket dalam perjalanan udara Jakarta – Merauke'],
                    [4, 3, 'Paket tiba di gudang Merauke'],
                    [5, 2, 'Pembayaran transfer BRI telah diverifikasi'],
                    [6, 2, 'Paket siap diambil'],
                    [7, 1, 'Paket sudah diambil langsung oleh Siti Rahmawati'],
                ],
                'proof_payment' => [
                    'bank' => 'BRI',
                    'is_verified' => 1,
                    'point' => 5,
                ],
            ],
            [
                'customer_key' => 'andi',
                'no_resi' => 'JH-NEW-2026005',
                'price' => 85000,
                'weight_item' => 0.35,
                'weight' => 1,
                'postal_fee' => 29750,
                'total_fee' => 29750,
                'date' => $now->format('Y-m-d'),
                'transportation_type' => 1, // Udara
                'description' => 'Sparepart HP (Udara Reguler 350 gram)',
                'info' => 'Baru masuk gudang Jakarta hari ini',
                'statuses' => [
                    [1, 0, 'Paket baru diterima di gudang Puri Beta 2 Jakarta (berat aktual 350 gram)'],
                ],
                'proof_payment' => null,
            ],
        ];

        foreach ($orders as $item) {
            $customerId = $customerIds[$item['customer_key']];
            $orderId = DB::table('orders')->insertGetId([
                'customer_id' => $customerId,
                'subdivision_id_from' => $jakartaId,
                'subdivision_id' => $meraukeId,
                'user_id' => $adminId,
                'no_resi' => $item['no_resi'],
                'price' => $item['price'],
                'weight_item' => $item['weight_item'],
                'weight' => $item['weight'],
                'postal_fee' => $item['postal_fee'],
                'total_fee' => $item['total_fee'],
                'date' => $item['date'],
                'transportation_type' => $item['transportation_type'],
                'description' => $item['description'],
                'is_send_bill' => false,
                'info' => $item['info'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach ($item['statuses'] as [$statusId, $daysAgo, $desc]) {
                $ts = $now->copy()->subDays($daysAgo);
                DB::table('order_status')->insert([
                    'user_id' => $adminId,
                    'order_id' => $orderId,
                    'status_id' => $statusId,
                    'date' => $ts->format('Y-m-d'),
                    'description' => $desc,
                    'created_at' => $ts,
                    'updated_at' => $ts,
                ]);
            }

            if ($item['proof_payment']) {
                DB::table('proof_payments')->insert([
                    'customer_id' => $customerId,
                    'order_id' => $orderId,
                    'user_id' => $adminId,
                    'foto' => 'dummy_bukti.jpg',
                    'bank' => $item['proof_payment']['bank'],
                    'is_verified' => $item['proof_payment']['is_verified'],
                    'point' => $item['proof_payment']['point'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
