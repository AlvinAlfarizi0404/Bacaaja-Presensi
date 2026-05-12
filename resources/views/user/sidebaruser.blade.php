<aside class="w-[280px] min-w-[280px] bg-indigo-600 flex flex-col rounded-[2rem] overflow-hidden shadow-xl shadow-indigo-600/10 z-50">
    <!-- Logo -->
    <div class="logo-container px-8 py-8 flex items-center space-x-3 mb-2 transition-all">
        <div class="w-10 h-10 min-w-[40px] bg-white rounded-xl flex items-center justify-center font-bold text-indigo-600 text-xl shadow-sm">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <span class="hide-text text-2xl font-bold tracking-wide text-white whitespace-nowrap">Absen<span class="text-yellow-400">Hub</span></span>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-4 space-y-2 mt-4">
        <!-- Active Nav -->
        <a href="{{ route('dashboard') }}" class="nav-link flex items-center space-x-3 px-4 py-3.5 rounded-2xl bg-white text-indigo-600 font-bold shadow-md transition-all relative">
            <div class="hide-text absolute left-0 top-1/2 transform -translate-y-1/2 w-1.5 h-8 bg-yellow-400 rounded-r-full"></div>
            <svg class="w-5 h-5 ml-1 min-w-[20px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            <span class="hide-text whitespace-nowrap">Dashboard</span>
        </a>

        <!-- Inactive Nav -->
        <a href="{{ route('profile.edit') }}" class="nav-link flex items-center space-x-3 px-4 py-3.5 rounded-2xl text-indigo-100 hover:bg-indigo-500/50 hover:text-white transition-all font-medium ml-1 {{ request()->routeIs('profile.edit') ? 'bg-indigo-500/50 text-white' : '' }}">
            <svg class="w-5 h-5 min-w-[20px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            <span class="hide-text whitespace-nowrap">Profil</span>
        </a>

        <a href="{{ route('pengajuan.index') }}" class="nav-link flex items-center space-x-3 px-4 py-3.5 rounded-2xl text-indigo-100 hover:bg-indigo-500/50 hover:text-white transition-all font-medium ml-1 {{ request()->routeIs('pengajuan.*') ? 'bg-indigo-500/50 text-white' : '' }}">
            <svg class="w-5 h-5 min-w-[20px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            <span class="hide-text whitespace-nowrap">Pengajuan</span>
        </a>

        @php
            $unreadNotifications = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count();
        @endphp
        <a href="{{ route('notifications.index') }}" class="nav-link flex items-center space-x-3 px-4 py-3.5 rounded-2xl text-indigo-100 hover:bg-indigo-500/50 hover:text-white transition-all font-medium ml-1 relative {{ request()->routeIs('notifications.*') ? 'bg-indigo-500/50 text-white' : '' }}">
            <svg class="w-5 h-5 min-w-[20px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
            <span class="hide-text whitespace-nowrap">Notifikasi</span>
            @if($unreadNotifications > 0)
                <span class="bg-red-500 text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full absolute right-4 border-2 border-indigo-600">
                    {{ $unreadNotifications }}
                </span>
            @endif
        </a>
    </nav>

    <!-- Logout / Bottom Section -->
    <div class="px-6 py-8 mt-auto">
        <!-- Promo Box similar to image -->
        <div class="promo-box bg-indigo-700/50 rounded-2xl p-4 text-center border border-indigo-500/30 transition-all">
            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center mx-auto mb-3 text-indigo-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h4 class="text-white font-bold text-sm mb-1">Gunakan Fitur Pengajuan!</h4>
            <p class="text-indigo-200 text-xs mb-4">Ajukan cuti dan izin melalui menu pengajuan.</p>
        </div>
        
        <form action="{{ route('logout') }}" method="POST" class="w-full mt-4">
            @csrf
            <button type="submit" class="nav-link flex items-center justify-center space-x-2 w-full py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl transition-all font-bold backdrop-blur-sm">
                <svg class="w-5 h-5 min-w-[20px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                <span class="hide-text whitespace-nowrap">Logout</span>
            </button>
        </form>
    </div>
</aside>
