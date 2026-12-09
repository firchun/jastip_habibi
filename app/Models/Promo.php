<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'discount_type',
        'discount_value',
        'max_discount',
        'min_weight',
        'max_weight',
        'transportation_type',
        'quota',
        'used_count',
        'start_date',
        'end_date',
        'is_active',
        'show_on_public',
        'created_by',
    ];

    protected $casts = [
        'discount_value' => 'integer',
        'max_discount' => 'integer',
        'min_weight' => 'float',
        'max_weight' => 'float',
        'transportation_type' => 'integer',
        'quota' => 'integer',
        'used_count' => 'integer',
        'is_active' => 'boolean',
        'show_on_public' => 'boolean',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class, 'promo_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Promo aktif, masih dalam rentang tanggal, dan kuota masih tersedia.
     */
    public function scopeActive($query)
    {
        $today = Carbon::today()->format('Y-m-d');

        return $query->where('is_active', true)
            ->where(function ($q) use ($today) {
                $q->whereNull('start_date')->orWhere('start_date', '<=', $today);
            })
            ->where(function ($q) use ($today) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', $today);
            })
            ->where(function ($q) {
                $q->whereNull('quota')->orWhereColumn('used_count', '<', 'quota');
            });
    }

    /**
     * Promo yang boleh tampil di halaman publik tanpa login.
     */
    public function scopePublicVisible($query)
    {
        return $query->where('show_on_public', true);
    }

    /**
     * Cek apakah promo sedang aktif (status, tanggal, kuota).
     */
    public function isCurrentlyActive(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $today = Carbon::today()->format('Y-m-d');
        if ($this->start_date && $this->start_date > $today) {
            return false;
        }
        if ($this->end_date && $this->end_date < $today) {
            return false;
        }
        if (!is_null($this->quota) && $this->used_count >= $this->quota) {
            return false;
        }

        return true;
    }

    /**
     * Cek kelayakan promo berdasarkan berat (Kg) & jalur transportasi.
     */
    public function isEligible(float $weightKg, ?int $transportationType = null): bool
    {
        if (!$this->isCurrentlyActive()) {
            return false;
        }

        if ($weightKg < (float) $this->min_weight) {
            return false;
        }

        if (!is_null($this->max_weight) && $weightKg > (float) $this->max_weight) {
            return false;
        }

        if (!is_null($this->transportation_type) && !is_null($transportationType)) {
            if ((int) $this->transportation_type !== (int) $transportationType) {
                return false;
            }
        }

        return true;
    }

    /**
     * Hitung nominal potongan (Rp) dan persentase hemat efektif (%) dari postal_fee.
     */
    public function calculateDiscount(int $postalFee, float $weightKg, ?int $transportationType = null): array
    {
        if ($postalFee <= 0 || !$this->isEligible($weightKg, $transportationType)) {
            return [
                'discount_amount' => 0,
                'discount_percent' => 0.0,
            ];
        }

        if ($this->discount_type === 'percent') {
            $rawDiscount = (int) round($postalFee * ($this->discount_value / 100));
            if (!is_null($this->max_discount) && $this->max_discount > 0) {
                $rawDiscount = min($rawDiscount, $this->max_discount);
            }
            $discountAmount = min($rawDiscount, $postalFee);
        } else {
            $discountAmount = min((int) $this->discount_value, $postalFee);
        }

        $discountPercent = $postalFee > 0
            ? round(($discountAmount / $postalFee) * 100, 1)
            : 0.0;

        return [
            'discount_amount' => max(0, $discountAmount),
            'discount_percent' => $discountPercent,
        ];
    }

    /**
     * Label syarat berat yang ramah dibaca pelanggan.
     */
    public function getWeightLabelAttribute(): string
    {
        $min = rtrim(rtrim(number_format((float) $this->min_weight, 2, ',', '.'), '0'), ',');
        if (!is_null($this->max_weight)) {
            $max = rtrim(rtrim(number_format((float) $this->max_weight, 2, ',', '.'), '0'), ',');
            return "Berat {$min} – {$max} Kg";
        }
        return "Minimal {$min} Kg";
    }

    /**
     * Label jalur transportasi.
     */
    public function getTransportLabelAttribute(): string
    {
        if ((int) $this->transportation_type === 1) {
            return 'Udara';
        }
        if ((int) $this->transportation_type === 2) {
            return 'Laut';
        }
        return 'Semua Jalur';
    }
}
