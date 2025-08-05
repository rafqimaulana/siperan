<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class MonitoringController extends Controller
{
    public function index()
    {
        $kendaraans = [
            // [
            //     'nama' => 'NEW ROCKY 1.0 R AT',
            //     'plat_nomor' => 'KT 7020 AD',
            //     'latitude' => -0.5032,
            //     'longitude' => 117.1548,
            // ],
            // [
            //     'nama' => 'NEW ROCKY 1.2 X MT',
            //     'plat_nomor' => 'KT 3541 AB',
            //     'latitude' => -0.5050,
            //     'longitude' => 117.1520,
            // ],
            // [
            //     'nama' => 'ALL NEW XENIA 1.3 R MT ADS',
            //     'plat_nomor' => 'KT 1789 AZ',
            //     'latitude' => -0.5005,
            //     'longitude' => 117.1582,
            // ]
        ];

        return view('admin.monitoring.index', compact('kendaraans'));
    }

        public function latest()
    {
        return response()->json(Lokasi::latest()->take(10)->get());
    }
}
