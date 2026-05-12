<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pengajuan - AbsenKu</title>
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
                    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Buat Pengajuan</h1>
                </div>
            </div>
            
            <div class="flex items-center space-x-6">
                <a href="{{ route('pengajuan.index') }}" class="text-slate-500 font-bold hover:text-indigo-600 transition flex items-center space-x-2 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span>Kembali</span>
                </a>
            </div>
        </header>

        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden relative">
                <div class="h-32 bg-indigo-500 w-full relative overflow-hidden">
                    <div class="absolute top-0 right-0 -mr-8 -mt-8 w-64 h-64 rounded-full bg-white opacity-10 blur-3xl"></div>
                    <div class="absolute bottom-0 left-1/4 w-48 h-48 rounded-full bg-indigo-400 opacity-20 blur-2xl"></div>
                    <div class="absolute inset-0 flex items-center px-8">
                        <h2 class="text-white text-xl font-bold flex items-center">
                            <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Formulir Pengajuan Karyawan
                        </h2>
                    </div>
                </div>

                <div class="p-8">
                    <form action="{{ route('pengajuan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Jenis Pengajuan -->
                            <div class="md:col-span-2">
                                <label for="jenis_pengajuan" class="block text-sm font-bold text-slate-700 mb-2">Jenis Pengajuan</label>
                                <div class="grid grid-cols-3 gap-4">
                                    <label class="relative flex flex-col items-center p-4 bg-slate-50 border border-slate-200 rounded-2xl cursor-pointer hover:border-indigo-300 transition group has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50">
                                        <input type="radio" name="jenis_pengajuan" value="izin" class="sr-only" required {{ old('jenis_pengajuan') == 'izin' ? 'checked' : '' }} onchange="toggleBukti(this.value)">
                                        <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center mb-2 group-has-[:checked]:bg-indigo-600 group-has-[:checked]:text-white transition">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        </div>
                                        <span class="text-sm font-bold text-slate-700 group-has-[:checked]:text-indigo-600">Izin Harian</span>
                                    </label>
                                    
                                    <label class="relative flex flex-col items-center p-4 bg-slate-50 border border-slate-200 rounded-2xl cursor-pointer hover:border-indigo-300 transition group has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50">
                                        <input type="radio" name="jenis_pengajuan" value="sakit" class="sr-only" required {{ old('jenis_pengajuan') == 'sakit' ? 'checked' : '' }} onchange="toggleBukti(this.value)">
                                        <div class="w-12 h-12 rounded-xl bg-red-100 text-red-600 flex items-center justify-center mb-2 group-has-[:checked]:bg-indigo-600 group-has-[:checked]:text-white transition">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                        </div>
                                        <span class="text-sm font-bold text-slate-700 group-has-[:checked]:text-indigo-600">Sakit</span>
                                    </label>

                                    <label class="relative flex flex-col items-center p-4 bg-slate-50 border border-slate-200 rounded-2xl cursor-pointer hover:border-indigo-300 transition group has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50">
                                        <input type="radio" name="jenis_pengajuan" value="cuti" class="sr-only" required {{ old('jenis_pengajuan') == 'cuti' ? 'checked' : '' }} onchange="toggleBukti(this.value)">
                                        <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center mb-2 group-has-[:checked]:bg-indigo-600 group-has-[:checked]:text-white transition">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-7.714 2.143L11 21l-2.286-6.857L1 12l7.714-2.143L11 3z"></path></svg>
                                        </div>
                                        <span class="text-sm font-bold text-slate-700 group-has-[:checked]:text-indigo-600">Cuti</span>
                                    </label>
                                </div>
                                @error('jenis_pengajuan')<p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>@enderror
                            </div>

                            <!-- Tanggal Mulai -->
                            <div>
                                <label for="tanggal_mulai" class="block text-sm font-bold text-slate-700 mb-2">Mulai Tanggal</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    </div>
                                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" class="pl-10 shadow-sm bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 font-medium transition hover:border-indigo-300" required onchange="setMinEndDate(this.value)">
                                </div>
                                @error('tanggal_mulai')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                            </div>

                            <!-- Tanggal Selesai -->
                            <div>
                                <label for="tanggal_selesai" class="block text-sm font-bold text-slate-700 mb-2">Sampai Tanggal</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    </div>
                                    <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" class="pl-10 shadow-sm bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 font-medium transition hover:border-indigo-300" required>
                                </div>
                                @error('tanggal_selesai')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                            </div>

                            <!-- Keterangan -->
                            <div class="md:col-span-2">
                                <label for="keterangan" class="block text-sm font-bold text-slate-700 mb-2">Alasan / Keterangan</label>
                                <textarea id="keterangan" name="keterangan" rows="4" class="shadow-sm bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-4 font-medium transition hover:border-indigo-300" placeholder="Jelaskan kebutuhan pengajuan Anda secara detail..." required>{{ old('keterangan') }}</textarea>
                                @error('keterangan')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                            </div>

                            <!-- Bukti File -->
                            <div class="md:col-span-2" id="bukti_container">
                                <label for="bukti_file" class="block text-sm font-bold text-slate-700 mb-2">
                                    Bukti Lampiran 
                                    <span id="bukti_required_label" class="text-xs text-rose-500 font-bold ml-1 hidden">(Wajib untuk Sakit)</span>
                                </label>
                                <div class="flex items-center justify-center w-full">
                                    <label for="bukti_file" class="flex flex-col items-center justify-center w-full h-32 border-2 border-slate-200 border-dashed rounded-2xl cursor-pointer bg-slate-50 hover:bg-slate-100 transition hover:border-indigo-300">
                                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                            <svg class="w-8 h-8 mb-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                            <p class="mb-2 text-sm text-slate-500"><span class="font-bold">Klik untuk upload</span> atau drag and drop</p>
                                            <p class="text-xs text-slate-400">PNG, JPG or JPEG (MAX. 2MB)</p>
                                        </div>
                                        <input id="bukti_file" name="bukti_file" type="file" class="hidden" accept="image/*" onchange="updateFileName(this)" />
                                    </label>
                                </div>
                                <div id="fileName" class="mt-2 text-sm text-indigo-600 font-bold hidden"></div>
                                @error('bukti_file')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="flex items-center justify-end pt-6 border-t border-slate-100">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-10 rounded-2xl shadow-xl shadow-indigo-600/30 transition transform hover:-translate-y-1 flex items-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path></svg>
                                <span>Kirim Pengajuan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script>
        function toggleBukti(value) {
            const label = document.getElementById('bukti_required_label');
            if (value === 'sakit') {
                label.classList.remove('hidden');
            } else {
                label.classList.add('hidden');
            }
        }

        function setMinEndDate(startDate) {
            const endDateInput = document.getElementById('tanggal_selesai');
            endDateInput.min = startDate;
            if (!endDateInput.value || endDateInput.value < startDate) {
                endDateInput.value = startDate;
            }
        }

        function updateFileName(input) {
            const display = document.getElementById('fileName');
            if (input.files && input.files[0]) {
                display.innerText = '✓ Terpilih: ' + input.files[0].name;
                display.classList.remove('hidden');
            } else {
                display.classList.add('hidden');
            }
        }

        // Initialize display if old value exists
        window.onload = function() {
            const selectedType = document.querySelector('input[name="jenis_pengajuan"]:checked');
            if (selectedType) toggleBukti(selectedType.value);
            
            const startDate = document.getElementById('tanggal_mulai').value;
            if (startDate) setMinEndDate(startDate);
        }
    </script>
</body>
</html>
