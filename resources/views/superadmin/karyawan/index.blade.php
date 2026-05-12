<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Karyawan - AdminHub</title>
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
                    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Data Karyawan</h1>
                    <p class="text-slate-500 font-medium mt-1">Kelola informasi dan akun seluruh karyawan.</p>
                </div>
            </div>
            
            <div class="flex items-center space-x-6">
                <a href="{{ route('superadmin.karyawan.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl shadow-lg shadow-indigo-600/30 transition transform hover:-translate-y-1 flex items-center space-x-2 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Tambah Karyawan</span>
                </a>
            </div>
        </header>

        <!-- Alert Success -->
        @if(session('success'))
            <div class="mb-6 bg-emerald-50 text-emerald-600 p-4 rounded-2xl flex items-center shadow-sm border border-emerald-100 animate-fade-in">
                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 class="text-lg font-extrabold text-slate-800 tracking-tight">Daftar Karyawan Aktif</h3>
                <div class="text-sm font-medium text-slate-500">Total: <span class="text-indigo-600 font-bold">{{ $employees->count() }} Orang</span></div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-slate-400 text-xs tracking-wider border-b border-slate-50 uppercase">
                            <th class="py-5 px-8 font-bold">Karyawan</th>
                            <th class="py-5 px-8 font-bold">NIK / Username</th>
                            <th class="py-5 px-8 font-bold">Jabatan</th>
                            <th class="py-5 px-8 font-bold">Kontak</th>
                            <th class="py-5 px-8 font-bold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @forelse($employees as $employee)
                            <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition-colors">
                                <td class="py-5 px-8">
                                    <div class="flex items-center space-x-4">
                                        <div class="relative">
                                            @if($employee->foto_profil)
                                                <img src="{{ asset('storage/foto_profil/' . $employee->foto_profil) }}" class="w-12 h-12 rounded-2xl object-cover border-2 border-white shadow-sm">
                                            @else
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($employee->name) }}&background=f1f5f9&color=64748b&size=128" class="w-12 h-12 rounded-2xl border-2 border-white shadow-sm">
                                            @endif
                                            <span class="absolute bottom-0 right-0 w-3 h-3 bg-emerald-500 border-2 border-white rounded-full"></span>
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-800">{{ $employee->name }}</div>
                                            <div class="text-xs text-slate-500 font-medium">Terdaftar: {{ $employee->created_at->format('d M Y') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-5 px-8">
                                    <div class="font-bold text-slate-700">{{ $employee->nik }}</div>
                                    <div class="text-xs text-indigo-500 font-bold">{{ '@' . $employee->username }}</div>
                                </td>
                                <td class="py-5 px-8">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-600 uppercase tracking-wider">
                                        {{ $employee->jabatan }}
                                    </span>
                                </td>
                                <td class="py-5 px-8">
                                    <div class="text-slate-700 font-medium flex items-center mb-1">
                                        <svg class="w-3.5 h-3.5 mr-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                        {{ $employee->email }}
                                    </div>
                                    <div class="text-slate-500 text-xs flex items-center">
                                        <svg class="w-3.5 h-3.5 mr-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                        {{ $employee->no_hp }}
                                    </div>
                                </td>
                                <td class="py-5 px-8 text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        <form action="{{ route('superadmin.karyawan.destroy', $employee->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus karyawan ini? Semua data terkait akan ikut terhapus.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-100 transition-colors border border-rose-100 shadow-sm" title="Hapus Karyawan">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-20 text-center">
                                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800532.png" class="w-64 mx-auto opacity-50 mb-4">
                                    <p class="text-slate-400 font-bold">Belum ada karyawan yang terdaftar.</p>
                                    <a href="{{ route('superadmin.karyawan.create') }}" class="text-indigo-600 font-bold hover:underline mt-2 inline-block text-sm">Tambah Karyawan Baru</a>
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
