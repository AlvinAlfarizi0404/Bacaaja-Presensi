<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histori Pengajuan - AbsenKu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        aside { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .sidebar-closed aside { width: 100px !important; min-width: 100px !important; }
        .sidebar-closed .hide-text { display: none !important; }
        .sidebar-closed .nav-link { padding-left: 0; padding-right: 0; justify-content: center; margin-left: 0.5rem; margin-right: 0.5rem;}
        .sidebar-closed .promo-box { display: none !important; }
        .sidebar-closed .logo-container { padding-left: 0; padding-right: 0; justify-content: center; }
    </style>
</head>
<body class="bg-[#f0f4f8] text-slate-800 antialiased overflow-hidden selection:bg-indigo-100 selection:text-indigo-900 flex h-screen p-4 space-x-6">
    
    @include('user.sidebaruser')

    <main class="flex-1 h-full overflow-y-auto pr-2 pb-4">
        
        <header class="flex justify-between items-center mb-8 pr-4 pt-2">
            <div class="flex items-center space-x-4">
                <button onclick="document.body.classList.toggle('sidebar-closed')" class="p-2 bg-white rounded-xl shadow-sm border border-slate-100 text-slate-500 hover:text-indigo-600 transition hover:shadow">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                </button>
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Pengajuan Saya</h1>
                </div>
            </div>
            
            <div class="flex items-center space-x-6">
                <a href="{{ route('pengajuan.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl shadow-lg shadow-indigo-600/30 transition transform hover:-translate-y-1 flex items-center space-x-2 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Buat Pengajuan</span>
                </a>
            </div>
        </header>

        @if(session('success'))
            <div class="mb-6 bg-emerald-50 text-emerald-600 p-4 rounded-2xl flex items-center shadow-sm border border-emerald-100 animate-pulse">
                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-slate-400 text-xs tracking-wider border-b border-slate-50 uppercase">
                        <th class="py-5 px-8 font-bold">Jenis</th>
                        <th class="py-5 px-8 font-bold">Tanggal</th>
                        <th class="py-5 px-8 font-bold">Keterangan</th>
                        <th class="py-5 px-8 font-bold">Status</th>
                        <th class="py-5 px-8 font-bold text-center">Bukti</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @forelse($pengajuans as $item)
                        <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition">
                            <td class="py-5 px-8">
                                <div class="flex items-center space-x-3">
                                    @php
                                        $colors = [
                                            'izin' => 'bg-blue-100 text-blue-600',
                                            'sakit' => 'bg-red-100 text-red-600',
                                            'cuti' => 'bg-amber-100 text-amber-600',
                                        ];
                                        $icons = [
                                            'izin' => '<path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />',
                                            'sakit' => '<path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />',
                                            'cuti' => '<path d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-7.714 2.143L11 21l-2.286-6.857L1 12l7.714-2.143L11 3z" />',
                                        ];
                                    @endphp
                                    <div class="w-10 h-10 rounded-xl {{ $colors[$item->jenis_pengajuan] }} flex items-center justify-center">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            {!! $icons[$item->jenis_pengajuan] !!}
                                        </svg>
                                    </div>
                                    <span class="font-bold capitalize text-slate-700">{{ $item->jenis_pengajuan }}</span>
                                </div>
                            </td>
                            <td class="py-5 px-8">
                                <div class="text-slate-600 font-medium">
                                    {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }}
                                    @if($item->tanggal_mulai != $item->tanggal_selesai)
                                        <span class="text-slate-400 mx-1">-</span>
                                        {{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y') }}
                                    @endif
                                </div>
                            </td>
                            <td class="py-5 px-8">
                                <p class="text-slate-500 max-w-xs truncate" title="{{ $item->keterangan }}">{{ $item->keterangan }}</p>
                            </td>
                            <td class="py-5 px-8">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-amber-100 text-amber-600',
                                        'disetujui' => 'bg-emerald-100 text-emerald-600',
                                        'ditolak' => 'bg-rose-100 text-rose-600',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $statusColors[$item->status] }}">
                                    @if($item->status == 'pending')
                                        <span class="w-1.5 h-1.5 bg-amber-500 rounded-full mr-2 animate-pulse"></span>
                                    @endif
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="py-5 px-8 text-center">
                                @if($item->bukti_file)
                                    <a href="{{ asset('storage/bukti_pengajuan/' . $item->bukti_file) }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 bg-indigo-50 p-2 rounded-lg transition-colors inline-block">
                                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </a>
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/folder-is-empty-4064360-3363921.png" class="w-48 opacity-50 mb-4">
                                    <p class="text-slate-400 font-medium">Belum ada riwayat pengajuan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
