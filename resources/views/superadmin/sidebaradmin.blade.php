<aside class="w-[280px] min-w-[280px] bg-slate-900 flex flex-col rounded-[2rem] overflow-hidden shadow-xl shadow-slate-900/10 z-50">
    <!-- Logo -->
    <div class="logo-container px-8 py-8 flex items-center space-x-3 mb-2 transition-all">
        <div class="w-10 h-10 min-w-[40px] bg-indigo-600 rounded-xl flex items-center justify-center font-bold text-white text-xl shadow-sm">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <span class="hide-text text-2xl font-bold tracking-wide text-white whitespace-nowrap">Admin<span class="text-indigo-400">Hub</span></span>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-4 space-y-2 mt-4 overflow-y-auto custom-scrollbar">
        <!-- Inactive Nav -->
        <a href="{{ route('superadmin.dashboard') }}" class="nav-link flex items-center space-x-3 px-4 py-3.5 rounded-2xl text-slate-400 hover:bg-slate-800 hover:text-white transition-all font-medium ml-1 {{ request()->routeIs('superadmin.dashboard') ? 'bg-indigo-600 text-white font-bold shadow-md relative' : '' }}">
            @if(request()->routeIs('superadmin.dashboard'))
                <div class="hide-text absolute left-0 top-1/2 transform -translate-y-1/2 w-1.5 h-8 bg-white rounded-r-full"></div>
            @endif
            <svg class="w-5 h-5 ml-1 min-w-[20px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            <span class="hide-text whitespace-nowrap">Dashboard</span>
        </a>

        <!-- Inactive Nav -->
        <a href="{{ route('superadmin.karyawan.index') }}" class="nav-link flex items-center space-x-3 px-4 py-3.5 rounded-2xl text-slate-400 hover:bg-slate-800 hover:text-white transition-all font-medium ml-1 {{ request()->routeIs('superadmin.karyawan.*') ? 'bg-indigo-600 text-white font-bold shadow-md' : '' }}">
            <svg class="w-5 h-5 min-w-[20px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            <span class="hide-text whitespace-nowrap">Data Karyawan</span>
        </a>

        <a href="{{ route('superadmin.absensi.index') }}" class="nav-link flex items-center space-x-3 px-4 py-3.5 rounded-2xl text-slate-400 hover:bg-slate-800 hover:text-white transition-all font-medium ml-1 {{ request()->routeIs('superadmin.absensi.*') ? 'bg-indigo-600 text-white font-bold shadow-md' : '' }}">
            <svg class="w-5 h-5 min-w-[20px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
            <span class="hide-text whitespace-nowrap">Data Absensi</span>
        </a>

        @php
            $pendingCount = \App\Models\Pengajuan::where('status', 'pending')->count();
        @endphp
        <a href="{{ route('superadmin.pengajuan.index') }}" class="nav-link flex items-center justify-between px-4 py-3.5 rounded-2xl text-slate-400 hover:bg-slate-800 hover:text-white transition-all font-medium ml-1 {{ request()->routeIs('superadmin.pengajuan.*') ? 'bg-indigo-600 text-white font-bold shadow-md' : '' }}">
            <div class="flex items-center space-x-3">
                <svg class="w-5 h-5 min-w-[20px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span class="hide-text whitespace-nowrap">Izin & Cuti</span>
            </div>
            @if($pendingCount > 0)
                <span class="hide-text bg-red-500 text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full border-2 {{ request()->routeIs('superadmin.pengajuan.*') ? 'border-indigo-600' : 'border-slate-900' }}">
                    {{ $pendingCount }}
                </span>
            @endif
        </a>


        
        <a href="{{ route('superadmin.setting') }}" class="nav-link flex items-center space-x-3 px-4 py-3.5 rounded-2xl text-slate-400 hover:bg-slate-800 hover:text-white transition-all font-medium ml-1 {{ request()->routeIs('superadmin.setting*') ? 'bg-indigo-600 text-white font-bold shadow-md' : '' }}">
            <svg class="w-5 h-5 min-w-[20px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <span class="hide-text whitespace-nowrap">Setting</span>
        </a>
    </nav>

    <!-- Logout / Bottom Section -->
    <div class="px-6 py-8 mt-auto border-t border-slate-800">
        <form action="{{ route('logout') }}" method="POST" class="w-full">
            @csrf
            <button type="submit" class="nav-link flex items-center justify-center space-x-2 w-full py-3 bg-red-500/10 hover:bg-red-500/20 text-red-500 rounded-xl transition-all font-bold">
                <svg class="w-5 h-5 min-w-[20px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                <span class="hide-text whitespace-nowrap">Logout</span>
            </button>
        </form>
    </div>
</aside>
