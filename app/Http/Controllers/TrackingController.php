<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function show()
    {
        return view('tracking', ['order' => null, 'searched' => false]);
    }

    public function find(Request $request)
    {
        $data = $request->validate([
            'reference' => ['required', 'string', 'max:20'],
            'phone' => ['required', 'string', 'max:25'],
        ]);

        $order = Order::with('items')
            ->where('reference', strtoupper(trim($data['reference'])))
            ->where('phone', Order::normalizePhone($data['phone']))
            ->first();

        return view('tracking', ['order' => $order, 'searched' => true]);
    }
}
