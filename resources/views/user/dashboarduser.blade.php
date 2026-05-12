<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Karyawan - AbsenKu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body { font-family: 'Inter', sans-serif; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* Sidebar Collapsed Styles */
        aside { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .sidebar-closed aside { width: 100px !important; min-width: 100px !important; }
        .sidebar-closed .hide-text { display: none !important; }
        .sidebar-closed .nav-link { padding-left: 0; padding-right: 0; justify-content: center; margin-left: 0.5rem; margin-right: 0.5rem;}
        .sidebar-closed .promo-box { display: none !important; }
        .sidebar-closed .logo-container { padding-left: 0; padding-right: 0; justify-content: center; }

        /* GPS Modal */
        #gps-modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15,23,42,0.5);
            backdrop-filter: blur(4px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }
        #gps-modal.active { display: flex; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .spin { animation: spin 1s linear infinite; }

        /* Location Status Badge */
        #location-status { transition: all 0.4s ease; }
        .btn-absen:disabled { opacity: 0.55; cursor: not-allowed; transform: none !important; }
        .btn-absen:disabled:hover { transform: none !important; }
    </style>
</head>
<body class="bg-[#f0f4f8] text-slate-800 antialiased overflow-hidden selection:bg-indigo-100 selection:text-indigo-900 flex h-screen p-4 space-x-6">
    
    <!-- Sidebar -->
    @include('user.sidebaruser')

    <!-- Main Content -->
    <main class="flex-1 h-full overflow-y-auto pr-2 pb-4">
        
        <!-- Top Header -->
        <header class="flex justify-between items-center mb-8 pr-4 pt-2">
            <div class="flex items-center space-x-4">
                <button onclick="document.body.classList.toggle('sidebar-closed')" class="p-2 bg-white rounded-xl shadow-sm border border-slate-100 text-slate-500 hover:text-indigo-600 transition hover:shadow">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                </button>
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Dashboard</h1>
                </div>
            </div>
            
            <div class="flex items-center space-x-6">
                <!-- Search -->
                <div class="relative bg-white rounded-full shadow-sm border border-slate-100 flex items-center px-4 py-2 w-64 hover:shadow-md transition">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" placeholder="Search..." class="bg-transparent border-none outline-none ml-2 w-full text-sm text-slate-600 placeholder-slate-400 focus:ring-0">
                </div>
                <!-- Icons -->
                <div class="flex space-x-3">
                    @php
                        $unreadNotifications = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count();
                    @endphp
                    <a href="{{ route('notifications.index') }}" class="relative p-2.5 bg-white rounded-full shadow-sm border border-slate-100 text-slate-400 hover:text-indigo-600 hover:shadow transition block">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        @if($unreadNotifications > 0)
                            <span class="absolute top-0 right-0 w-4 h-4 bg-red-500 text-white text-[9px] font-bold flex items-center justify-center rounded-full border-2 border-white">{{ $unreadNotifications }}</span>
                        @endif
                    </a>
                </div>
                <!-- Profile Header -->
                <div class="flex items-center space-x-3 cursor-pointer pl-2">
                    <div class="text-right hidden md:block">
                        <p class="text-sm font-bold text-slate-700">{{ auth()->user()->name ?? auth()->user()->username }}</p>
                    </div>
                    @if(auth()->user()->foto_profil)
                        <img src="{{ asset('storage/foto_profil/' . auth()->user()->foto_profil) }}" alt="User Avatar" class="w-10 h-10 rounded-full shadow-sm border-2 border-white object-cover">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? auth()->user()->username) }}&background=6366f1&color=fff" alt="User Avatar" class="w-10 h-10 rounded-full shadow-sm border-2 border-white object-cover">
                    @endif
                </div>
            </div>
        </header>

        <!-- Alert Success/Error -->
        @if(session('success'))
            <div class="mb-6 bg-emerald-50 text-emerald-600 p-4 rounded-2xl flex items-center shadow-sm border border-emerald-100">
                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-bold text-sm">{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 bg-rose-50 text-rose-600 p-4 rounded-2xl flex items-center shadow-sm border border-rose-100">
                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-bold text-sm">{{ session('error') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left Column (Wider) -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Banner & Actions -->
                <div class="bg-indigo-500 rounded-3xl p-8 text-white shadow-xl shadow-indigo-600/20 relative overflow-hidden flex flex-col justify-between">
                    <!-- Decorative bg shapes -->
                    <div class="absolute top-0 right-0 -mr-8 -mt-8 w-64 h-64 rounded-full bg-white opacity-10 blur-3xl"></div>
                    <div class="absolute bottom-0 left-1/2 w-48 h-48 rounded-full bg-indigo-400 opacity-20 blur-2xl"></div>
                    
                    <div class="relative z-10 w-full md:w-2/3">
                        <h2 class="text-3xl font-extrabold mb-3 tracking-tight">Halo {{ auth()->user()->name ?? auth()->user()->username }}!</h2>
                        <p class="text-indigo-100 mb-8 leading-relaxed text-sm">Hari ini Anda belum melakukan absensi. Jangan lupa untuk Absen Masuk dan Absen Keluar ya.<br>Juga Anda harus menyelesaikan laporan harian.</p>
                        
                        <!-- Location Status Badge -->
                        <div id="location-status" class="flex items-center space-x-2 mt-4 mb-1 bg-white/10 backdrop-blur-md border border-white/20 rounded-xl px-4 py-2.5 text-sm w-fit">
                            <svg id="loc-icon-loading" class="w-4 h-4 text-white/70 spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <svg id="loc-icon-ok" class="w-4 h-4 text-emerald-300 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <svg id="loc-icon-err" class="w-4 h-4 text-rose-300 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span id="loc-text" class="text-white/80 font-medium text-xs">Mendeteksi lokasi...</span>
                        </div>

                        <div class="flex flex-wrap gap-4 mt-2">
                            @if(!$todayAttendance)
                                <!-- GPS Clock-In Form -->
                                <form id="clock-in-form" action="{{ route('attendance.clock-in') }}" method="POST">
                                    @csrf
                                    <input type="hidden" id="clock-in-lat" name="latitude">
                                    <input type="hidden" id="clock-in-lng" name="longitude">
                                    <button type="button" id="btn-clock-in" disabled
                                        class="btn-absen bg-yellow-400 hover:bg-yellow-300 text-yellow-900 font-bold py-2.5 px-6 rounded-xl shadow-lg shadow-yellow-400/30 transition transform hover:-translate-y-1 flex items-center space-x-2 text-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        <span>Absen Masuk</span>
                                    </button>
                                </form>
                            @elseif(!$todayAttendance->jam_keluar)
                                <!-- Trigger Modal Laporan Kerja -->
                                <button type="button" id="btn-clock-out" disabled
                                    onclick="openLaporanModal()"
                                    class="btn-absen bg-white/10 hover:bg-white/20 border border-white/20 backdrop-blur-md text-white font-bold py-2.5 px-6 rounded-xl shadow-lg transition transform hover:-translate-y-1 flex items-center space-x-2 text-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    <span>Absen Keluar</span>
                                </button>
                            @else
                                <div class="bg-emerald-500/20 border border-emerald-500/30 backdrop-blur-md text-emerald-100 font-bold py-2.5 px-6 rounded-xl flex items-center space-x-2 text-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span>Absensi Selesai</span>
                                </div>
                            @endif
                            <a href="{{ route('pengajuan.index') }}" class="bg-white text-indigo-600 font-bold py-2.5 px-6 rounded-xl shadow-lg transition transform hover:-translate-y-1 flex items-center space-x-2 text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                <span>Pengajuan</span>
                            </a>
                        </div>
                    </div>
                    <!-- Illustration placeholder -->
                    <div class="absolute bottom-[-20px] right-4 hidden md:block">
                        <img src="https://cdni.iconscout.com/illustration/premium/thumb/web-development-3454628-2918517.png" alt="Illustration" class="w-64 opacity-90 drop-shadow-2xl grayscale-[20%] sepia-[10%] hue-rotate-[-30deg]">
                    </div>
                </div>

                <!-- Riwayat Absen -->
                <div>
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-extrabold text-slate-800 tracking-tight">Riwayat Absensi</h3>
                        <a href="#" class="text-white font-semibold bg-indigo-500 hover:bg-indigo-600 px-5 py-2 rounded-full text-xs transition shadow-md shadow-indigo-500/20">View All</a>
                    </div>
                    
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-2">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-slate-400 text-xs tracking-wider border-b border-slate-50 uppercase">
                                    <th class="py-4 px-6 font-bold">Tanggal</th>
                                    <th class="py-4 px-6 font-bold">Status</th>
                                    <th class="py-4 px-6 font-bold">Jam Masuk</th>
                                    <th class="py-4 px-6 font-bold">Jam Keluar</th>
                                    <th class="py-4 px-6 font-bold text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm">
                                @forelse($attendanceHistory as $absen)
                                <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition whitespace-nowrap">
                                    <td class="py-4 px-6">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-10 h-10 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">
                                                {{ \Carbon\Carbon::parse($absen->tanggal)->format('d') }}
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-700">{{ \Carbon\Carbon::parse($absen->tanggal)->format('d M Y') }}</div>
                                                <div class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('l') }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6">
                                        @php
                                            $statusClasses = [
                                                'hadir' => 'bg-emerald-100/50 text-emerald-600',
                                                'terlambat' => 'bg-amber-100/50 text-amber-600',
                                                'alfa' => 'bg-rose-100/50 text-rose-600',
                                                'izin' => 'bg-blue-100/50 text-blue-600',
                                                'sakit' => 'bg-indigo-100/50 text-indigo-600',
                                            ];
                                            $dotClasses = [
                                                'hadir' => 'bg-emerald-500',
                                                'terlambat' => 'bg-amber-500',
                                                'alfa' => 'bg-rose-500',
                                                'izin' => 'bg-blue-500',
                                                'sakit' => 'bg-indigo-500',
                                            ];
                                        @endphp
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $statusClasses[$absen->status] ?? 'bg-slate-100 text-slate-600' }}">
                                            <span class="w-1.5 h-1.5 {{ $dotClasses[$absen->status] ?? 'bg-slate-500' }} rounded-full mr-2"></span> {{ ucfirst($absen->status) }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-slate-600 font-semibold">{{ $absen->jam_masuk ? \Carbon\Carbon::parse($absen->jam_masuk)->format('H:i') . ' WIB' : '--:--' }}</td>
                                    <td class="py-4 px-6 text-slate-600 font-semibold">{{ $absen->jam_keluar ? \Carbon\Carbon::parse($absen->jam_keluar)->format('H:i') . ' WIB' : '--:--' }}</td>
                                    <td class="py-4 px-6 text-center">
                                        <button class="text-slate-400 hover:text-indigo-600 bg-slate-50 p-2 rounded-lg hover:bg-indigo-50 transition" title="{{ $absen->catatan ?? 'Tidak ada catatan' }}"><svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-slate-400 italic">Belum ada riwayat absensi.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- Right Column (Narrower) -->
            <div class="space-y-8">
                
                <!-- Profile Widget -->
                <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 text-center flex flex-col items-center py-6 px-2">
                    <!-- Photo -->
                    <div class="relative">
                        <div class="w-16 h-16 bg-indigo-100 rounded-full absolute top-0 left-0 animate-ping opacity-50"></div>
                        @if(auth()->user()->foto_profil)
                            <img src="{{ asset('storage/foto_profil/' . auth()->user()->foto_profil) }}" alt="Profile" class="w-16 h-16 rounded-full border-2 border-white shadow-sm relative z-10 object-cover">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? auth()->user()->username) }}&background=e0e7ff&color=4f46e5&size=128" alt="Profile" class="w-16 h-16 rounded-full border-2 border-white shadow-sm relative z-10 object-cover">
                        @endif
                    </div>
                    
                    <h3 class="text-lg font-bold text-slate-800 mt-3">{{ auth()->user()->name ?? auth()->user()->username }}</h3>
                    <p class="text-indigo-600 font-medium text-[10px] mt-1 bg-indigo-50 px-2.5 py-0.5 rounded-full uppercase tracking-wider">{{ auth()->user()->jabatan ?? 'Karyawan' }}</p>
                    
                    <div class="flex justify-center mt-4 w-full px-4">
                        <a href="{{ route('profile.edit') }}" class="w-full text-center bg-indigo-50 border-none py-2 rounded-xl text-indigo-600 font-bold text-xs hover:bg-indigo-600 hover:text-white transition shadow-sm">Profil</a>
                    </div>
                    
                    <div class="w-full px-4 mt-5 space-y-3">
                        <div class="flex justify-between items-center text-xs pb-2 border-b border-slate-100">
                            <span class="text-slate-500 font-medium">Perusahaan</span>
                            <span class="font-bold text-slate-700">Bacaaja.co</span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-slate-500 font-medium">Jabatan</span>
                            <span class="font-bold text-slate-700">{{ auth()->user()->jabatan ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Header of Calendar -->
                @php
                    $now = \Carbon\Carbon::now();
                    $monthName = $now->translatedFormat('F');
                    $year = $now->year;
                    $daysInMonth = $now->daysInMonth;
                    $startOfMonth = $now->copy()->startOfMonth();
                    $dayOfWeek = $startOfMonth->dayOfWeek; // 0 (Sun) to 6 (Sat)
                    
                    // Fetch approved requests for markers
                    $periodStart = $startOfMonth->toDateString();
                    $periodEnd = $now->copy()->endOfMonth()->toDateString();
                    $approvedRequests = \App\Models\Pengajuan::where('user_id', auth()->id())
                        ->where('status', 'disetujui')
                        ->where(function($query) use ($periodStart, $periodEnd) {
                            $query->whereBetween('tanggal_mulai', [$periodStart, $periodEnd])
                                  ->orWhereBetween('tanggal_selesai', [$periodStart, $periodEnd]);
                        })->get();

                    $markers = [];
                    foreach($approvedRequests as $req) {
                        $start = \Carbon\Carbon::parse($req->tanggal_mulai);
                        $end = \Carbon\Carbon::parse($req->tanggal_selesai);
                        
                        while($start <= $end) {
                            if($start->month == $now->month && $start->year == $now->year) {
                                $markers[$start->day] = $req->jenis_pengajuan;
                            }
                            $start->addDay();
                        }
                    }
                    
                    // Month names for display
                    $displayName = $monthName . ', ' . $year;
                @endphp
                <div class="flex justify-between items-center -mb-4 mt-2">
                    <div>
                        <h3 class="font-extrabold text-slate-800 text-lg">{{ $displayName }}</h3>
                    </div>
                    <div class="flex space-x-2">
                        <button class="p-1.5 bg-indigo-500 text-white rounded-lg hover:bg-indigo-600 transition shadow-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg></button>
                        <button class="p-1.5 bg-indigo-500 text-white rounded-lg hover:bg-indigo-600 transition shadow-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></button>
                    </div>
                </div>

                <!-- Calendar Widget -->
                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100">
                    <div class="grid grid-cols-7 gap-1 text-center text-[10px] font-extrabold text-slate-400 mb-4 tracking-wider">
                        <div>MG</div><div>SN</div><div>SL</div><div>RB</div><div>KM</div><div>JM</div><div>SB</div>
                    </div>
                    <div class="grid grid-cols-7 gap-2 text-center text-sm font-semibold text-slate-600">
                        @php
                            // Get days of previous month to fill the first row
                            $prevMonth = $now->copy()->subMonth();
                            $daysInPrevMonth = $prevMonth->daysInMonth;
                            $startFrom = $daysInPrevMonth - $dayOfWeek + 1;
                        @endphp

                        @for($i = 0; $i < $dayOfWeek; $i++)
                            <div class="text-slate-300 py-1.5">{{ $startFrom + $i }}</div>
                        @endfor

                        @for($day = 1; $day <= $daysInMonth; $day++)
                            @php
                                $isToday = $day == $now->day;
                                $markerType = $markers[$day] ?? null;
                                
                                $markerClasses = [
                                    'izin' => 'bg-blue-100 text-blue-600 border-blue-200',
                                    'sakit' => 'bg-red-100 text-red-600 border-red-200',
                                    'cuti' => 'bg-amber-100 text-amber-600 border-amber-200',
                                ];
                                
                                $extraClass = $markerType ? ($markerClasses[$markerType] . ' border') : '';
                            @endphp
                            
                            @if($isToday)
                                <div class="bg-indigo-600 text-white shadow-lg shadow-indigo-600/40 rounded-xl py-1.5 cursor-pointer font-bold relative group">
                                    {{ $day }}
                                    @if($markerType)
                                        <span class="absolute -top-1 -right-1 w-2.5 h-2.5 {{ $markerType == 'sakit' ? 'bg-red-500' : ($markerType == 'izin' ? 'bg-blue-500' : 'bg-amber-500') }} border-2 border-white rounded-full"></span>
                                    @endif
                                </div>
                            @elseif($markerType)
                                <div class="{{ $markerClasses[$markerType] }} border rounded-xl py-1.5 cursor-pointer font-bold transition hover:scale-110 relative" title="{{ ucfirst($markerType) }}">
                                    {{ $day }}
                                </div>
                            @else
                                <div class="hover:bg-slate-50 hover:text-indigo-600 rounded-xl py-1.5 cursor-pointer transition">
                                    {{ $day }}
                                </div>
                            @endif
                        @endfor

                        @php
                            $totalCells = $dayOfWeek + $daysInMonth;
                            $nextMonthCells = (7 - ($totalCells % 7)) % 7;
                        @endphp
                        @for($i = 1; $i <= $nextMonthCells; $i++)
                            <div class="text-slate-300 py-1.5">{{ $i }}</div>
                        @endfor
                    </div>
                </div>

                <!-- Status Notifikasi Pengajuan -->
                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-extrabold text-slate-800 text-base">Status Pengajuan</h3>
                        <a href="{{ route('pengajuan.index') }}" class="text-indigo-600 text-xs font-bold hover:underline">Lihat Semua</a>
                    </div>
                    <div class="space-y-3 text-sm">
                        @forelse(auth()->user()->pengajuans()->latest()->take(3)->get() as $p)
                            @php
                                $pColors = [
                                    'pending' => 'bg-amber-50 border-amber-100 text-amber-500',
                                    'disetujui' => 'bg-emerald-50 border-emerald-100 text-emerald-500',
                                    'ditolak' => 'bg-rose-50 border-rose-100 text-rose-500',
                                ];
                                $pIcons = [
                                    'pending' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
                                    'disetujui' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>',
                                    'ditolak' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>',
                                ];
                            @endphp
                            <div class="flex items-start space-x-3 p-3 {{ $pColors[$p->status] }} rounded-2xl border">
                                <div class="flex-shrink-0 w-8 h-8 bg-white/50 rounded-full flex items-center justify-center shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        {!! $pIcons[$p->status] !!}
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-700 capitalize">{{ $p->jenis_pengajuan }}</p>
                                    <p class="text-[10px] font-medium text-slate-500 mb-0.5">{{ \Carbon\Carbon::parse($p->tanggal_mulai)->format('d M') }} - {{ \Carbon\Carbon::parse($p->tanggal_selesai)->format('d M Y') }}</p>
                                    <p class="text-xs font-bold uppercase tracking-tight">
                                        {{ $p->status == 'pending' ? 'Diproses' : ($p->status == 'disetujui' ? 'Disetujui' : 'Ditolak') }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4">
                                <p class="text-slate-400 text-xs italic">Belum ada pengajuan terbaru.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </main>

<!-- =====================================================
     MODAL LAPORAN KERJA (Absen Keluar)
====================================================== -->
<div id="laporan-modal" style="display:none;position:fixed;inset:0;z-index:9998;align-items:center;justify-content:center;background:rgba(15,23,42,0.55);backdrop-filter:blur(6px);" class="flex">
    <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-lg mx-4 overflow-hidden" style="max-height:90vh;overflow-y:auto;">
        <!-- Header -->
        <div class="px-8 py-6 bg-gradient-to-r from-indigo-600 to-violet-600 text-white">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-xl font-extrabold tracking-tight">📋 Laporan Kerja Harian</h3>
                    <p class="text-indigo-100 text-xs mt-1">Lampirkan bukti pekerjaan sebelum absen pulang.</p>
                </div>
                <button onclick="closeLaporanModal()" class="p-2 hover:bg-white/10 rounded-xl transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        <!-- Form -->
        <form id="clock-out-form" action="{{ route('attendance.clock-out') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf
            <input type="hidden" id="clock-out-lat" name="latitude">
            <input type="hidden" id="clock-out-lng" name="longitude">

            <!-- Status Pekerjaan -->
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Status Pekerjaan Hari Ini <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-3 gap-3">
                    <label class="status-card cursor-pointer">
                        <input type="radio" name="status_tugas" value="selesai" class="sr-only" required>
                        <div class="status-option flex flex-col items-center p-4 rounded-2xl border-2 border-slate-100 bg-slate-50 hover:border-emerald-300 hover:bg-emerald-50 transition">
                            <span class="text-2xl mb-1">✅</span>
                            <span class="text-xs font-bold text-slate-600">Selesai</span>
                        </div>
                    </label>
                    <label class="status-card cursor-pointer">
                        <input type="radio" name="status_tugas" value="revisi" class="sr-only">
                        <div class="status-option flex flex-col items-center p-4 rounded-2xl border-2 border-slate-100 bg-slate-50 hover:border-amber-300 hover:bg-amber-50 transition">
                            <span class="text-2xl mb-1">🔄</span>
                            <span class="text-xs font-bold text-slate-600">Revisi</span>
                        </div>
                    </label>
                    <label class="status-card cursor-pointer">
                        <input type="radio" name="status_tugas" value="belum_selesai" class="sr-only">
                        <div class="status-option flex flex-col items-center p-4 rounded-2xl border-2 border-slate-100 bg-slate-50 hover:border-rose-300 hover:bg-rose-50 transition">
                            <span class="text-2xl mb-1">⏳</span>
                            <span class="text-xs font-bold text-slate-600">Belum Selesai</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Bukti: Foto atau Link -->
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Bukti Pekerjaan <span class="text-rose-500">*</span> <span class="font-normal normal-case text-slate-400">(pilih salah satu)</span></label>

                <!-- Tab Pilihan -->
                <div class="flex bg-slate-100 rounded-xl p-1 mb-4">
                    <button type="button" id="tab-foto" onclick="switchBuktiTab('foto')"
                        class="flex-1 flex items-center justify-center space-x-1.5 py-2 rounded-lg text-xs font-bold transition bg-white text-indigo-600 shadow-sm">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Upload Foto</span>
                    </button>
                    <button type="button" id="tab-link" onclick="switchBuktiTab('link')"
                        class="flex-1 flex items-center justify-center space-x-1.5 py-2 rounded-lg text-xs font-bold transition text-slate-500">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        <span>Link URL</span>
                    </button>
                </div>

                <!-- Panel Foto -->
                <div id="panel-foto">
                    <label for="bukti_foto" class="flex flex-col items-center justify-center w-full h-36 border-2 border-dashed border-slate-200 rounded-2xl cursor-pointer bg-slate-50 hover:bg-indigo-50 hover:border-indigo-300 transition group">
                        <div id="foto-placeholder" class="flex flex-col items-center">
                            <svg class="w-8 h-8 text-slate-300 group-hover:text-indigo-400 mb-2 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <p class="text-xs text-slate-400 font-medium">Klik untuk upload foto</p>
                            <p class="text-[10px] text-slate-300 mt-1">JPG, PNG, WEBP — Maks 5 MB</p>
                        </div>
                        <img id="foto-preview" src="" alt="" class="hidden h-28 w-auto rounded-xl object-cover">
                        <input type="file" id="bukti_foto" name="bukti_foto" accept="image/*" class="hidden" onchange="previewFoto(this)">
                    </label>
                </div>

                <!-- Panel Link -->
                <div id="panel-link" class="hidden">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        </div>
                        <input type="url" name="link_tugas" id="link_tugas"
                            placeholder="https://contoh.com/artikel-saya"
                            class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition font-medium">
                    </div>
                    <p class="text-[11px] text-slate-400 mt-2">Masukkan URL lengkap artikel/konten yang sudah dipublikasikan.</p>
                </div>
            </div>

            <!-- Info GPS di Modal -->
            <div class="flex items-center space-x-2 bg-slate-50 border border-slate-100 rounded-xl px-4 py-3">
                <svg class="w-4 h-4 text-indigo-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span id="modal-loc-text" class="text-xs text-slate-500 font-medium">Lokasi akan diverifikasi saat submit</span>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex space-x-3 pt-2">
                <button type="button" onclick="closeLaporanModal()" class="flex-1 py-3.5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold rounded-2xl transition text-sm">
                    Batal
                </button>
                <button type="button" id="btn-submit-laporan"
                    class="flex-[2] py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-2xl shadow-lg shadow-indigo-600/20 transition text-sm flex items-center justify-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7"/></svg>
                    <span>Absen Keluar & Simpan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- GPS Loading Modal -->
<div id="gps-modal">
    <div class="bg-white rounded-3xl shadow-2xl p-8 mx-4 max-w-sm w-full text-center">
        <div id="gps-modal-loading">
            <div class="w-16 h-16 mx-auto mb-4 relative">
                <div class="w-16 h-16 bg-indigo-100 rounded-full absolute animate-ping opacity-75"></div>
                <div class="w-16 h-16 bg-indigo-50 rounded-full flex items-center justify-center relative">
                    <svg class="w-8 h-8 text-indigo-600 spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
            <h3 class="text-lg font-extrabold text-slate-800 mb-2">Mendapatkan Lokasi</h3>
            <p class="text-slate-500 text-sm">Mohon tunggu, sistem sedang mendeteksi lokasi Anda...</p>
            <p class="text-xs text-slate-400 mt-2">Pastikan GPS/lokasi perangkat Anda aktif</p>
        </div>
        <div id="gps-modal-error" class="hidden">
            <div class="w-16 h-16 mx-auto mb-4 bg-rose-100 rounded-full flex items-center justify-center">
                <svg class="w-8 h-8 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="text-lg font-extrabold text-slate-800 mb-2">Akses Lokasi Ditolak</h3>
            <p id="gps-error-msg" class="text-slate-500 text-sm mb-4">Izinkan akses lokasi di browser Anda untuk melakukan absen.</p>
            <button onclick="closeGpsModal()" class="bg-rose-500 hover:bg-rose-600 text-white font-bold py-2.5 px-6 rounded-xl text-sm transition">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    /* ========================================================
       GEOFENCING CONFIG — dari server (LocationSetting)
    ======================================================== */
    @if($locationSetting)
    const GEO_CONFIG = {
        lat:    {{ $locationSetting->latitude }},
        lng:    {{ $locationSetting->longitude }},
        radius: {{ $locationSetting->radius_meter }},
        nama:   '{{ addslashes($locationSetting->nama_lokasi) }}'
    };
    @else
    const GEO_CONFIG = null; // Admin belum set lokasi
    @endif

    /* ========================================================
       HAVERSINE (client-side) — hitung jarak dalam meter
    ======================================================== */
    function haversineDistance(lat1, lon1, lat2, lon2) {
        const R = 6371000;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2)
                + Math.cos(lat1 * Math.PI/180) * Math.cos(lat2 * Math.PI/180)
                * Math.sin(dLon/2) * Math.sin(dLon/2);
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    }

    /* ========================================================
       STATUS BADGE — update UI berdasarkan status lokasi
    ======================================================== */
    let currentLat = null, currentLng = null, isInRadius = false;

    function setLocStatus(state, message) {
        const locText     = document.getElementById('loc-text');
        const iconLoading = document.getElementById('loc-icon-loading');
        const iconOk      = document.getElementById('loc-icon-ok');
        const iconErr     = document.getElementById('loc-icon-err');
        const badge       = document.getElementById('location-status');

        if (!locText) return;

        locText.textContent = message;
        iconLoading.classList.add('hidden');
        iconOk.classList.add('hidden');
        iconErr.classList.add('hidden');

        if (state === 'loading') {
            iconLoading.classList.remove('hidden');
            badge.classList.remove('bg-emerald-500/20', 'bg-rose-500/20');
            badge.classList.add('bg-white/10');
        } else if (state === 'ok') {
            iconOk.classList.remove('hidden');
            badge.classList.remove('bg-white/10', 'bg-rose-500/20');
            badge.classList.add('bg-emerald-500/20', 'border-emerald-400/30');
        } else {
            iconErr.classList.remove('hidden');
            badge.classList.remove('bg-white/10', 'bg-emerald-500/20');
            badge.classList.add('bg-rose-500/20', 'border-rose-400/30');
        }
    }

    function updateButtonState(inRadius) {
        isInRadius = inRadius;
        const btnIn  = document.getElementById('btn-clock-in');
        const btnOut = document.getElementById('btn-clock-out');
        if (btnIn)  btnIn.disabled  = !inRadius;
        if (btnOut) btnOut.disabled = !inRadius;
    }

    /* ========================================================
       GEOLOCATION WATCH — update lokasi secara periodik
    ======================================================== */
    function onGpsSuccess(position) {
        currentLat = position.coords.latitude;
        currentLng = position.coords.longitude;

        if (!GEO_CONFIG) {
            // Admin belum set lokasi — izinkan absen
            setLocStatus('ok', 'Lokasi terdeteksi (validasi dinonaktifkan)');
            updateButtonState(true);
            return;
        }

        const dist = haversineDistance(GEO_CONFIG.lat, GEO_CONFIG.lng, currentLat, currentLng);
        const distFormatted = dist < 1000 ? Math.round(dist) + ' m' : (dist/1000).toFixed(1) + ' km';

        if (dist <= GEO_CONFIG.radius) {
            setLocStatus('ok', '✅ Dalam radius ' + GEO_CONFIG.nama + ' (' + distFormatted + ')');
            updateButtonState(true);
        } else {
            setLocStatus('err', '❌ Di luar radius ' + GEO_CONFIG.nama + ' (' + distFormatted + ')');
            updateButtonState(false);
        }
    }

    function onGpsError(error) {
        const msgs = {
            1: 'Akses lokasi ditolak — izinkan di browser',
            2: 'Posisi tidak tersedia — aktifkan GPS',
            3: 'Waktu habis — coba lagi'
        };
        setLocStatus('err', '⚠ ' + (msgs[error.code] || 'Gagal deteksi lokasi'));
        updateButtonState(false);
    }

    if (navigator.geolocation) {
        setLocStatus('loading', 'Mendeteksi lokasi...');
        navigator.geolocation.watchPosition(onGpsSuccess, onGpsError, {
            enableHighAccuracy: true,
            timeout: 15000,
            maximumAge: 10000
        });
    } else {
        setLocStatus('err', 'Browser tidak mendukung GPS');
    }

    /* ========================================================
       MODAL GPS
    ======================================================== */
    function closeGpsModal() {
        document.getElementById('gps-modal').classList.remove('active');
        document.getElementById('gps-modal-loading').classList.remove('hidden');
        document.getElementById('gps-modal-error').classList.add('hidden');
    }

    function submitWithFreshGps(latInput, lngInput, formId) {
        // Jika watchPosition sudah punya koordinat, pakai langsung (tidak perlu request GPS baru)
        if (currentLat !== null && currentLng !== null) {
            document.getElementById(latInput).value = currentLat;
            document.getElementById(lngInput).value = currentLng;
            document.getElementById(formId).submit();
            return;
        }

        // Fallback: ambil GPS jika watchPosition belum berhasil
        const modal     = document.getElementById('gps-modal');
        const loadingEl = document.getElementById('gps-modal-loading');
        const errorEl   = document.getElementById('gps-modal-error');
        const errorMsg  = document.getElementById('gps-error-msg');

        modal.classList.add('active');
        loadingEl.classList.remove('hidden');
        errorEl.classList.add('hidden');

        navigator.geolocation.getCurrentPosition(
            function(position) {
                currentLat = position.coords.latitude;
                currentLng = position.coords.longitude;
                document.getElementById(latInput).value = currentLat;
                document.getElementById(lngInput).value = currentLng;
                document.getElementById(formId).submit();
            },
            function(error) {
                loadingEl.classList.add('hidden');
                errorEl.classList.remove('hidden');
                const messages = {
                    1: 'Akses lokasi ditolak. Izinkan lokasi di pengaturan browser, lalu coba lagi.',
                    2: 'Posisi tidak tersedia. Pastikan GPS aktif dan Anda memiliki sinyal.',
                    3: 'Waktu habis. Silahkan coba lagi.'
                };
                errorMsg.textContent = messages[error.code] || 'Gagal mendapatkan lokasi: ' + error.message;
            },
            { enableHighAccuracy: true, timeout: 15000, maximumAge: 30000 }
        );
    }

    /* Tombol Absen Masuk */
    const btnClockIn = document.getElementById('btn-clock-in');
    if (btnClockIn) {
        btnClockIn.addEventListener('click', function() {
            submitWithFreshGps('clock-in-lat', 'clock-in-lng', 'clock-in-form');
        });
    }

    /* ========================================================
       MODAL LAPORAN KERJA
    ======================================================== */
    function openLaporanModal() {
        const modal = document.getElementById('laporan-modal');
        modal.style.display = 'flex';
        // Sync status lokasi ke modal
        const locText = document.getElementById('loc-text');
        const modalLoc = document.getElementById('modal-loc-text');
        if (locText && modalLoc) modalLoc.textContent = locText.textContent;
    }

    function closeLaporanModal() {
        document.getElementById('laporan-modal').style.display = 'none';
    }

    /* Tab switch foto/link */
    function switchBuktiTab(tab) {
        const tabFoto  = document.getElementById('tab-foto');
        const tabLink  = document.getElementById('tab-link');
        const panelFoto = document.getElementById('panel-foto');
        const panelLink = document.getElementById('panel-link');
        const inputLink = document.getElementById('link_tugas');
        const inputFoto = document.getElementById('bukti_foto');

        if (tab === 'foto') {
            tabFoto.classList.add('bg-white','text-indigo-600','shadow-sm');
            tabFoto.classList.remove('text-slate-500');
            tabLink.classList.remove('bg-white','text-indigo-600','shadow-sm');
            tabLink.classList.add('text-slate-500');
            panelFoto.classList.remove('hidden');
            panelLink.classList.add('hidden');
            inputLink.value = '';
        } else {
            tabLink.classList.add('bg-white','text-indigo-600','shadow-sm');
            tabLink.classList.remove('text-slate-500');
            tabFoto.classList.remove('bg-white','text-indigo-600','shadow-sm');
            tabFoto.classList.add('text-slate-500');
            panelLink.classList.remove('hidden');
            panelFoto.classList.add('hidden');
            inputFoto.value = '';
            document.getElementById('foto-preview').classList.add('hidden');
            document.getElementById('foto-placeholder').classList.remove('hidden');
        }
    }

    /* Preview foto */
    function previewFoto(input) {
        const preview = document.getElementById('foto-preview');
        const placeholder = document.getElementById('foto-placeholder');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    /* Status tugas radio — visual highlight */
    document.querySelectorAll('.status-card input[type=radio]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll('.status-option').forEach(el => {
                el.classList.remove('border-emerald-400','bg-emerald-50','border-amber-400','bg-amber-50','border-rose-400','bg-rose-50');
                el.classList.add('border-slate-100','bg-slate-50');
            });
            const colors = { selesai: ['border-emerald-400','bg-emerald-50'], revisi: ['border-amber-400','bg-amber-50'], belum_selesai: ['border-rose-400','bg-rose-50'] };
            const target = this.parentElement.querySelector('.status-option');
            target.classList.remove('border-slate-100','bg-slate-50');
            target.classList.add(...(colors[this.value] || []));
        });
    });

    /* Submit laporan — pakai koordinat cache dari watchPosition */
    const btnSubmitLaporan = document.getElementById('btn-submit-laporan');
    if (btnSubmitLaporan) {
        btnSubmitLaporan.addEventListener('click', function() {
            // Validasi status tugas
            const statusVal = document.querySelector('input[name=status_tugas]:checked');
            if (!statusVal) {
                alert('Pilih status pekerjaan terlebih dahulu.');
                return;
            }
            // Validasi bukti minimal satu
            const fotoFile = document.getElementById('bukti_foto').files.length;
            const linkVal  = (document.getElementById('link_tugas').value || '').trim();
            if (!fotoFile && !linkVal) {
                alert('Wajib melampirkan bukti: upload foto ATAU isi link hasil kerja.');
                return;
            }
            // Pastikan koordinat GPS tersedia
            if (currentLat === null || currentLng === null) {
                alert('Lokasi GPS belum terdeteksi. Pastikan izin lokasi sudah diberikan di browser.');
                return;
            }
            // Inject koordinat dari cache watchPosition ke hidden input
            document.getElementById('clock-out-lat').value = currentLat;
            document.getElementById('clock-out-lng').value = currentLng;
            // Tutup modal lalu submit form langsung
            closeLaporanModal();
            document.getElementById('clock-out-form').submit();
        });
    }
</script>
</body>
</html>
