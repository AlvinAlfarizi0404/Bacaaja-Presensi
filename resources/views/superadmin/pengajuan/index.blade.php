<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Pengajuan - AdminHub</title>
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
        .sidebar-closed .logo-container { padding-left: 0; padding-right: 0; justify-content: center; }
    </style>
</head>
<body class="bg-[#f0f4f8] text-slate-800 antialiased overflow-hidden selection:bg-indigo-100 selection:text-indigo-900 flex h-screen p-4 space-x-6">
    
    @include('superadmin.sidebaradmin')

    <main class="flex-1 h-full overflow-y-auto pr-2 pb-4">
        
        <header class="flex justify-between items-center mb-8 pr-4 pt-2">
            <div class="flex items-center space-x-4">
                <button onclick="document.body.classList.toggle('sidebar-closed')" class="p-2 bg-white rounded-xl shadow-sm border border-slate-100 text-slate-500 hover:text-indigo-600 transition hover:shadow">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                </button>
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Review Pengajuan</h1>
                    <p class="text-slate-500 font-medium mt-1">Verifikasi pengajuan izin, sakit, dan cuti karyawan.</p>
                </div>
            </div>
        </header>

        @if(session('success'))
            <div class="mb-6 bg-emerald-50 text-emerald-600 p-4 rounded-2xl flex items-center shadow-sm border border-emerald-100">
                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-slate-400 text-xs tracking-wider border-b border-slate-50 uppercase">
                            <th class="py-5 px-8 font-bold">Karyawan</th>
                            <th class="py-5 px-8 font-bold">Jenis & Tanggal</th>
                            <th class="py-5 px-8 font-bold">Keterangan</th>
                            <th class="py-5 px-8 font-bold">Bukti</th>
                            <th class="py-5 px-8 font-bold">Status</th>
                            <th class="py-5 px-8 font-bold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @forelse($pengajuans as $item)
                            <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition">
                                <td class="py-5 px-8">
                                    <div class="flex items-center space-x-3">
                                        @if($item->user->foto_profil)
                                            <img src="{{ asset('storage/foto_profil/' . $item->user->foto_profil) }}" class="w-10 h-10 rounded-xl object-cover shadow-sm">
                                        @else
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($item->user->name) }}&background=f1f5f9&color=64748b" class="w-10 h-10 rounded-xl">
                                        @endif
                                        <div>
                                            <div class="font-bold text-slate-700">{{ $item->user->name }}</div>
                                            <div class="text-[10px] text-indigo-500 font-bold uppercase tracking-tighter">{{ $item->user->jabatan }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-5 px-8">
                                    <div class="flex items-center space-x-2 mb-1">
                                        @php
                                            $types = [
                                                'izin' => ['bg' => 'bg-blue-100 text-blue-600', 'label' => 'Izin'],
                                                'sakit' => ['bg' => 'bg-red-100 text-red-600', 'label' => 'Sakit'],
                                                'cuti' => ['bg' => 'bg-amber-100 text-amber-600', 'label' => 'Cuti'],
                                            ];
                                        @endphp
                                        <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold uppercase {{ $types[$item->jenis_pengajuan]['bg'] }}">
                                            {{ $types[$item->jenis_pengajuan]['label'] }}
                                        </span>
                                    </div>
                                    <div class="text-slate-600 font-medium text-xs">
                                        {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M') }} - {{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y') }}
                                    </div>
                                </td>
                                <td class="py-5 px-8">
                                    <p class="text-slate-500 max-w-xs line-clamp-2" title="{{ $item->keterangan }}">{{ $item->keterangan }}</p>
                                </td>
                                <td class="py-5 px-8">
                                    @if($item->bukti_file)
                                        <a href="{{ asset('storage/bukti_pengajuan/' . $item->bukti_file) }}" target="_blank" class="flex items-center text-indigo-600 font-bold hover:underline">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            Lihat File
                                        </a>
                                    @else
                                        <span class="text-slate-300 italic">Tidak ada bukti</span>
                                    @endif
                                </td>
                                <td class="py-5 px-8">
                                    @php
                                        $statuses = [
                                            'pending' => 'bg-slate-100 text-slate-500',
                                            'disetujui' => 'bg-emerald-100 text-emerald-600',
                                            'ditolak' => 'bg-rose-100 text-rose-600',
                                        ];
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statuses[$item->status] }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td class="py-5 px-8 text-center">
                                    @if($item->status == 'pending')
                                        <div class="flex items-center justify-center space-x-2">
                                            <form action="{{ route('superadmin.pengajuan.update', $item->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="disetujui">
                                                <button type="submit" class="p-2 bg-emerald-50 text-emerald-600 rounded-xl hover:bg-emerald-100 transition-colors border border-emerald-100 shadow-sm" title="Setujui">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                </button>
                                            </form>
                                            <form action="{{ route('superadmin.pengajuan.update', $item->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="ditolak">
                                                <button type="submit" class="p-2 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-100 transition-colors border border-rose-100 shadow-sm" title="Tolak">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-slate-400 font-medium italic">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-20 text-center">
                                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/folder-is-empty-4064360-3363921.png" class="w-48 mx-auto opacity-50 mb-4">
                                    <p class="text-slate-400 font-bold">Belum ada pengajuan untuk direview.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>
