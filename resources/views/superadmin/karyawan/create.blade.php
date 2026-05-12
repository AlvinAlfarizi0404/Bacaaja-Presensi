<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Karyawan - AdminHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
                    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Karyawan Baru</h1>
                    <p class="text-slate-500 font-medium mt-1">Daftarkan akun karyawan secara manual.</p>
                </div>
            </div>
            
            <div class="flex items-center space-x-6">
                <a href="{{ route('superadmin.karyawan.index') }}" class="text-slate-500 font-bold hover:text-indigo-600 transition flex items-center space-x-2 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span>Kembali</span>
                </a>
            </div>
        </header>

        <div class="max-w-4xl mx-auto mb-10">
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden relative">
                <!-- Banner Decoration -->
                <div class="h-32 bg-slate-900 w-full relative overflow-hidden">
                    <div class="absolute top-0 right-0 -mr-8 -mt-8 w-64 h-64 rounded-full bg-indigo-500/10 blur-3xl"></div>
                    <div class="absolute bottom-0 left-1/4 w-48 h-48 rounded-full bg-white/5 blur-2xl"></div>
                    <div class="absolute inset-0 flex items-center px-10">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center text-white">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                            </div>
                            <div>
                                <h2 class="text-white text-xl font-bold">Formulir Pendaftaran</h2>
                                <p class="text-slate-400 text-xs font-medium">Lengkapi biodata karyawan di bawah ini.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-10">
                    <form action="{{ route('superadmin.karyawan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                        @csrf
                        
                        <!-- Profile Image Upload -->
                        <div class="flex flex-col items-center sm:flex-row sm:space-x-8 pb-8 border-b border-slate-100">
                            <div class="relative group">
                                <div class="w-32 h-32 rounded-3xl border-4 border-slate-50 shadow-md overflow-hidden bg-slate-100">
                                    <img src="https://ui-avatars.com/api/?name=User&background=f1f5f9&color=64748b&size=256" id="photoPreview" class="w-full h-full object-cover">
                                </div>
                                <label for="foto_profil" class="absolute inset-0 w-full h-full bg-slate-900/60 text-white rounded-3xl flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer backdrop-blur-xs">
                                    <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <span class="text-[10px] font-bold uppercase tracking-wider">Pilih Foto</span>
                                </label>
                                <input type="file" id="foto_profil" name="foto_profil" class="hidden" accept="image/*" onchange="previewImage(this)">
                            </div>
                            <div class="mt-6 sm:mt-0 max-w-xs text-center sm:text-left">
                                <h4 class="text-sm font-bold text-slate-800 mb-1">Foto Profil Karyawan</h4>
                                <p class="text-xs text-slate-500 leading-relaxed">Gunakan foto formal dengan latar belakang polos. Maksimal ukuran file 2MB (JPG/PNG).</p>
                                @error('foto_profil')<p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                            <!-- NIK -->
                            <div>
                                <label for="nik" class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Nomor Induk Karyawan (NIK)</label>
                                <input type="text" id="nik" name="nik" value="{{ old('nik') }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 block p-3.5 font-medium transition hover:border-slate-300" placeholder="Contoh: 32710..." required>
                                @error('nik')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                            </div>

                            <!-- Nama Lengkap -->
                            <div>
                                <label for="name" class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Nama Lengkap</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 block p-3.5 font-medium transition hover:border-slate-300" placeholder="Masukkan nama lengkap..." required>
                                @error('name')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                            </div>

                            <!-- Username -->
                            <div>
                                <label for="username" class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Username Akun</label>
                                <input type="text" id="username" name="username" value="{{ old('username') }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 block p-3.5 font-medium transition hover:border-slate-300" placeholder="userbaru123" required>
                                @error('username')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Alamat Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 block p-3.5 font-medium transition hover:border-slate-300" placeholder="karyawan@email.com" required>
                                @error('email')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                            </div>

                            <!-- No HP -->
                            <div>
                                <label for="no_hp" class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Nomor Handphone</label>
                                <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 block p-3.5 font-medium transition hover:border-slate-300" placeholder="08xxxxxxxx" required>
                                @error('no_hp')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                            </div>

                            <!-- Jabatan -->
                            <div>
                                <label for="jabatan" class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Jabatan Perusahaan</label>
                                <select id="jabatan" name="jabatan" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 block p-3.5 font-medium transition hover:border-slate-300 appearance-none bg-no-repeat bg-[right_1rem_center] bg-[length:1em_1em]" style="background-image: url('data:image/svg+xml;charset=UTF-8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 20 20%22 fill=%22currentColor%22><path fill-rule=%22evenodd%22 d=%22M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z%22 clip-rule=%22evenodd%22 /></svg>');" required>
                                    <option value="" disabled selected>Pilih Jabatan...</option>
                                    <option value="koordinator" {{ old('jabatan') == 'koordinator' ? 'selected' : '' }}>Koordinator</option>
                                    <option value="admin" {{ old('jabatan') == 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="editor" {{ old('jabatan') == 'editor' ? 'selected' : '' }}>Editor</option>
                                    <option value="redaksi" {{ old('jabatan') == 'redaksi' ? 'selected' : '' }}>Redaksi</option>
                                </select>
                                @error('jabatan')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                            </div>

                            <!-- Password -->
                            <div>
                                <label for="password" class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Password Default</label>
                                <input type="password" id="password" name="password" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 block p-3.5 font-medium transition hover:border-slate-300" placeholder="********" required>
                                @error('password')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                            </div>

                            <!-- Konfirmasi Password -->
                            <div>
                                <label for="password_confirmation" class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Ulangi Password</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 block p-3.5 font-medium transition hover:border-slate-300" placeholder="********" required>
                            </div>
                        </div>

                        <div class="flex items-center justify-end pt-8 border-t border-slate-100">
                            <a href="{{ route('superadmin.karyawan.index') }}" class="text-slate-500 font-bold hover:text-slate-800 transition mr-8 text-sm">Batal</a>
                            <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-bold py-4 px-12 rounded-2xl shadow-xl shadow-slate-900/10 transition transform hover:-translate-y-1 flex items-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                <span>Daftarkan Karyawan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('photoPreview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
