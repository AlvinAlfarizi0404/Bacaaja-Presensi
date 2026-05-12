<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardAdminController extends Controller
{
    public function index()
    {
        $today = now()->format('Y-m-d');

        $karyawanTerlambat = \App\Models\Absensi::with('user')
            ->whereDate('tanggal', $today)
            ->where('status', 'terlambat')
            ->get();

        $totalKaryawan = \App\Models\User::where('role', 'user')->count();
        $totalHadirHariIni = \App\Models\Absensi::where('tanggal', $today)
            ->whereIn('status', ['hadir', 'terlambat'])
            ->count();
            
        $totalTelatHariIni = $karyawanTerlambat->count();
        
        $totalTidakHadirHariIni = \App\Models\Absensi::where('tanggal', $today)
            ->whereIn('status', ['alfa', 'izin', 'sakit'])
            ->count();
            
        // Calculate telat percentage
        $telatPercentage = $totalHadirHariIni > 0 ? round(($totalTelatHariIni / $totalHadirHariIni) * 100) : 0;

        $pendingPengajuans = \App\Models\Pengajuan::with('user')
            ->where('status', 'pending')
            ->latest()
            ->take(3)
            ->get();
            
        $pendingCount = \App\Models\Pengajuan::where('status', 'pending')->count();

        return view('superadmin.dashboardadmin', compact(
            'karyawanTerlambat', 
            'totalKaryawan', 
            'totalHadirHariIni', 
            'totalTelatHariIni', 
            'totalTidakHadirHariIni', 
            'telatPercentage',
            'pendingPengajuans',
            'pendingCount'
        ));
    }
}
