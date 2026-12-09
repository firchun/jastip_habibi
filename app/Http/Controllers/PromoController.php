<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::latest()->get();

        return view('pages/promo/index', [
            'page_title' => 'Manajemen Promo',
            'page_description' => 'Kelola promo potongan harga berdasarkan berat paket',
            'promos' => $promos,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|integer|min:1',
            'max_discount' => 'nullable|integer|min:0',
            'min_weight' => 'required|numeric|min:0',
            'max_weight' => 'nullable|numeric|gte:min_weight',
            'transportation_type' => 'nullable|in:1,2',
            'quota' => 'nullable|integer|min:1',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        if ($validated['discount_type'] === 'percent' && $validated['discount_value'] > 100) {
            $validated['discount_value'] = 100;
        }

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['show_on_public'] = $request->boolean('show_on_public', true);
        $validated['created_by'] = Auth::id();

        Promo::create($validated);

        alert()->success('Promo berhasil ditambahkan', 'Berhasil');

        return redirect()->route('promo.index');
    }

    public function update(Request $request, $id)
    {
        $promo = Promo::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|integer|min:1',
            'max_discount' => 'nullable|integer|min:0',
            'min_weight' => 'required|numeric|min:0',
            'max_weight' => 'nullable|numeric|gte:min_weight',
            'transportation_type' => 'nullable|in:1,2',
            'quota' => 'nullable|integer|min:1',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        if ($validated['discount_type'] === 'percent' && $validated['discount_value'] > 100) {
            $validated['discount_value'] = 100;
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['show_on_public'] = $request->boolean('show_on_public');

        $promo->update($validated);

        alert()->success('Promo berhasil diperbarui', 'Berhasil');

        return redirect()->route('promo.index');
    }

    public function toggleStatus($id)
    {
        $promo = Promo::findOrFail($id);
        $promo->is_active = !$promo->is_active;
        $promo->save();

        alert()->success('Status promo berhasil diubah', 'Berhasil');

        return redirect()->route('promo.index');
    }

    public function destroy($id)
    {
        $promo = Promo::findOrFail($id);
        $promo->delete();

        alert()->success('Promo berhasil dihapus', 'Berhasil');

        return redirect()->route('promo.index');
    }

    /**
     * Daftar promo aktif untuk dropdown form Input Paket Baru (khusus Admin).
     */
    public function activeApi(Request $request)
    {
        $query = Promo::active()->orderBy('min_weight', 'asc');

        if ($request->filled('transportation_type')) {
            $type = (int) $request->input('transportation_type');
            $query->where(function ($q) use ($type) {
                $q->whereNull('transportation_type')
                    ->orWhere('transportation_type', $type);
            });
        }

        return response()->json([
            'success' => true,
            'data' => $query->get(),
        ]);
    }
}
