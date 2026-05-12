<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Absensi - AdminHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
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
<body class="bg-[#f0f4f8] text-slate-800 antialiased overflow-hidden selection:bg-indigo-100 selection:text-indigo-900 flex h-screen p-4 space-x-6" x-data="{ showModal: false }">
    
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
                    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Data Absensi</h1>
                    <p class="text-slate-500 font-medium mt-1">Pantau dan kelola kehadiran harian karyawan.</p>
                </div>
            </div>
            
            <div class="flex items-center space-x-6">
                <button @click="showModal = true" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl shadow-lg shadow-indigo-600/30 transition transform hover:-translate-y-1 flex items-center space-x-2 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Absenkan Karyawan</span>
                </button>
            </div>
        </header>

        <!-- Alert Success/Error -->
        @if(session('success'))
            <div class="mb-6 bg-emerald-50 text-emerald-600 p-4 rounded-2xl flex items-center shadow-sm border border-emerald-100 animate-fade-in">
                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 bg-rose-50 text-rose-600 p-4 rounded-2xl flex items-center shadow-sm border border-rose-100 animate-fade-in">
                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-bold">{{ session('error') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden mb-8">
            <div class="p-6 border-b border-slate-100 flex flex-col md:flex-row justify-between items-start md:items-center bg-slate-50/50 gap-4">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-800 tracking-tight">Riwayat Harian</h3>
                    <p class="text-xs text-slate-500 font-medium">Menampilkan data untuk tanggal: <span class="text-indigo-600 font-bold">{{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}</span></p>
                </div>
                <form action="{{ route('superadmin.absensi.index') }}" method="GET" class="flex items-center space-x-2">
                    <input type="date" name="date" value="{{ $date }}" class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition">
                    <button type="submit" class="p-2 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition shadow-sm font-bold text-sm px-4">
                        Filter
                    </button>
                    @if($date != \Carbon\Carbon::today()->toDateString())
                    <a href="{{ route('superadmin.absensi.index') }}" class="p-2 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 transition text-sm px-4 font-bold">
                        Hari Ini
                    </a>
                    @endif
                </form>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-slate-400 text-xs tracking-wider border-b border-slate-50 uppercase">
                            <th class="py-5 px-8 font-bold">Karyawan</th>
                            <th class="py-5 px-8 font-bold">Jam Masuk</th>
                            <th class="py-5 px-8 font-bold">Jam Keluar</th>
                            <th class="py-5 px-8 font-bold">Status</th>
                            <th class="py-5 px-8 font-bold">Laporan Tugas</th>
                            <th class="py-5 px-8 font-bold text-center">Bukti</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @forelse($absensis as $absen)
                            <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition-colors">
                                <td class="py-5 px-8">
                                    <div class="flex items-center space-x-4">
                                        @if($absen->user->foto_profil)
                                            <img src="{{ asset('storage/foto_profil/' . $absen->user->foto_profil) }}" class="w-10 h-10 rounded-xl object-cover">
                                        @else
                                            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">
                                                {{ substr($absen->user->name, 0, 1) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-bold text-slate-800">{{ $absen->user->name }}</div>
                                            <div class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter">{{ $absen->user->jabatan }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-5 px-8 font-bold text-slate-700">
                                    {{ $absen->jam_masuk ? \Carbon\Carbon::parse($absen->jam_masuk)->format('H:i') . ' WIB' : '--:--' }}
                                </td>
                                <td class="py-5 px-8 font-bold text-slate-700">
                                    {{ $absen->jam_keluar ? \Carbon\Carbon::parse($absen->jam_keluar)->format('H:i') . ' WIB' : '--:--' }}
                                </td>
                                <td class="py-5 px-8">
                                    @php
                                        $statusColors = [
                                            'hadir'     => 'bg-emerald-100/70 text-emerald-600 border-emerald-200',
                                            'terlambat' => 'bg-amber-100/70 text-amber-600 border-amber-200',
                                            'alfa'      => 'bg-rose-100/70 text-rose-600 border-rose-200',
                                            'izin'      => 'bg-blue-100/70 text-blue-600 border-blue-200',
                                            'sakit'     => 'bg-indigo-100/70 text-indigo-600 border-indigo-200',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-[10px] font-extrabold uppercase tracking-widest {{ $statusColors[$absen->status] ?? 'bg-slate-100 text-slate-600 border-slate-200' }} border">
                                        {{ $absen->status }}
                                    </span>
                                </td>
                                <td class="py-5 px-8">
                                    @if($absen->status_tugas)
                                        @php
                                            $tugasConfig = [
                                                'selesai'       => ['label' => '✅ Selesai',       'class' => 'bg-emerald-100 text-emerald-700 border-emerald-200'],
                                                'revisi'        => ['label' => '🔄 Revisi',         'class' => 'bg-amber-100 text-amber-700 border-amber-200'],
                                                'belum_selesai' => ['label' => '⏳ Belum Selesai', 'class' => 'bg-rose-100 text-rose-700 border-rose-200'],
                                            ];
                                            $cfg = $tugasConfig[$absen->status_tugas] ?? ['label' => $absen->status_tugas, 'class' => 'bg-slate-100 text-slate-600 border-slate-200'];
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-bold border {{ $cfg['class'] }}">
                                            {{ $cfg['label'] }}
                                        </span>
                                    @else
                                        <span class="text-slate-300 text-xs italic">—</span>
                                    @endif
                                </td>
                                <td class="py-5 px-8 text-center">
                                    @if($absen->bukti_foto || $absen->link_tugas)
                                        <button onclick="openDetailModal({{ $absen->id }}, '{{ $absen->user->name }}', '{{ $absen->status_tugas }}', '{{ $absen->bukti_foto ? asset('storage/'.$absen->bukti_foto) : '' }}', '{{ $absen->link_tugas }}')"
                                            class="inline-flex items-center space-x-1 text-indigo-600 hover:text-white bg-indigo-50 hover:bg-indigo-600 border border-indigo-100 hover:border-indigo-600 px-3 py-1.5 rounded-lg text-xs font-bold transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            <span>Detail</span>
                                        </button>
                                    @elseif(!$absen->jam_keluar)
                                        <span class="text-slate-300 text-xs">Belum pulang</span>
                                    @else
                                        <span class="text-slate-300 text-xs italic">Tidak ada</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-20 text-center">
                                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800532.png" class="w-48 mx-auto opacity-30 mb-4 px-10">
                                    <p class="text-slate-400 font-bold">Tidak ada data absensi untuk tanggal ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Detail Laporan Kerja -->
        <div id="detail-modal" style="display:none;position:fixed;inset:0;z-index:200;align-items:center;justify-content:center;background:rgba(15,23,42,0.55);backdrop-filter:blur(6px);" class="flex">
            <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-lg mx-4 overflow-hidden">
                <div class="px-8 py-5 bg-gradient-to-r from-indigo-600 to-violet-600 text-white flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-extrabold">📋 Detail Laporan Kerja</h3>
                        <p id="modal-nama" class="text-indigo-100 text-xs mt-0.5"></p>
                    </div>
                    <button onclick="closeDetailModal()" class="p-2 hover:bg-white/10 rounded-xl transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-8 space-y-5">
                    <!-- Status Tugas -->
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Status Pekerjaan</p>
                        <div id="modal-status-badge"></div>
                    </div>
                    <!-- Bukti Foto -->
                    <div id="modal-foto-wrap" class="hidden">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Bukti Foto</p>
                        <a id="modal-foto-link" href="#" target="_blank">
                            <img id="modal-foto" src="" alt="Bukti Foto" class="w-full rounded-2xl object-cover max-h-72 border border-slate-100 hover:opacity-90 transition cursor-zoom-in">
                        </a>
                        <p class="text-[10px] text-slate-400 mt-1">Klik foto untuk membuka ukuran penuh</p>
                    </div>
                    <!-- Link Tugas -->
                    <div id="modal-link-wrap" class="hidden">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Link Hasil Kerja</p>
                        <a id="modal-link" href="#" target="_blank" class="flex items-center space-x-2 bg-indigo-50 hover:bg-indigo-100 border border-indigo-100 text-indigo-600 px-4 py-3 rounded-xl text-sm font-bold transition truncate">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <span id="modal-link-text" class="truncate"></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function openDetailModal(id, nama, statusTugas, fotoUrl, linkUrl) {
                document.getElementById('modal-nama').textContent = nama;
                document.getElementById('detail-modal').style.display = 'flex';

                // Badge status
                const badgeMap = {
                    'selesai':       '<span class="inline-flex items-center px-4 py-1.5 rounded-xl text-sm font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">✅ Selesai</span>',
                    'revisi':        '<span class="inline-flex items-center px-4 py-1.5 rounded-xl text-sm font-bold bg-amber-100 text-amber-700 border border-amber-200">🔄 Perlu Revisi</span>',
                    'belum_selesai': '<span class="inline-flex items-center px-4 py-1.5 rounded-xl text-sm font-bold bg-rose-100 text-rose-700 border border-rose-200">⏳ Belum Selesai</span>',
                };
                document.getElementById('modal-status-badge').innerHTML = badgeMap[statusTugas] || statusTugas;

                // Foto
                const fotoWrap = document.getElementById('modal-foto-wrap');
                if (fotoUrl) {
                    document.getElementById('modal-foto').src = fotoUrl;
                    document.getElementById('modal-foto-link').href = fotoUrl;
                    fotoWrap.classList.remove('hidden');
                } else {
                    fotoWrap.classList.add('hidden');
                }

                // Link
                const linkWrap = document.getElementById('modal-link-wrap');
                if (linkUrl) {
                    document.getElementById('modal-link').href = linkUrl;
                    document.getElementById('modal-link-text').textContent = linkUrl;
                    linkWrap.classList.remove('hidden');
                } else {
                    linkWrap.classList.add('hidden');
                }
            }

            function closeDetailModal() {
                document.getElementById('detail-modal').style.display = 'none';
            }
        </script>


        <!-- Manual Absen Modal -->
        <div x-show="showModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" x-cloak>
            <div @click.away="showModal = false" class="bg-white rounded-[2.5rem] shadow-2xl w-full max-w-lg overflow-hidden animate-pop-in">
                <div class="px-8 py-6 bg-indigo-600 text-white flex justify-between items-center">
                    <div>
                        <h3 class="text-xl font-extrabold tracking-tight">Absenkan Karyawan</h3>
                        <p class="text-indigo-100 text-xs font-medium mt-1">Entri data absensi manual oleh admin.</p>
                    </div>
                    <button @click="showModal = false" class="p-2 hover:bg-white/10 rounded-xl transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <form action="{{ route('superadmin.absensi.manual') }}" method="POST" class="p-8 space-y-5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">Pilih Karyawan</label>
                        <select name="user_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition font-medium text-sm">
                            <option value="" disabled selected>Pilih Karyawan...</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->name }} ({{ $emp->nik }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">Tanggal</label>
                            <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition font-medium text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">Status Kehadiran</label>
                            <select name="status" required class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition font-medium text-sm">
                                <option value="hadir">Hadir</option>
                                <option value="terlambat">Terlambat</option>
                                <option value="izin">Izin</option>
                                <option value="sakit">Sakit</option>
                                <option value="alfa">Alfa</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">Jam Masuk</label>
                            <input type="time" name="jam_masuk" value="08:00" required class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition font-medium text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">Jam Keluar</label>
                            <input type="time" name="jam_keluar" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition font-medium text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">Catatan</label>
                        <textarea name="catatan" rows="3" placeholder="Contoh: Karyawan lupa absen karena PC bermasalah" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition font-medium text-sm"></textarea>
                    </div>

                    <div class="pt-4 flex space-x-3">
                        <button type="button" @click="showModal = false" class="flex-1 py-4 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-2xl transition font-bold text-sm">
                            Batal
                        </button>
                        <button type="submit" class="flex-[2] py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl shadow-xl shadow-indigo-600/20 transition transform hover:-translate-y-1 font-bold text-sm">
                            Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

</body>
</html>
