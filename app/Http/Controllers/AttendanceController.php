<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\LocationSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    /**
     * Menghitung jarak antara dua koordinat menggunakan formula Haversine.
     * Mengembalikan jarak dalam satuan meter.
     */
    private function haversineDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000; // meter

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2)
           + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
           * sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    public function clockIn(Request $request)
    {
        $user  = auth()->user();
        $today = Carbon::today()->toDateString();
        $now   = Carbon::now();

        // Cek sudah absen hari ini
        $attendance = Absensi::where('user_id', $user->id)
            ->where('tanggal', $today)
            ->first();

        if ($attendance) {
            return back()->with('error', 'Anda sudah melakukan absen masuk hari ini.');
        }

        // Validasi input koordinat
        $request->validate([
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ], [
            'latitude.required'  => 'Lokasi GPS tidak terdeteksi. Izinkan akses lokasi di browser Anda.',
            'longitude.required' => 'Lokasi GPS tidak terdeteksi. Izinkan akses lokasi di browser Anda.',
        ]);

        $userLat = (float) $request->latitude;
        $userLng = (float) $request->longitude;

        // Ambil setting lokasi aktif
        $locationSetting = LocationSetting::getActive();

        if (!$locationSetting) {
            // Jika admin belum setting lokasi, izinkan absen tanpa validasi lokasi
            // (opsional: bisa juga di-block dengan return error)
        } else {
            $distance = $this->haversineDistance(
                $locationSetting->latitude,
                $locationSetting->longitude,
                $userLat,
                $userLng
            );

            if ($distance > $locationSetting->radius_meter) {
                $distanceFormatted = number_format($distance, 0, ',', '.');
                $radiusFormatted   = number_format($locationSetting->radius_meter, 0, ',', '.');
                return back()->with(
                    'error',
                    "Anda berada di luar area absen. Jarak Anda: {$distanceFormatted} m dari {$locationSetting->nama_lokasi} (radius: {$radiusFormatted} m)."
                );
            }
        }

        // Tentukan status berdasarkan setting jam masuk dari database
        $status = 'hadir';
        if ($locationSetting && $locationSetting->jam_masuk_batas) {
            $batasJam  = Carbon::createFromFormat('H:i:s', $locationSetting->jam_masuk_batas)->setDate($now->year, $now->month, $now->day);
            $batasTelat = $batasJam->copy()->addMinutes($locationSetting->toleransi_menit ?? 0);
            if ($now->gt($batasTelat)) {
                $status = 'terlambat';
            }
        } else {
            // Fallback jika belum ada setting: terlambat setelah 08:00
            if ($now->hour >= 8 && $now->minute > 0) {
                $status = 'terlambat';
            }
        }

        Absensi::create([
            'user_id'   => $user->id,
            'tanggal'   => $today,
            'jam_masuk' => $now->toTimeString(),
            'status'    => $status,
            'latitude'  => $userLat,
            'longitude' => $userLng,
        ]);

        return back()->with('success', 'Berhasil Absen Masuk! Selamat bekerja 👋');
    }

    public function clockOut(Request $request)
    {
        $user  = auth()->user();
        $today = Carbon::today()->toDateString();
        $now   = Carbon::now();

        $attendance = Absensi::where('user_id', $user->id)
            ->where('tanggal', $today)
            ->first();

        if (!$attendance) {
            return back()->with('error', 'Silahkan melakukan absen masuk terlebih dahulu.');
        }

        if ($attendance->jam_keluar) {
            return back()->with('error', 'Anda sudah melakukan absen keluar hari ini.');
        }

        // Validasi input koordinat
        $request->validate([
            'latitude'     => 'required|numeric',
            'longitude'    => 'required|numeric',
            'status_tugas' => 'required|in:selesai,revisi,belum_selesai',
            'bukti_foto'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'link_tugas'   => 'nullable|url',
        ], [
            'latitude.required'     => 'Lokasi GPS tidak terdeteksi. Izinkan akses lokasi di browser Anda.',
            'longitude.required'    => 'Lokasi GPS tidak terdeteksi. Izinkan akses lokasi di browser Anda.',
            'status_tugas.required' => 'Status pekerjaan wajib dipilih.',
            'status_tugas.in'       => 'Status pekerjaan tidak valid.',
            'bukti_foto.image'      => 'File harus berupa gambar.',
            'bukti_foto.max'        => 'Ukuran foto maksimal 5 MB.',
            'link_tugas.url'        => 'Format link tidak valid. Gunakan URL lengkap (https://...).',
        ]);

        // Wajib isi minimal salah satu bukti
        if (!$request->hasFile('bukti_foto') && empty($request->link_tugas)) {
            return back()->withInput()->with('error', 'Wajib melampirkan bukti pekerjaan: unggah foto ATAU isi link hasil kerja.');
        }

        $userLat = (float) $request->latitude;
        $userLng = (float) $request->longitude;

        // Validasi geofencing saat absen keluar
        $locationSetting = LocationSetting::getActive();
        if ($locationSetting) {
            $distance = $this->haversineDistance(
                $locationSetting->latitude,
                $locationSetting->longitude,
                $userLat,
                $userLng
            );

            if ($distance > $locationSetting->radius_meter) {
                $distanceFormatted = number_format($distance, 0, ',', '.');
                $radiusFormatted   = number_format($locationSetting->radius_meter, 0, ',', '.');
                return back()->withInput()->with(
                    'error',
                    "Absen keluar gagal. Anda berada di luar area ({$distanceFormatted} m dari {$locationSetting->nama_lokasi}, radius: {$radiusFormatted} m)."
                );
            }
        }

        // Simpan foto bukti jika ada
        $fotoPath = null;
        if ($request->hasFile('bukti_foto')) {
            $fotoPath = $request->file('bukti_foto')->store('bukti_tugas', 'public');
        }

        $attendance->update([
            'jam_keluar'   => $now->toTimeString(),
            'status_tugas' => $request->status_tugas,
            'bukti_foto'   => $fotoPath,
            'link_tugas'   => $request->link_tugas ?: null,
        ]);

        return back()->with('success', 'Berhasil Absen Keluar! Laporan pekerjaan tersimpan. Terima kasih 🎉');
    }
}
