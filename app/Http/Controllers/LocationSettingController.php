<?php

namespace App\Http\Controllers;

use App\Models\LocationSetting;
use Illuminate\Http\Request;

class LocationSettingController extends Controller
{
    public function index()
    {
        $setting = LocationSetting::getActive() ?? new LocationSetting([
            'nama_lokasi'  => 'Kantor Pusat',
            'latitude'     => -6.200000,
            'longitude'    => 106.816666,
            'radius_meter' => 100,
            'is_active'    => true,
        ]);

        return view('superadmin.setting.lokasi', compact('setting'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lokasi'  => 'required|string|max:255',
            'latitude'     => 'required|numeric|between:-90,90',
            'longitude'    => 'required|numeric|between:-180,180',
            'radius_meter' => 'required|integer|min:10|max:10000',
        ], [
            'nama_lokasi.required'  => 'Nama lokasi wajib diisi.',
            'latitude.required'     => 'Latitude wajib diisi.',
            'latitude.between'      => 'Latitude tidak valid.',
            'longitude.required'    => 'Longitude wajib diisi.',
            'longitude.between'     => 'Longitude tidak valid.',
            'radius_meter.required' => 'Radius wajib diisi.',
            'radius_meter.min'      => 'Radius minimal 10 meter.',
            'radius_meter.max'      => 'Radius maksimal 10.000 meter.',
        ]);

        // Nonaktifkan semua setting lama
        LocationSetting::query()->update(['is_active' => false]);

        // Simpan atau perbarui setting aktif
        LocationSetting::updateOrCreate(
            ['id' => $request->input('setting_id')],
            [
                'nama_lokasi'  => $request->nama_lokasi,
                'latitude'     => $request->latitude,
                'longitude'    => $request->longitude,
                'radius_meter' => $request->radius_meter,
                'is_active'    => true,
            ]
        );

        return redirect()->route('superadmin.setting.lokasi')
            ->with('success', 'Setting lokasi absen berhasil disimpan!');
    }
}
