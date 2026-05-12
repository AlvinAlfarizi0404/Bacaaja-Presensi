<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\Notification;
use Illuminate\Http\Request;

class AdminPengajuanController extends Controller
{
    public function index()
    {
        $pengajuans = Pengajuan::with('user')->latest()->get();
        return view('superadmin.pengajuan.index', compact('pengajuans'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak',
        ]);

        $pengajuan = Pengajuan::findOrFail($id);
        $pengajuan->status = $request->status;
        $pengajuan->save();

        // Create notification for employee
        $message = "Pengajuan " . ucfirst($pengajuan->jenis_pengajuan) . " Anda untuk tanggal " . 
                   \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->format('d/m/Y') . 
                   " telah " . $pengajuan->status . " oleh Admin.";

        Notification::create([
            'user_id' => $pengajuan->user_id,
            'message' => $message,
        ]);

        return redirect()->back()->with('success', 'Status pengajuan berhasil diperbarui!');
    }
}
