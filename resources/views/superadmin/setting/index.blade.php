<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setting - AdminHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        body { font-family: 'Inter', sans-serif; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        aside { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .sidebar-closed aside { width: 100px !important; min-width: 100px !important; }
        .sidebar-closed .hide-text { display: none !important; }
        .sidebar-closed .nav-link { padding-left: 0; padding-right: 0; justify-content: center; margin-left: 0.5rem; margin-right: 0.5rem; }
        .sidebar-closed .logo-container { padding-left: 0; padding-right: 0; justify-content: center; }
        #map { height: 380px; border-radius: 1.25rem; z-index: 0; }
        .setting-tab { transition: all 0.2s; }
        .setting-tab.active { background: white; color: #4f46e5; box-shadow: 0 1px 6px rgba(0,0,0,0.08); }
        input[type="time"]::-webkit-calendar-picker-indicator { opacity: 0.5; cursor: pointer; }
    </style>
</head>
<body class="bg-[#f0f4f8] text-slate-800 antialiased overflow-hidden flex h-screen p-4 space-x-6">

    @include('superadmin.sidebaradmin')

    <main class="flex-1 h-full overflow-y-auto pr-2 pb-4">

        <!-- Header -->
        <header class="flex justify-between items-center mb-8 pr-4 pt-2">
            <div class="flex items-center space-x-4">
                <button onclick="document.body.classList.toggle('sidebar-closed')"
                    class="p-2 bg-white rounded-xl shadow-sm border border-slate-100 text-slate-500 hover:text-indigo-600 transition hover:shadow">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                </button>
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Pengaturan</h1>
                    <p class="text-slate-500 text-sm mt-0.5">Kelola konfigurasi sistem absensi</p>
                </div>
            </div>
        </header>

        <!-- Alert -->
        @if(session('success'))
            <div id="alert-success" class="mb-6 bg-emerald-50 text-emerald-700 p-4 rounded-2xl flex items-center shadow-sm border border-emerald-100">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="font-semibold text-sm">{{ session('success') }}</span>
            </div>
        @endif
        @if($errors->any())
            <div class="mb-6 bg-rose-50 text-rose-700 p-4 rounded-2xl shadow-sm border border-rose-100">
                <div class="flex items-center mb-1.5">
                    <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="font-bold text-sm">Terjadi kesalahan:</span>
                </div>
                <ul class="list-disc pl-8 text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Tab Navigation -->
        <div class="bg-slate-100 rounded-2xl p-1.5 flex space-x-1 mb-6 w-fit">
            <button type="button" onclick="switchTab('tab-lokasi')"
                id="btn-tab-lokasi"
                class="setting-tab active flex items-center space-x-2 px-5 py-2.5 rounded-xl text-sm font-bold text-slate-500">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Lokasi Absen</span>
            </button>
            <button type="button" onclick="switchTab('tab-waktu')"
                id="btn-tab-waktu"
                class="setting-tab flex items-center space-x-2 px-5 py-2.5 rounded-xl text-sm font-bold text-slate-500">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Jam Kerja & Keterlambatan</span>
            </button>
        </div>

        <form action="{{ route('superadmin.setting.store') }}" method="POST" id="setting-form">
            @csrf
            <input type="hidden" name="setting_id" value="{{ $setting->id ?? '' }}">

            {{-- ======================== TAB 1: LOKASI ======================== --}}
            <div id="tab-lokasi" class="tab-content">
                <div class="grid grid-cols-1 xl:grid-cols-5 gap-6">

                    <!-- Map Panel -->
                    <div class="xl:col-span-3">
                        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h2 class="text-base font-extrabold text-slate-800">Peta Lokasi Absen</h2>
                                    <p class="text-xs text-slate-500 mt-0.5">Klik peta atau seret penanda untuk memilih titik lokasi</p>
                                </div>
                                <button id="btn-my-location" type="button"
                                    class="flex items-center space-x-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-md shadow-indigo-600/20">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>Lokasi Saya</span>
                                </button>
                            </div>
                            <div id="map"></div>
                            <div class="mt-3 flex items-center space-x-4 text-xs text-slate-400">
                                <div class="flex items-center space-x-1.5"><div class="w-3 h-3 rounded-full bg-indigo-600 border-2 border-white shadow"></div><span>Titik pusat</span></div>
                                <div class="flex items-center space-x-1.5"><div class="w-3 h-3 rounded-full bg-indigo-200 border border-indigo-400"></div><span>Area radius</span></div>
                            </div>
                        </div>
                    </div>

                    <!-- Location Form -->
                    <div class="xl:col-span-2 space-y-4">
                        <!-- Status aktif -->
                        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-5">
                            <h3 class="text-sm font-extrabold text-slate-700 mb-3">Status Aktif</h3>
                            @if($setting->id ?? false)
                                <div class="flex items-start space-x-3 p-3 bg-emerald-50 border border-emerald-100 rounded-2xl">
                                    <div class="w-8 h-8 bg-emerald-500 rounded-full flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800 text-sm">{{ $setting->nama_lokasi }}</p>
                                        <p class="text-xs text-slate-500">{{ number_format($setting->latitude, 6) }}, {{ number_format($setting->longitude, 6) }}</p>
                                        <span class="inline-block mt-1 bg-emerald-100 text-emerald-700 text-[10px] font-bold px-2 py-0.5 rounded-full">Radius: {{ $setting->radius_meter }} m</span>
                                    </div>
                                </div>
                            @else
                                <div class="flex items-center space-x-3 p-3 bg-amber-50 border border-amber-100 rounded-2xl">
                                    <div class="w-8 h-8 bg-amber-400 rounded-full flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                    <p class="font-semibold text-amber-700 text-sm">Belum ada lokasi dikonfigurasi.</p>
                                </div>
                            @endif
                        </div>

                        <!-- Form Lokasi -->
                        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-5 space-y-4">
                            <h3 class="text-sm font-extrabold text-slate-700">Konfigurasi Lokasi</h3>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase tracking-wider">Nama Lokasi</label>
                                <input type="text" name="nama_lokasi" value="{{ old('nama_lokasi', $setting->nama_lokasi ?? 'Kantor Pusat') }}"
                                    placeholder="Contoh: Kantor Pusat Jakarta"
                                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase tracking-wider">Latitude</label>
                                    <input type="number" id="latitude" name="latitude" step="any"
                                        value="{{ old('latitude', $setting->latitude ?? -6.200000) }}"
                                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition font-mono">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase tracking-wider">Longitude</label>
                                    <input type="number" id="longitude" name="longitude" step="any"
                                        value="{{ old('longitude', $setting->longitude ?? 106.816666) }}"
                                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition font-mono">
                                </div>
                            </div>
                            <p class="text-[11px] text-slate-400 -mt-2">💡 Klik pada peta untuk mengisi otomatis</p>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase tracking-wider">
                                    Radius Area Absen
                                    <span id="radius-display" class="ml-2 bg-indigo-100 text-indigo-700 font-bold px-2 py-0.5 rounded-full">{{ $setting->radius_meter ?? 100 }} m</span>
                                </label>
                                <input type="range" id="radius_slider" min="10" max="2000" step="10"
                                    value="{{ old('radius_meter', $setting->radius_meter ?? 100) }}"
                                    class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-indigo-600">
                                <div class="flex justify-between text-[10px] text-slate-400 mt-1"><span>10m</span><span>1km</span><span>2km</span></div>
                                <input type="hidden" id="radius_meter" name="radius_meter" value="{{ old('radius_meter', $setting->radius_meter ?? 100) }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ======================== TAB 2: JAM KERJA ======================== --}}
            <div id="tab-waktu" class="tab-content hidden">
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

                    <!-- Jam Masuk & Keterlambatan -->
                    <div class="space-y-4">
                        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                            <div class="flex items-center space-x-3 mb-5">
                                <div class="w-10 h-10 bg-indigo-100 rounded-2xl flex items-center justify-center">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <h2 class="text-base font-extrabold text-slate-800">Jam Masuk Kerja</h2>
                                    <p class="text-xs text-slate-500">Karyawan yang masuk melebihi batas akan terdeksi terlambat</p>
                                </div>
                            </div>

                            <div class="space-y-5">
                                <!-- Batas Jam Masuk -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 mb-2 uppercase tracking-wider">Batas Jam Masuk</label>
                                    <div class="flex items-center space-x-3">
                                        <div class="relative flex-1">
                                            <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                                                <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            </div>
                                            <input type="time" name="jam_masuk_batas"
                                                value="{{ old('jam_masuk_batas', substr($setting->jam_masuk_batas ?? '08:00:00', 0, 5)) }}"
                                                class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-4 py-3 text-slate-700 text-sm font-bold focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                                        </div>
                                        <div class="bg-indigo-50 border border-indigo-100 rounded-xl px-3 py-3 text-center min-w-[80px]">
                                            <p class="text-xs text-indigo-500 font-medium">WIB</p>
                                        </div>
                                    </div>
                                    <p class="text-xs text-slate-400 mt-1.5">Karyawan masuk setelah jam ini = <span class="text-amber-600 font-bold">Terlambat</span></p>
                                </div>

                                <!-- Toleransi -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 mb-2 uppercase tracking-wider">
                                        Toleransi Keterlambatan
                                        <span id="toleransi-display" class="ml-2 bg-amber-100 text-amber-700 font-bold px-2 py-0.5 rounded-full normal-case">
                                            {{ $setting->toleransi_menit ?? 0 }} menit
                                        </span>
                                    </label>
                                    <input type="range" id="toleransi_slider" min="0" max="60" step="5"
                                        value="{{ old('toleransi_menit', $setting->toleransi_menit ?? 0) }}"
                                        class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-amber-500">
                                    <div class="flex justify-between text-[10px] text-slate-400 mt-1"><span>0 menit</span><span>30 menit</span><span>60 menit</span></div>
                                    <input type="hidden" id="toleransi_menit" name="toleransi_menit" value="{{ old('toleransi_menit', $setting->toleransi_menit ?? 0) }}">
                                    <p class="text-xs text-slate-400 mt-1.5">Sistem akan menganggap terlambat setelah Batas Jam + Toleransi</p>
                                </div>

                                <!-- Diagram Waktu Visual -->
                                <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4">
                                    <p class="text-xs font-bold text-slate-500 mb-3 uppercase tracking-wider">Ilustrasi Waktu</p>
                                    <div class="relative h-8">
                                        <div class="absolute inset-y-0 left-0 right-0 bg-emerald-100 rounded-full"></div>
                                        <div id="late-zone" class="absolute inset-y-0 right-0 bg-rose-100 rounded-r-full" style="width:40%"></div>
                                        <div id="toleransi-zone" class="absolute inset-y-0 bg-amber-100" style="left:60%; width:10%"></div>
                                        <div class="absolute inset-y-0 left-0 flex items-center pl-3">
                                            <span class="text-[10px] font-bold text-emerald-700">Tepat Waktu</span>
                                        </div>
                                        <div id="batas-marker" class="absolute top-0 bottom-0 w-0.5 bg-indigo-600" style="left:60%">
                                            <span class="absolute -top-5 -translate-x-1/2 text-[10px] font-bold text-indigo-600 whitespace-nowrap" id="batas-label">08:00</span>
                                        </div>
                                        <div id="toleransi-marker" class="absolute top-0 bottom-0 w-0.5 bg-amber-500" style="left:70%">
                                            <span class="absolute -bottom-5 -translate-x-1/2 text-[10px] font-bold text-amber-600 whitespace-nowrap" id="toleransi-label">08:00</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-4 mt-6 text-[10px]">
                                        <div class="flex items-center space-x-1"><div class="w-2.5 h-2.5 rounded-sm bg-emerald-200"></div><span class="text-slate-500">Tepat waktu</span></div>
                                        <div class="flex items-center space-x-1"><div class="w-2.5 h-2.5 rounded-sm bg-amber-200"></div><span class="text-slate-500">Toleransi</span></div>
                                        <div class="flex items-center space-x-1"><div class="w-2.5 h-2.5 rounded-sm bg-rose-200"></div><span class="text-slate-500">Terlambat</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Jam Keluar -->
                    <div class="space-y-4">
                        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                            <div class="flex items-center space-x-3 mb-5">
                                <div class="w-10 h-10 bg-rose-100 rounded-2xl flex items-center justify-center">
                                    <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                </div>
                                <div>
                                    <h2 class="text-base font-extrabold text-slate-800">Jam Keluar Standar</h2>
                                    <p class="text-xs text-slate-500">Jam selesai kerja sebagai referensi informasi</p>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-2 uppercase tracking-wider">Jam Keluar</label>
                                <div class="flex items-center space-x-3">
                                    <div class="relative flex-1">
                                        <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                                            <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7"/></svg>
                                        </div>
                                        <input type="time" name="jam_keluar_batas"
                                            value="{{ old('jam_keluar_batas', substr($setting->jam_keluar_batas ?? '17:00:00', 0, 5)) }}"
                                            class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-4 py-3 text-slate-700 text-sm font-bold focus:outline-none focus:ring-2 focus:ring-rose-400 transition">
                                    </div>
                                    <div class="bg-rose-50 border border-rose-100 rounded-xl px-3 py-3 text-center min-w-[80px]">
                                        <p class="text-xs text-rose-400 font-medium">WIB</p>
                                    </div>
                                </div>
                                <p class="text-xs text-slate-400 mt-1.5">Digunakan sebagai informasi jam kerja standar</p>
                            </div>
                        </div>

                        <!-- Ringkasan Pengaturan Aktif -->
                        @if($setting->id ?? false)
                        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                            <h3 class="text-sm font-extrabold text-slate-800 mb-4">Pengaturan Aktif Saat Ini</h3>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between py-2.5 border-b border-slate-50">
                                    <div class="flex items-center space-x-2.5 text-sm text-slate-500">
                                        <div class="w-6 h-6 bg-indigo-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3"/></svg>
                                        </div>
                                        <span>Batas Jam Masuk</span>
                                    </div>
                                    <span class="font-bold text-slate-800 text-sm">{{ substr($setting->jam_masuk_batas ?? '08:00:00', 0, 5) }} WIB</span>
                                </div>
                                <div class="flex items-center justify-between py-2.5 border-b border-slate-50">
                                    <div class="flex items-center space-x-2.5 text-sm text-slate-500">
                                        <div class="w-6 h-6 bg-amber-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </div>
                                        <span>Toleransi</span>
                                    </div>
                                    <span class="font-bold text-slate-800 text-sm">{{ $setting->toleransi_menit ?? 0 }} menit</span>
                                </div>
                                <div class="flex items-center justify-between py-2.5">
                                    <div class="flex items-center space-x-2.5 text-sm text-slate-500">
                                        <div class="w-6 h-6 bg-rose-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7"/></svg>
                                        </div>
                                        <span>Jam Keluar</span>
                                    </div>
                                    <span class="font-bold text-slate-800 text-sm">{{ substr($setting->jam_keluar_batas ?? '17:00:00', 0, 5) }} WIB</span>
                                </div>
                                <div class="pt-2">
                                    @php
                                        $jamMasuk   = \Carbon\Carbon::createFromFormat('H:i:s', $setting->jam_masuk_batas ?? '08:00:00');
                                        $jamTelat   = $jamMasuk->copy()->addMinutes($setting->toleransi_menit ?? 0);
                                    @endphp
                                    <div class="bg-amber-50 border border-amber-100 rounded-xl p-3 text-xs text-amber-700">
                                        <span class="font-bold">⚠ Terlambat jika absen setelah:</span>
                                        <span class="font-extrabold ml-1">{{ $jamTelat->format('H:i') }} WIB</span>
                                        @if($setting->toleransi_menit > 0)
                                            <span class="text-amber-500">({{ substr($setting->jam_masuk_batas, 0, 5) }} + {{ $setting->toleransi_menit }}m toleransi)</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Submit Button (always visible) -->
            <div class="mt-6 flex justify-end">
                <button type="submit"
                    class="flex items-center space-x-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-2xl transition shadow-lg shadow-indigo-600/20 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Simpan Semua Pengaturan</span>
                </button>
            </div>
        </form>
    </main>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        /* ======== TAB SWITCHING ======== */
        function switchTab(id) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.setting-tab').forEach(el => el.classList.remove('active'));
            document.getElementById(id).classList.remove('hidden');
            document.getElementById('btn-' + id).classList.add('active');
            if (id === 'tab-lokasi') { setTimeout(() => map.invalidateSize(), 100); }
        }

        /* ======== MAP ======== */
        const initLat    = parseFloat(document.getElementById('latitude').value)  || -6.200000;
        const initLng    = parseFloat(document.getElementById('longitude').value) || 106.816666;
        const initRadius = parseInt(document.getElementById('radius_meter').value) || 100;

        const map = L.map('map').setView([initLat, initLng], 16);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
            maxZoom: 19,
        }).addTo(map);

        const markerIcon = L.divIcon({
            className: '',
            html: `<div style="width:20px;height:20px;background:#4f46e5;border:3px solid white;border-radius:50%;box-shadow:0 2px 8px rgba(79,70,229,.5)"></div>`,
            iconSize: [20, 20], iconAnchor: [10, 10],
        });
        let marker = L.marker([initLat, initLng], { icon: markerIcon, draggable: true }).addTo(map);
        let circle = L.circle([initLat, initLng], { radius: initRadius, color: '#4f46e5', fillColor: '#a5b4fc', fillOpacity: 0.2, weight: 2 }).addTo(map);

        function updateMap(lat, lng, radius) {
            marker.setLatLng([lat, lng]);
            circle.setLatLng([lat, lng]);
            circle.setRadius(radius);
            document.getElementById('latitude').value  = lat.toFixed(8);
            document.getElementById('longitude').value = lng.toFixed(8);
        }

        map.on('click', e => { updateMap(e.latlng.lat, e.latlng.lng, parseInt(document.getElementById('radius_meter').value)); map.setView(e.latlng); });
        marker.on('dragend', e => { const p = e.target.getLatLng(); updateMap(p.lat, p.lng, parseInt(document.getElementById('radius_meter').value)); });

        /* Radius slider */
        const slider       = document.getElementById('radius_slider');
        const radiusHidden = document.getElementById('radius_meter');
        const radiusDisp   = document.getElementById('radius-display');
        slider.addEventListener('input', function() {
            const v = parseInt(this.value);
            radiusDisp.textContent = v >= 1000 ? (v/1000).toFixed(1)+' km' : v+' m';
            radiusHidden.value = v;
            circle.setRadius(v);
        });

        /* Lat/lng manual input */
        ['latitude','longitude'].forEach(id => {
            document.getElementById(id).addEventListener('change', () => {
                const lat = parseFloat(document.getElementById('latitude').value);
                const lng = parseFloat(document.getElementById('longitude').value);
                if (!isNaN(lat) && !isNaN(lng)) { updateMap(lat, lng, parseInt(document.getElementById('radius_meter').value)); map.setView([lat,lng],16); }
            });
        });

        /* My Location */
        document.getElementById('btn-my-location').addEventListener('click', function() {
            const btn = this;
            btn.disabled = true; btn.innerHTML = `<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/></svg><span class="ml-2">Mencari...</span>`;
            navigator.geolocation.getCurrentPosition(pos => {
                updateMap(pos.coords.latitude, pos.coords.longitude, parseInt(document.getElementById('radius_meter').value));
                map.setView([pos.coords.latitude, pos.coords.longitude], 17);
                btn.disabled = false;
                btn.innerHTML = `<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg><span class="ml-2">Lokasi Saya</span>`;
            }, err => { btn.disabled = false; btn.innerHTML = `<span class="ml-2">Lokasi Saya</span>`; alert('Gagal: ' + err.message); }, { enableHighAccuracy: true, timeout: 10000 });
        });

        /* Remove duplicate range name on submit */
        document.getElementById('setting-form').addEventListener('submit', () => slider.removeAttribute('name'));

        /* ======== TOLERANSI SLIDER ======== */
        const tolSlider  = document.getElementById('toleransi_slider');
        const tolHidden  = document.getElementById('toleransi_menit');
        const tolDisp    = document.getElementById('toleransi-display');

        tolSlider.addEventListener('input', function() {
            const v = parseInt(this.value);
            tolDisp.textContent = v + ' menit';
            tolHidden.value = v;
            updateTimeVisual();
        });
        document.getElementById('setting-form').addEventListener('submit', () => tolSlider.removeAttribute('name'));

        /* ======== TIME VISUAL ======== */
        function updateTimeVisual() {
            const jamMasukInput = document.querySelector('input[name="jam_masuk_batas"]').value || '08:00';
            const [h, m] = jamMasukInput.split(':').map(Number);
            const tolM   = parseInt(tolHidden.value) || 0;

            // Convert to minutes from midnight for percentage calc (assume 06:00-20:00 range = 840 min)
            const startMin = 6 * 60;
            const endMin   = 20 * 60;
            const range    = endMin - startMin;
            const batasMin = h * 60 + m;
            const telatMin = batasMin + tolM;

            const batasPct  = Math.min(100, ((batasMin - startMin) / range) * 100);
            const telatPct  = Math.min(100, ((telatMin - startMin) / range) * 100);
            const tolWidth  = telatPct - batasPct;

            document.getElementById('batas-marker').style.left   = batasPct + '%';
            document.getElementById('toleransi-marker').style.left = telatPct + '%';
            document.getElementById('toleransi-zone').style.left  = batasPct + '%';
            document.getElementById('toleransi-zone').style.width = Math.max(0, tolWidth) + '%';
            document.getElementById('late-zone').style.width       = (100 - telatPct) + '%';

            document.getElementById('batas-label').textContent   = jamMasukInput;
            const telatHour = Math.floor(telatMin / 60).toString().padStart(2, '0');
            const telatMnt  = (telatMin % 60).toString().padStart(2, '0');
            document.getElementById('toleransi-label').textContent = telatHour + ':' + telatMnt;
        }

        document.querySelector('input[name="jam_masuk_batas"]').addEventListener('change', updateTimeVisual);
        updateTimeVisual();

        /* Auto-hide success alert */
        const alertEl = document.getElementById('alert-success');
        if (alertEl) setTimeout(() => alertEl.style.display = 'none', 4000);

        /* If there are validation errors on jam kerja fields, switch to that tab */
        @if($errors->has('jam_masuk_batas') || $errors->has('toleransi_menit') || $errors->has('jam_keluar_batas'))
            switchTab('tab-waktu');
        @endif
    </script>
</body>
</html>
