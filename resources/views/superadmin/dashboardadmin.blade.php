<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - AbsenKu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; }
        
        /* Sidebar Collapsed Styles */
        aside { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .sidebar-closed aside { width: 100px !important; min-width: 100px !important; }
        .sidebar-closed .hide-text { display: none !important; }
        .sidebar-closed .nav-link { padding-left: 0; padding-right: 0; justify-content: center; margin-left: 0.5rem; margin-right: 0.5rem;}
        .sidebar-closed .logo-container { padding-left: 0; padding-right: 0; justify-content: center; }
    </style>
</head>
<body class="bg-[#f0f4f8] text-slate-800 antialiased overflow-hidden selection:bg-indigo-100 selection:text-indigo-900 flex h-screen p-4 space-x-6">
    
    <!-- Sidebar Admin -->
    @include('superadmin.sidebaradmin')

    <!-- Main Content -->
    <main class="flex-1 h-full overflow-y-auto pr-2 pb-4">
        
        <!-- Top Header -->
        <header class="flex justify-between items-center mb-8 pr-4 pt-2">
            <div class="flex items-center space-x-4">
                <button onclick="document.body.classList.toggle('sidebar-closed')" class="p-2 bg-white rounded-xl shadow-sm border border-slate-100 text-slate-500 hover:text-indigo-600 transition hover:shadow">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                </button>
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Overview</h1>
                    <p class="text-slate-500 font-medium mt-1">Pantau performa kehadiran karyawan hari ini.</p>
                </div>
            </div>
            
            <div class="flex items-center space-x-6">
                <!-- Search -->
                <div class="relative bg-white rounded-full shadow-sm border border-slate-100 flex items-center px-4 py-2 w-72 hover:shadow-md transition bg-slate-50 focus-within:bg-white focus-within:ring-2 focus-within:ring-indigo-100">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" placeholder="Cari karyawan, laporan..." class="bg-transparent border-none outline-none ml-2 w-full text-sm text-slate-600 placeholder-slate-400 focus:ring-0">
                </div>
                <!-- Profile Header -->
                <div class="flex items-center space-x-3 cursor-pointer pl-2 border-l border-slate-200 ml-4">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=1e293b&color=fff" alt="Admin Avatar" class="w-10 h-10 rounded-full shadow-sm border-2 border-white object-cover">
                    <div class="hidden md:block">
                        <p class="text-sm font-bold text-slate-700">Administrator</p>
                        <p class="text-xs text-slate-500 font-medium">HR Manager</p>
                    </div>
                    <svg class="w-4 h-4 text-slate-400 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
            </div>
        </header>

        <!-- Statistic Cards Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Card: Jumlah Karyawan -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                </div>
                <h3 class="text-slate-500 text-sm font-bold mb-1 uppercase tracking-wider">Jumlah Karyawan</h3>
                <p class="text-3xl font-extrabold text-slate-800">{{ $totalKaryawan }}</p>
            </div>

            <!-- Card: Hadir Hari Ini -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 hover:shadow-md transition relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-50 rounded-full opacity-50"></div>
                <div class="flex items-center justify-between mb-4 relative z-10">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="flex items-center text-slate-400 text-sm font-medium">Hari ini</span>
                </div>
                <h3 class="text-slate-500 text-sm font-bold mb-1 uppercase tracking-wider">Hadir Hari Ini</h3>
                <p class="text-3xl font-extrabold text-slate-800">{{ $totalHadirHariIni }} <span class="text-sm font-medium text-slate-400">/ {{ $totalKaryawan }}</span></p>
            </div>

            <!-- Card: Telat -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-amber-50 text-amber-500 rounded-2xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="flex items-center text-red-500 text-sm font-bold bg-red-50 px-2.5 py-1 rounded-full">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                        {{ $telatPercentage }}%
                    </span>
                </div>
                <h3 class="text-slate-500 text-sm font-bold mb-1 uppercase tracking-wider">Telat</h3>
                <p class="text-3xl font-extrabold text-slate-800">{{ $totalTelatHariIni }}</p>
            </div>

            <!-- Card: Tidak Hadir -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="flex items-center text-slate-400 text-sm font-medium">Cuti/Izin/Alpha</span>
                </div>
                <h3 class="text-slate-500 text-sm font-bold mb-1 uppercase tracking-wider">Tidak Hadir</h3>
                <p class="text-3xl font-extrabold text-slate-800">{{ $totalTidakHadirHariIni }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left Column (Wider): Attendance Table -->
            <div class="lg:col-span-2 space-y-8">
                
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="flex justify-between items-center p-6 border-b border-slate-100">
                        <h3 class="text-lg font-extrabold text-slate-800 tracking-tight">Karyawan Terlambat Hari Ini</h3>
                        <a href="#" class="text-indigo-600 font-bold hover:text-indigo-800 transition text-sm flex items-center">
                            Lihat Semua Laporan <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                    
                    <div class="p-2">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-slate-400 text-xs tracking-wider border-b border-slate-50 uppercase">
                                    <th class="py-4 px-6 font-bold">Karyawan</th>
                                    <th class="py-4 px-6 font-bold">Waktu Masuk</th>
                                    <th class="py-4 px-6 font-bold">Keterlambatan</th>
                                    <th class="py-4 px-6 font-bold text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm">
                                @forelse($karyawanTerlambat as $absen)
                                    <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition">
                                        <td class="py-4 px-6">
                                            <div class="flex items-center space-x-3">
                                                @if($absen->user->foto_profil)
                                                    <img src="{{ asset('storage/foto_profil/' . $absen->user->foto_profil) }}" class="w-10 h-10 rounded-full object-cover">
                                                @else
                                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($absen->user->name) }}&background=f1f5f9&color=64748b" class="w-10 h-10 rounded-full">
                                                @endif
                                                <div>
                                                    <div class="font-bold text-slate-700">{{ $absen->user->name }}</div>
                                                    <div class="text-xs text-slate-500">{{ $absen->user->jabatan ?? 'Karyawan' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 px-6 font-semibold text-slate-700">{{ \Carbon\Carbon::parse($absen->jam_masuk)->format('H:i') }} WIB</td>
                                        <td class="py-4 px-6">
                                            @php
                                                // Assuming we get jam_masuk_batas from LocationSetting or default to 08:00:00
                                                $setting = \App\Models\LocationSetting::getActive();
                                                $batasJamMasuk = $setting ? \Carbon\Carbon::parse($setting->jam_masuk_batas)->addMinutes($setting->toleransi_menit ?? 0) : \Carbon\Carbon::parse('08:00:00');
                                                $jamMasuk = \Carbon\Carbon::parse($absen->jam_masuk);
                                                $minutesLate = $jamMasuk->diffInMinutes($batasJamMasuk);
                                            @endphp
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100/50 text-amber-600">
                                                {{ $minutesLate }} Menit
                                            </span>
                                        </td>
                                        <td class="py-4 px-6 text-center">
                                            <a href="{{ route('superadmin.absensi.index', ['search' => $absen->user->name]) }}" class="bg-slate-50 text-indigo-600 font-semibold px-4 py-2 rounded-xl text-xs hover:bg-indigo-50 border border-slate-100 transition shadow-sm inline-block">Detail</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-8 text-center text-slate-400 text-sm">Tidak ada karyawan yang terlambat hari ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- Right Column (Narrower): Pending Approvals -->
            <div class="space-y-6">
                <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 p-6">
                    <h3 class="text-lg font-extrabold text-slate-800 tracking-tight mb-6 flex items-center justify-between">
                        Menunggu Persetujuan
                        <span class="bg-red-500 text-white w-6 h-6 flex items-center justify-center rounded-full text-xs">{{ $pendingCount }}</span>
                    </h3>
                    
                    <div class="space-y-4">
                        @forelse($pendingPengajuans as $item)
                            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                                <div class="flex items-start justify-between mb-2">
                                    <div class="flex items-center space-x-3">
                                        @if($item->user->foto_profil)
                                            <img src="{{ asset('storage/foto_profil/' . $item->user->foto_profil) }}" class="w-8 h-8 rounded-full border border-slate-200 object-cover">
                                        @else
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($item->user->name) }}&background=fff&color=1e293b" class="w-8 h-8 rounded-full border border-slate-200">
                                        @endif
                                        <div>
                                            <p class="font-bold text-sm text-slate-800">{{ $item->user->name }}</p>
                                            <p class="text-xs text-slate-500 capitalize">Pengajuan {{ $item->jenis_pengajuan }}</p>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-xs text-slate-600 mb-3 ml-11 bg-white p-2 border border-slate-200 rounded-lg line-clamp-2">"{{ $item->keterangan }}"</p>
                                <div class="flex space-x-2 ml-11">
                                    <form action="{{ route('superadmin.pengajuan.update', $item->id) }}" method="POST" class="flex-1">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="disetujui">
                                        <button type="submit" class="w-full bg-indigo-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-indigo-700 transition font-bold shadow-sm">Setujui</button>
                                    </form>
                                    <a href="{{ route('superadmin.pengajuan.index') }}" class="flex-1 bg-white border border-slate-200 text-slate-600 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-slate-50 transition text-center shadow-sm">Detail</a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-6">
                                <p class="text-slate-400 text-xs italic">Semua pengajuan telah diproses.</p>
                            </div>
                        @endforelse
                    </div>
                    
                    @if($pendingCount > 3)
                        <a href="{{ route('superadmin.pengajuan.index') }}" class="block w-full mt-4 text-center text-sm font-bold text-slate-400 hover:text-indigo-600 transition">Muat Semua</a>
                    @endif
                </div>
                
                <!-- Quick Actions / Setup -->
                <div class="bg-indigo-600 rounded-[2rem] shadow-lg shadow-indigo-600/30 p-6 text-white relative overflow-hidden">
                    <div class="absolute right-0 top-0 -mr-4 -mt-4 w-32 h-32 bg-white opacity-10 rounded-full blur-2xl"></div>
                    <h3 class="font-bold text-lg mb-2 relative z-10">Unduh Rekap Bulanan</h3>
                    <p class="text-indigo-100 text-xs mb-4 relative z-10">Rekapitulasi absensi bulan ini sudah siap untuk diunduh dalam format PDF atau Excel.</p>
                    <button class="bg-white text-indigo-600 w-full py-2.5 rounded-xl text-sm font-bold shadow hover:bg-indigo-50 transition flex items-center justify-center space-x-2 relative z-10">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        <span>Unduh Excel</span>
                    </button>
                </div>
            </div>

        </div>
    </main>

</body>
</html>
