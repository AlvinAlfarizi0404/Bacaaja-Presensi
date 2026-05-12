<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date', Carbon::today()->toDateString());
        
        // Get attendance for all active employees for specifically this date
        $absensis = Absensi::with('user')
            ->where('tanggal', $date)
            ->get();

        $employees = User::where('role', 'karyawan')->get();

        return view('superadmin.absensi.index', compact('absensis', 'employees', 'date'));
    }

    public function storeManual(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'jam_masuk' => 'required',
            'jam_keluar' => 'nullable',
            'status' => 'required|in:hadir,terlambat,alfa,izin,sakit',
            'catatan' => 'nullable|string',
        ]);

        $attendance = Absensi::updateOrCreate(
            [
                'user_id' => $request->user_id,
                'tanggal' => $request->tanggal,
            ],
            [
                'jam_masuk' => $request->jam_masuk,
                'jam_keluar' => $request->jam_keluar,
                'status' => $request->status,
                'catatan' => $request->catatan . ' (Manual by Admin)',
            ]
        );

        return back()->with('success', 'Data absensi berhasil diperbarui secara manual.');
    }
}
