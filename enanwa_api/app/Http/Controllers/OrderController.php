<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price_per_kg' => 'required|numeric|min:0',
            'address' => 'required|array',
            'address.name' => 'required|string',
            'address.phone' => 'required|string',
            'address.address' => 'required|string',
            'payment_method' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $subtotal = 0;
        foreach ($request->items as $item) {
            $subtotal += $item['price_per_kg'] * $item['quantity'];
        }
        $taxes = $subtotal * 0.18; // TVA démo
        $delivery = 1200; // Forfait démo
        $total = $subtotal + $taxes + $delivery;

        return response()->json([
            'success' => true,
            'order_id' => (string) Str::uuid(),
            'amount' => $total,
            'currency' => 'FCFA',
            'status' => 'paid',
        ], 200);
    }
}
