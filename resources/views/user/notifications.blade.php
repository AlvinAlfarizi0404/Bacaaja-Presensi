<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - AbsenKu</title>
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
                    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Notifikasi</h1>
                </div>
            </div>
            
            <div class="flex items-center space-x-6">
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

        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h2 class="text-lg font-extrabold text-slate-800">Semua Notifikasi</h2>
                @if($unreadNotifications > 0)
                <form action="{{ route('notifications.read-all') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-sm text-indigo-600 font-bold hover:text-indigo-800 bg-indigo-50 px-4 py-2 rounded-xl transition shadow-sm border border-indigo-100">
                        Tandai Semua Dibaca
                    </button>
                </form>
                @endif
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($notifications as $notif)
                    <div class="p-6 hover:bg-slate-50 transition flex items-start space-x-4 {{ !$notif->is_read ? 'bg-indigo-50/30' : '' }}">
                        <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center shadow-sm {{ !$notif->is_read ? 'bg-indigo-100 text-indigo-600 border border-indigo-200' : 'bg-slate-100 text-slate-500' }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between items-start">
                                <h3 class="font-bold text-slate-800 {{ !$notif->is_read ? 'text-indigo-900' : '' }}">{{ $notif->title }}</h3>
                                <span class="text-xs font-medium text-slate-400 whitespace-nowrap ml-4">{{ \Carbon\Carbon::parse($notif->created_at)->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-slate-600 mt-1 leading-relaxed">{{ $notif->message }}</p>
                            
                            @if(!$notif->is_read)
                                <form action="{{ route('notifications.read', $notif->id) }}" method="POST" class="mt-3">
                                    @csrf
                                    <button type="submit" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 flex items-center space-x-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        <span>Tandai dibaca</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center">
                        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100">
                            <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-700 mb-1">Belum ada notifikasi</h3>
                        <p class="text-sm text-slate-500">Anda belum menerima notifikasi apapun saat ini.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </main>
</body>
</html>
