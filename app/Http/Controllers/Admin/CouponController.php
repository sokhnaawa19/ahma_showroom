<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        return view('admin.coupons', ['coupons' => Coupon::latest()->paginate(30)]);
    }

    public function store(Request $request)
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);

        $data = $request->validate([
            'code' => ['required', 'string', 'max:40', 'regex:/^[A-Z0-9-]+$/', 'unique:coupons,code'],
            'type' => ['required', 'in:pourcentage,montant'],
            'value' => ['required', 'integer', 'min:1', $request->input('type') === 'pourcentage' ? 'max:90' : 'max:5000000'],
            'min_amount' => ['nullable', 'integer', 'min:0'],
            'ends_at' => ['nullable', 'date'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
        ]);

        $data['min_amount'] = (int) ($data['min_amount'] ?? 0);
        Coupon::create($data);

        return back()->with('succes', 'Code promo créé.');
    }

    public function toggle(Coupon $coupon)
    {
        $coupon->update(['active' => ! $coupon->active]);

        return back();
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();

        return back()->with('succes', 'Code promo supprimé.');
    }
}
