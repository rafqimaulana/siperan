<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GPSData;

class GPSController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'speed' => 'nullable|numeric',
            'satellites' => 'nullable|integer',
        ]);

        $gpsData = GPSData::create($data);

        return response()->json([
            'message' => 'GPS data saved successfully!',
            'data' => $gpsData
        ]);
    }

    public function latest()
    {
        return response()->json(GPSData::latest()->take(10)->get());
    }
}
