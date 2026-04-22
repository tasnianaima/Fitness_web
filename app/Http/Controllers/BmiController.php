<?php

namespace App\Http\Controllers;

use App\Models\Bmi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BmiController extends Controller
{
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'message' => 'Please login first to save BMI.'
            ], 401);
        }

        $validated = $request->validate([
            'height' => 'required|numeric|min:1',
            'weight' => 'required|numeric|min:1',
        ]);

        $heightMeter = $validated['height'] / 100;
        $bmiValue = $validated['weight'] / ($heightMeter * $heightMeter);

        if ($bmiValue < 18.5) {
            $status = 'Underweight';
        } elseif ($bmiValue <= 24.9) {
            $status = 'Healthy';
        } elseif ($bmiValue <= 29.9) {
            $status = 'Overweight';
        } else {
            $status = 'Obese';
        }

        $bmi = Bmi::create([
            'user_id' => Auth::id(),
            'height' => $validated['height'],
            'weight' => $validated['weight'],
            'bmi' => round($bmiValue, 2),
            'status' => $status,
        ]);

        return response()->json([
            'message' => 'BMI saved successfully',
            'data' => $bmi,
        ]);
    }
}