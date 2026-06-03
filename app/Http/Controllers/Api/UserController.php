<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Challenge;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class UserController extends Controller
{
    public function store(Request $req)
    {
        $user = new User();
        $user->name = $req->name;
        $user->email = $req->email;
        $user->password = Hash::make($req->password);
        $user->latitude = $req->latitude;
        $user->longitude = $req->longitude;
        $user->gender = $req->gender;
        $user->save();
        return response()->json([
            'success' => true,
            'data' => $user
        ], 201);
    }

    public function store_challange(Request $req)
    {
        $challenge = new Challenge();

        $challenge->user_id = auth()->id();;
        $challenge->challenge_type = $req->challenge_type;
        $challenge->target_distance_km = $req->target_distance_km;

        $challenge->food_item = $req->food_item;
        $challenge->food_calories = $req->food_calories;

        $challenge->distance_covered_km = $req->distance_covered_km;
        $challenge->calories_burned = $req->calories_burned;
        $challenge->duration_seconds = $req->duration_seconds;

        $challenge->completed = $req->completed ?? false;
        $challenge->remaining_km = $req->remaining_km;

        $challenge->start_latitude = $req->start_latitude;
        $challenge->start_longitude = $req->start_longitude;
        $challenge->end_latitude = $req->end_latitude;
        $challenge->end_longitude = $req->end_longitude;

        $challenge->user_weight_kg = $req->user_weight_kg;
        $challenge->started_at = $req->started_at;
        $challenge->completed_at = $req->completed_at;

        $challenge->save();

        return response()->json([
            'success' => true,
            'data' => $challenge
        ], 201);
    }


  public function userDashboard(Request $request)
{
    try {
        $user = auth()->user();

        // ========================
        // Challenges List
        // ========================
        $challenges = Challenge::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // ========================
        // Weekly Stats
        // ========================
        $weekly = Challenge::where('user_id', $user->id)
            ->whereBetween('created_at', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])
            ->selectRaw('
                SUM(distance_covered_km) as total_km,
                SUM(calories_burned) as total_calories,
                COUNT(id) as total_sessions
            ')
            ->first();

        // ========================
        // Monthly Stats
        // ========================
        $monthly = Challenge::where('user_id', $user->id)
            ->whereBetween('created_at', [
                Carbon::now()->startOfMonth(),
                Carbon::now()->endOfMonth()
            ])
            ->selectRaw('
                SUM(distance_covered_km) as total_km,
                SUM(calories_burned) as total_calories,
                COUNT(id) as total_sessions
            ')
            ->first();

        return response()->json([
            'status' => true,
            'message' => 'Dashboard data fetched successfully',

            'data' => [
                   'user' => $user,
                'challenges' => $challenges,

                'weekly' => [
                    'total_km' => round($weekly->total_km ?? 0, 2),
                    'total_calories' => round($weekly->total_calories ?? 0, 2),
                    'total_sessions' => $weekly->total_sessions ?? 0,
                ],

                'monthly' => [
                    'total_km' => round($monthly->total_km ?? 0, 2),
                    'total_calories' => round($monthly->total_calories ?? 0, 2),
                    'total_sessions' => $monthly->total_sessions ?? 0,
                ]
            ]

        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Something went wrong',
            'error' => $e->getMessage()
        ], 500);
    }
}
}
