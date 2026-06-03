<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class CouponController extends Controller
{

    public function index()
    {
        $restaurants = Restaurant::all();
        return response()->json($restaurants);
    }

    public function store_resturnat(Request $request)
    {
        $Restaurant = new Restaurant();
        $Restaurant->name = $request->name;
        $Restaurant->discount_offer = $request->discount_offer;
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = Str::random(20) . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('restaurants'), $filename);

            $Restaurant->logo = 'restaurants/' . $filename;
        }

        if ($request->hasFile('background_image')) {
            $file = $request->file('background_image');
            $filename = Str::random(20) . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('restaurants'), $filename);

            $Restaurant->background_image = 'restaurants/' . $filename;
        }
        // return $Restaurant;
        $Restaurant->save();

        return response()->json([
            'message' => 'Restaurant created successfully',
            'data' => $Restaurant
        ], 201);
    }

    public function store(Request $request)
    {
        $coupons = new Coupon();
        $coupons->user_id = $request->user_id;
        $coupons->restaurant_id = $request->resturant_id;
        $coupons->coupon_code = strtoupper(Str::random(8));
        $coupons->save();
        return response()->json([
            'message' => 'Coupon generated successfully',
            'data' => $coupons
        ], 201);
    }

     public function markAsUsed($id)
    {
        $coupon = Coupon::findOrFail($id);

        if ($coupon->is_used) {
            return response()->json([
                'message' => 'Coupon already used'
            ], 400);
        }

        $coupon->update([
            'is_used' => true,
            'used_at' => now()
        ]);

        return response()->json([
            'message' => 'Coupon marked as used',
            'data' => $coupon
        ]);
    }
}
