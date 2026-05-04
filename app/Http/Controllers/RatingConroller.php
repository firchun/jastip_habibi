<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Rating;
use Illuminate\Http\Request;

class RatingConroller extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'nullable|exists:customers,id',
            'rating' => 'required|integer|min:1|max:5',
            'ulasan' => 'nullable|string',
            'pekerjaan' => 'nullable|string|max:255',
            'nama' => 'nullable|string|max:255',
        ]);
        
        $customer = Customer::find($request->customer_id);
        if($customer){
            $nama = $customer->name;
        }else{
            $nama =  $request->nama ?? 'Customer';
        }

        Rating::create([
            'user_id' => $request->customer_id,
            'rating' => $request->rating,
            'ulasan' => $request->ulasan,
            'pekerjaan' => $request->pekerjaan ?? '-',
            'nama' => $nama,
        ]);

        return redirect()->back()->with('success', 'Terima kasih atas ulasannya!');
    }
}
