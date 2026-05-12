<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - AbsenKu</title>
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
        .sidebar-closed .promo-box { display: none !important; }
        .sidebar-closed .logo-container { padding-left: 0; padding-right: 0; justify-content: center; }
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
                    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Profil Saya</h1>
                </div>
            </div>
            
            <div class="flex items-center space-x-6">
                <!-- Profile Header -->
                <div class="flex items-center space-x-3 cursor-pointer pl-2">
                    <div class="text-right hidden md:block">
                        <p class="text-sm font-bold text-slate-700">{{ $user->name ?? $user->username }}</p>
                    </div>
                    @if($user->foto_profil)
                        <img src="{{ asset('storage/foto_profil/' . $user->foto_profil) }}" alt="User Avatar" class="w-10 h-10 rounded-full shadow-sm border-2 border-white object-cover">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name ?? $user->username) }}&background=6366f1&color=fff" alt="User Avatar" class="w-10 h-10 rounded-full shadow-sm border-2 border-white object-cover">
                    @endif
                </div>
            </div>
        </header>

        <div class="max-w-4xl mx-auto space-y-8">
            
            <!-- Alert Success -->
            @if(session('success'))
                <div class="bg-emerald-50 text-emerald-600 p-4 rounded-2xl flex items-center shadow-sm border border-emerald-100 animate-pulse">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="font-bold">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden relative">
                <!-- Decorative Top -->
                <div class="h-32 bg-indigo-500 w-full relative overflow-hidden">
                    <div class="absolute top-0 right-0 -mr-8 -mt-8 w-64 h-64 rounded-full bg-white opacity-10 blur-3xl"></div>
                    <div class="absolute bottom-0 left-1/4 w-48 h-48 rounded-full bg-indigo-400 opacity-20 blur-2xl"></div>
                </div>

                <div class="px-8 pb-8">
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <!-- Profile Image Section -->
                        <div class="relative -mt-16 mb-8 flex flex-col items-center sm:items-start sm:flex-row sm:space-x-6">
                            <div class="relative group">
                                <div class="w-32 h-32 rounded-full border-4 border-white shadow-lg overflow-hidden bg-white">
                                    @if($user->foto_profil)
                                        <img src="{{ asset('storage/foto_profil/' . $user->foto_profil) }}" alt="Profile Photo" id="photoPreview" class="w-full h-full object-cover">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name ?? $user->username) }}&background=e0e7ff&color=4f46e5&size=256" alt="Profile Photo" id="photoPreview" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <label for="foto_profil" class="absolute inset-0 w-full h-full bg-black/50 text-white rounded-full flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer backdrop-blur-sm">
                                    <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <span class="text-xs font-bold">Ubah Foto</span>
                                </label>
                                <input type="file" id="foto_profil" name="foto_profil" class="hidden" accept="image/*" onchange="previewImage(this)">
                            </div>
                            
                            <div class="mt-4 sm:mt-16 text-center sm:text-left">
                                <h2 class="text-2xl font-extrabold text-slate-800">{{ $user->name ?? $user->username }}</h2>
                                <p class="text-indigo-500 font-bold uppercase tracking-wider text-xs">{{ $user->jabatan ?? 'Karyawan' }}</p>
                                @error('foto_profil')
                                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <!-- NIK -->
                            <div>
                                <label for="nik" class="block text-sm font-bold text-slate-700 mb-2">Nomor Induk Karyawan (NIK)</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" /></svg>
                                    </div>
                                    <input type="text" id="nik" name="nik" value="{{ old('nik', $user->nik) }}" class="pl-10 shadow-sm bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 font-medium transition hover:border-indigo-300" required>
                                </div>
                                @error('nik')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                            </div>

                            <!-- Username -->
                            <div>
                                <label for="username" class="block text-sm font-bold text-slate-700 mb-2">Username</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                    </div>
                                    <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" class="pl-10 shadow-sm bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 font-medium transition hover:border-indigo-300" required>
                                </div>
                                @error('username')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-bold text-slate-700 mb-2">Email Valid</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                    </div>
                                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="pl-10 shadow-sm bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 font-medium transition hover:border-indigo-300" required>
                                </div>
                                @error('email')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                            </div>

                            <!-- No HP -->
                            <div>
                                <label for="no_hp" class="block text-sm font-bold text-slate-700 mb-2">Nomor Handphone</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                                    </div>
                                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="pl-10 shadow-sm bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 font-medium transition hover:border-indigo-300" required>
                                </div>
                                @error('no_hp')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                            </div>

                            <!-- Jabatan -->
                            <div>
                                <label for="jabatan" class="block text-sm font-bold text-slate-700 mb-2">Jabatan</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                    </div>
                                    <select id="jabatan" name="jabatan" class="pl-10 shadow-sm bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 font-medium transition hover:border-indigo-300 appearance-none bg-no-repeat bg-[right_1rem_center] bg-[length:1em_1em]" style="background-image: url('data:image/svg+xml;charset=UTF-8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 20 20%22 fill=%22currentColor%22><path fill-rule=%22evenodd%22 d=%22M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z%22 clip-rule=%22evenodd%22 /></svg>');">
                                        <option value="koordinator" {{ old('jabatan', $user->jabatan) == 'koordinator' ? 'selected' : '' }}>Koordinator</option>
                                        <option value="admin" {{ old('jabatan', $user->jabatan) == 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="editor" {{ old('jabatan', $user->jabatan) == 'editor' ? 'selected' : '' }}>Editor</option>
                                        <option value="redaksi" {{ old('jabatan', $user->jabatan) == 'redaksi' ? 'selected' : '' }}>Redaksi</option>
                                    </select>
                                </div>
                                @error('jabatan')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <!-- Divider -->
                        <div class="relative py-6">
                            <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                <div class="w-full border-t border-slate-100"></div>
                            </div>
                            <div class="relative flex justify-start">
                                <span class="pr-3 bg-white text-sm font-extrabold text-slate-800 tracking-wider uppercase">
                                    Keamanan Akun
                                </span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <!-- Password -->
                            <div>
                                <label for="password" class="block text-sm font-bold text-slate-700 mb-2">Password Baru <span class="text-xs text-slate-400 font-normal">(Kosongkan jika tidak diubah)</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                                    </div>
                                    <input type="password" id="password" name="password" class="pl-10 shadow-sm bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 font-medium transition hover:border-indigo-300">
                                </div>
                                @error('password')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                            </div>

                            <!-- Konfirmasi Password -->
                            <div>
                                <label for="password_confirmation" class="block text-sm font-bold text-slate-700 mb-2">Konfirmasi Password</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                                    </div>
                                    <input type="password" id="password_confirmation" name="password_confirmation" class="pl-10 shadow-sm bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 font-medium transition hover:border-indigo-300">
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end pt-4 border-t border-slate-100">
                            <a href="{{ route('dashboard') }}" class="text-slate-500 font-bold hover:text-slate-700 transition mr-6 text-sm">Batal</a>
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-8 rounded-xl shadow-lg shadow-indigo-600/30 transition transform hover:-translate-y-0.5 flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span>Simpan Perubahan</span>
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
