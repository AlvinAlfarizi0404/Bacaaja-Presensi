<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\LocationSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardUserController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $today = Carbon::today()->toDateString();

        $todayAttendance = Absensi::where('user_id', $user->id)
            ->where('tanggal', $today)
            ->first();

        $attendanceHistory = Absensi::where('user_id', $user->id)
            ->orderBy('tanggal', 'desc')
            ->take(10)
            ->get();

        // Pass location setting so client-side JS can validate geofence
        $locationSetting = LocationSetting::getActive();

        return view('user.dashboarduser', compact('todayAttendance', 'attendanceHistory', 'locationSetting'));
    }
}
