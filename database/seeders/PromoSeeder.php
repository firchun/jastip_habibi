<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Promo;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PromoSeeder extends Seeder
{
    public function run()
    {
        $adminId = DB::table('users')->where('role', 1)->value('id') ?? 1;
        $today = Carbon::today();

        $promoUdara = Promo::updateOrCreate(
            ['name' => 'Promo Udara Hemat ≥ 2 Kg'],
            [
                'description' => 'Nikmati potongan 10% ongkos kirim jalur Udara untuk pengiriman paket minimal 2 Kg.',
                'discount_type' => 'percent',
                'discount_value' => 10,
                'max_discount' => 50000,
                'min_weight' => 2.0,
                'max_weight' => null,
                'transportation_type' => 1,
                'quota' => null,
                'start_date' => $today->copy()->subDays(1)->format('Y-m-d'),
                'end_date' => $today->copy()->addMonths(2)->format('Y-m-d'),
                'is_active' => true,
                'show_on_public' => true,
                'created_by' => $adminId,
            ]
        );

        $promoLaut = Promo::updateOrCreate(
            ['name' => 'Promo Kapal Laut ≥ 5 Kg'],
            [
                'description' => 'Hemat 15% untuk pengiriman paket besar via Kapal Laut mulai berat 5 Kg.',
                'discount_type' => 'percent',
                'discount_value' => 15,
                'max_discount' => 75000,
                'min_weight' => 5.0,
                'max_weight' => null,
                'transportation_type' => 2,
                'quota' => 100,
                'start_date' => $today->copy()->subDays(1)->format('Y-m-d'),
                'end_date' => $today->copy()->addMonths(2)->format('Y-m-d'),
                'is_active' => true,
                'show_on_public' => true,
                'created_by' => $adminId,
            ]
        );

        // Terapkan Promo Kapal Laut ke dummy resi JH-LAUT-2026003 (5 Kg) untuk uji coba tampilan customer
        $dummyLaut = Order::where('no_resi', 'JH-LAUT-2026003')->first();
        if ($dummyLaut) {
            $calc = $promoLaut->calculateDiscount((int) $dummyLaut->postal_fee, (float) $dummyLaut->weight_item, (int) $dummyLaut->transportation_type);
            $dummyLaut->update([
                'promo_id' => $promoLaut->id,
                'discount_amount' => $calc['discount_amount'],
                'discount_percent' => $calc['discount_percent'],
                'total_fee' => max(0, (int) $dummyLaut->postal_fee - $calc['discount_amount']),
            ]);
            if ($promoLaut->used_count < 1) {
                $promoLaut->update(['used_count' => 1]);
            }
        }
    }
}
