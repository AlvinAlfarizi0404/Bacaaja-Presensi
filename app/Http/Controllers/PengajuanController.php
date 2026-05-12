<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengajuanController extends Controller
{
    public function index()
    {
        $pengajuans = auth()->user()->pengajuans()->latest()->get();
        return view('user.pengajuan.index', compact('pengajuans'));
    }

    public function create()
    {
        return view('user.pengajuan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_pengajuan' => 'required|in:izin,sakit,cuti',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'keterangan' => 'required|string|min:10',
            'bukti_file' => $request->jenis_pengajuan === 'sakit' ? 'required|image|mimes:jpeg,png,jpg|max:2048' : 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'jenis_pengajuan.required' => 'Jenis pengajuan harus dipilih.',
            'jenis_pengajuan.in' => 'Jenis pengajuan tidak valid.',
            'tanggal_mulai.required' => 'Tanggal mulai harus diisi.',
            'tanggal_selesai.required' => 'Tanggal selesai harus diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'keterangan.required' => 'Keterangan harus diisi.',
            'keterangan.min' => 'Keterangan minimal 10 karakter.',
            'bukti_file.required' => 'Bukti file (Surat Dokter) wajib diunggah untuk pengajuan sakit.',
            'bukti_file.image' => 'File harus berupa gambar.',
            'bukti_file.mimes' => 'Format gambar harus jpeg, png, atau jpg.',
            'bukti_file.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();
        $data['status'] = 'pending';

        if ($request->hasFile('bukti_file')) {
            $filename = time() . '_' . $request->file('bukti_file')->getClientOriginalName();
            $request->file('bukti_file')->storeAs('public/bukti_pengajuan', $filename);
            $data['bukti_file'] = $filename;
        }

        Pengajuan::create($data);

        return redirect()->route('pengajuan.index')->with('success', 'Pengajuan berhasil dikirim!');
    }
}
