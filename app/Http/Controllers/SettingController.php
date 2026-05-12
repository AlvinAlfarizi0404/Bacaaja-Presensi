<?php

namespace App\Http\Controllers;

use App\Models\LocationSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $setting = LocationSetting::getActive() ?? new LocationSetting([
            'nama_lokasi'     => 'Kantor Pusat',
            'latitude'        => -6.200000,
            'longitude'       => 106.816666,
            'radius_meter'    => 100,
            'is_active'       => true,
            'jam_masuk_batas' => '08:00:00',
            'toleransi_menit' => 0,
            'jam_keluar_batas'=> '17:00:00',
        ]);

        return view('superadmin.setting.index', compact('setting'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lokasi'      => 'required|string|max:255',
            'latitude'         => 'required|numeric|between:-90,90',
            'longitude'        => 'required|numeric|between:-180,180',
            'radius_meter'     => 'required|integer|min:10|max:10000',
            'jam_masuk_batas'  => 'required|date_format:H:i',
            'toleransi_menit'  => 'required|integer|min:0|max:120',
            'jam_keluar_batas' => 'required|date_format:H:i',
        ], [
            'nama_lokasi.required'     => 'Nama lokasi wajib diisi.',
            'latitude.required'        => 'Latitude wajib diisi.',
            'latitude.between'         => 'Latitude tidak valid (-90 s/d 90).',
            'longitude.required'       => 'Longitude wajib diisi.',
            'longitude.between'        => 'Longitude tidak valid (-180 s/d 180).',
            'radius_meter.required'    => 'Radius wajib diisi.',
            'radius_meter.min'         => 'Radius minimal 10 meter.',
            'radius_meter.max'         => 'Radius maksimal 10.000 meter.',
            'jam_masuk_batas.required' => 'Batas jam masuk wajib diisi.',
            'jam_masuk_batas.date_format' => 'Format jam masuk tidak valid (HH:MM).',
            'toleransi_menit.required' => 'Toleransi menit wajib diisi.',
            'toleransi_menit.min'      => 'Toleransi minimal 0 menit.',
            'toleransi_menit.max'      => 'Toleransi maksimal 120 menit.',
            'jam_keluar_batas.required'=> 'Jam keluar wajib diisi.',
            'jam_keluar_batas.date_format' => 'Format jam keluar tidak valid (HH:MM).',
        ]);

        // Nonaktifkan semua setting lama
        LocationSetting::query()->update(['is_active' => false]);

        LocationSetting::updateOrCreate(
            ['id' => $request->input('setting_id')],
            [
                'nama_lokasi'      => $request->nama_lokasi,
                'latitude'         => $request->latitude,
                'longitude'        => $request->longitude,
                'radius_meter'     => $request->radius_meter,
                'is_active'        => true,
                'jam_masuk_batas'  => $request->jam_masuk_batas . ':00',
                'toleransi_menit'  => $request->toleransi_menit,
                'jam_keluar_batas' => $request->jam_keluar_batas . ':00',
            ]
        );

        return redirect()->route('superadmin.setting')
            ->with('success', 'Pengaturan berhasil disimpan!');
    }
}
