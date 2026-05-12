<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setting Lokasi Absen - AdminHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        body { font-family: 'Inter', sans-serif; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        aside { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .sidebar-closed aside { width: 100px !important; min-width: 100px !important; }
        .sidebar-closed .hide-text { display: none !important; }
        .sidebar-closed .nav-link { padding-left: 0; padding-right: 0; justify-content: center; margin-left: 0.5rem; margin-right: 0.5rem; }
        .sidebar-closed .logo-container { padding-left: 0; padding-right: 0; justify-content: center; }
        #map {
            height: 420px;
            border-radius: 1.25rem;
            z-index: 0;
        }
        .leaflet-container {
            font-family: 'Inter', sans-serif;
        }
        .pulse-ring {
            animation: pulse-ring 1.5s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
        }
        @keyframes pulse-ring {
            0% { transform: scale(0.8); opacity: 0.8; }
            80%, 100% { transform: scale(1.6); opacity: 0; }
        }
    </style>
</head>
<body class="bg-[#f0f4f8] text-slate-800 antialiased overflow-hidden flex h-screen p-4 space-x-6">

    @include('superadmin.sidebaradmin')

    <main class="flex-1 h-full overflow-y-auto pr-2 pb-4">

        <!-- Header -->
        <header class="flex justify-between items-center mb-8 pr-4 pt-2">
            <div class="flex items-center space-x-4">
                <button onclick="document.body.classList.toggle('sidebar-closed')" class="p-2 bg-white rounded-xl shadow-sm border border-slate-100 text-slate-500 hover:text-indigo-600 transition hover:shadow">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                </button>
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Setting Lokasi Absen</h1>
                    <p class="text-slate-500 text-sm mt-0.5">Atur titik pusat dan radius area absensi karyawan</p>
                </div>
            </div>
        </header>

        <!-- Alert -->
        @if(session('success'))
            <div id="alert-success" class="mb-6 bg-emerald-50 text-emerald-700 p-4 rounded-2xl flex items-center shadow-sm border border-emerald-100">
                <svg class="w-6 h-6 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-semibold text-sm">{{ session('success') }}</span>
            </div>
        @endif
        @if($errors->any())
            <div class="mb-6 bg-rose-50 text-rose-700 p-4 rounded-2xl shadow-sm border border-rose-100">
                <div class="flex items-center mb-2">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="font-bold text-sm">Terjadi kesalahan:</span>
                </div>
                <ul class="list-disc pl-8 text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 xl:grid-cols-5 gap-6">

            <!-- Map Panel (wider) -->
            <div class="xl:col-span-3 space-y-4">
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-lg font-extrabold text-slate-800">Peta Lokasi</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Klik pada peta untuk menentukan titik lokasi absen</p>
                        </div>
                        <button id="btn-my-location" type="button"
                            class="flex items-center space-x-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-md shadow-indigo-600/20">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Lokasi Saya</span>
                        </button>
                    </div>
                    <div id="map"></div>
                    <div class="mt-3 flex items-center space-x-4 text-xs text-slate-500">
                        <div class="flex items-center space-x-1.5">
                            <div class="w-3 h-3 rounded-full bg-indigo-600 border-2 border-white shadow"></div>
                            <span>Titik pusat absensi</span>
                        </div>
                        <div class="flex items-center space-x-1.5">
                            <div class="w-3 h-3 rounded-full bg-indigo-200 border border-indigo-400"></div>
                            <span>Area radius absensi</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Panel -->
            <div class="xl:col-span-2 space-y-4">
                <form action="{{ route('superadmin.setting.lokasi.store') }}" method="POST" id="location-form">
                    @csrf
                    <input type="hidden" name="setting_id" value="{{ $setting->id ?? '' }}">

                    <!-- Current Status Card -->
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                        <h2 class="text-lg font-extrabold text-slate-800 mb-4">Status Lokasi Aktif</h2>
                        @if($setting->id ?? false)
                            <div class="flex items-start space-x-3 p-3 bg-emerald-50 border border-emerald-100 rounded-2xl mb-4">
                                <div class="w-8 h-8 bg-emerald-500 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800 text-sm">{{ $setting->nama_lokasi }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        {{ number_format($setting->latitude, 6) }}, {{ number_format($setting->longitude, 6) }}
                                    </p>
                                    <span class="inline-block mt-1 bg-emerald-100 text-emerald-700 text-[10px] font-bold px-2 py-0.5 rounded-full">
                                        Radius: {{ number_format($setting->radius_meter, 0, ',', '.') }} meter
                                    </span>
                                </div>
                            </div>
                        @else
                            <div class="flex items-center space-x-3 p-3 bg-amber-50 border border-amber-100 rounded-2xl mb-4">
                                <div class="w-8 h-8 bg-amber-400 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <p class="font-semibold text-amber-700 text-sm">Belum ada lokasi yang dikonfigurasi.</p>
                            </div>
                        @endif
                    </div>

                    <!-- Form Fields -->
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 space-y-4">
                        <h2 class="text-lg font-extrabold text-slate-800">Konfigurasi Lokasi</h2>

                        <!-- Nama Lokasi -->
                        <div>
                            <label for="nama_lokasi" class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Nama Lokasi</label>
                            <input type="text" id="nama_lokasi" name="nama_lokasi"
                                value="{{ old('nama_lokasi', $setting->nama_lokasi ?? 'Kantor Pusat') }}"
                                placeholder="Contoh: Kantor Pusat Jakarta"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                        </div>

                        <!-- Latitude -->
                        <div>
                            <label for="latitude" class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Latitude</label>
                            <input type="number" id="latitude" name="latitude" step="any"
                                value="{{ old('latitude', $setting->latitude ?? -6.200000) }}"
                                placeholder="-6.200000"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition font-mono">
                            <p class="text-[11px] text-slate-400 mt-1">Klik peta untuk mengisi otomatis</p>
                        </div>

                        <!-- Longitude -->
                        <div>
                            <label for="longitude" class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Longitude</label>
                            <input type="number" id="longitude" name="longitude" step="any"
                                value="{{ old('longitude', $setting->longitude ?? 106.816666) }}"
                                placeholder="106.816666"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition font-mono">
                        </div>

                        <!-- Radius -->
                        <div>
                            <label for="radius_meter" class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">
                                Radius Area Absen
                                <span id="radius-display" class="ml-2 bg-indigo-100 text-indigo-700 font-bold px-2 py-0.5 rounded-full text-[10px]">
                                    {{ $setting->radius_meter ?? 100 }} meter
                                </span>
                            </label>
                            <input type="range" id="radius_slider" name="radius_meter"
                                min="10" max="2000" step="10"
                                value="{{ old('radius_meter', $setting->radius_meter ?? 100) }}"
                                class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-indigo-600">
                            <div class="flex justify-between text-[10px] text-slate-400 mt-1">
                                <span>10 m</span>
                                <span>1 km</span>
                                <span>2 km</span>
                            </div>
                            <!-- Hidden input for actual value  -->
                            <input type="hidden" id="radius_meter" name="radius_meter" value="{{ old('radius_meter', $setting->radius_meter ?? 100) }}">
                        </div>

                        <button type="submit"
                            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-2xl transition shadow-lg shadow-indigo-600/20 flex items-center justify-center space-x-2 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>Simpan Setting Lokasi</span>
                        </button>
                    </div>
                </form>

                <!-- Info Cara Penggunaan -->
                <div class="bg-indigo-50 border border-indigo-100 rounded-3xl p-5">
                    <h3 class="text-sm font-bold text-indigo-800 mb-2 flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Cara Penggunaan</span>
                    </h3>
                    <ul class="text-xs text-indigo-700 space-y-1.5 list-disc pl-4">
                        <li>Klik pada peta untuk memilih titik lokasi absensi</li>
                        <li>Atau klik tombol <strong>"Lokasi Saya"</strong> untuk menggunakan lokasi saat ini</li>
                        <li>Geser slider untuk mengatur radius area absen</li>
                        <li>Karyawan hanya bisa absen jika berada dalam lingkaran yang ditampilkan</li>
                    </ul>
                </div>
            </div>
        </div>
    </main>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Initialize map
        const initLat  = parseFloat(document.getElementById('latitude').value)  || -6.200000;
        const initLng  = parseFloat(document.getElementById('longitude').value) || 106.816666;
        const initRadius = parseInt(document.getElementById('radius_meter').value) || 100;

        const map = L.map('map').setView([initLat, initLng], 16);

        // Tile layer (OpenStreetMap - free, no API key needed)
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
            maxZoom: 19,
        }).addTo(map);

        // Custom marker icon
        const markerIcon = L.divIcon({
            className: '',
            html: `<div style="
                width:20px; height:20px;
                background:#4f46e5;
                border:3px solid white;
                border-radius:50%;
                box-shadow:0 2px 8px rgba(79,70,229,0.5);
                position:relative;
            ">
                <div style="
                    position:absolute; top:-6px; left:-6px;
                    width:32px; height:32px;
                    background:rgba(79,70,229,0.2);
                    border-radius:50%;
                    animation: pulse-ring 1.5s ease-out infinite;
                "></div>
            </div>`,
            iconSize: [20, 20],
            iconAnchor: [10, 10],
        });

        // Marker dan Circle
        let marker = L.marker([initLat, initLng], { icon: markerIcon, draggable: true }).addTo(map);
        let circle = L.circle([initLat, initLng], {
            radius: initRadius,
            color: '#4f46e5',
            fillColor: '#a5b4fc',
            fillOpacity: 0.2,
            weight: 2,
        }).addTo(map);

        function updateMarkerAndCircle(lat, lng, radius) {
            marker.setLatLng([lat, lng]);
            circle.setLatLng([lat, lng]);
            circle.setRadius(radius);
            document.getElementById('latitude').value  = lat.toFixed(8);
            document.getElementById('longitude').value = lng.toFixed(8);
        }

        // Click on map
        map.on('click', function(e) {
            const { lat, lng } = e.latlng;
            const radius = parseInt(document.getElementById('radius_meter').value);
            updateMarkerAndCircle(lat, lng, radius);
            map.setView([lat, lng]);
        });

        // Drag marker
        marker.on('dragend', function(e) {
            const pos = e.target.getLatLng();
            const radius = parseInt(document.getElementById('radius_meter').value);
            updateMarkerAndCircle(pos.lat, pos.lng, radius);
        });

        // Radius slider
        const slider         = document.getElementById('radius_slider');
        const radiusDisplay  = document.getElementById('radius-display');
        const radiusHidden   = document.getElementById('radius_meter');

        slider.addEventListener('input', function() {
            const val = parseInt(this.value);
            radiusDisplay.textContent = val >= 1000
                ? (val / 1000).toFixed(1) + ' km'
                : val + ' meter';
            radiusHidden.value = val;
            circle.setRadius(val);
        });

        // Lat/Lng input manual
        document.getElementById('latitude').addEventListener('change', function() {
            const lat    = parseFloat(this.value);
            const lng    = parseFloat(document.getElementById('longitude').value);
            const radius = parseInt(document.getElementById('radius_meter').value);
            if (!isNaN(lat) && !isNaN(lng)) {
                updateMarkerAndCircle(lat, lng, radius);
                map.setView([lat, lng], 16);
            }
        });
        document.getElementById('longitude').addEventListener('change', function() {
            const lat    = parseFloat(document.getElementById('latitude').value);
            const lng    = parseFloat(this.value);
            const radius = parseInt(document.getElementById('radius_meter').value);
            if (!isNaN(lat) && !isNaN(lng)) {
                updateMarkerAndCircle(lat, lng, radius);
                map.setView([lat, lng], 16);
            }
        });

        // "Lokasi Saya" button
        document.getElementById('btn-my-location').addEventListener('click', function() {
            const btn = this;
            btn.disabled = true;
            btn.innerHTML = `<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg><span class="ml-2">Mendapatkan lokasi...</span>`;

            if (!navigator.geolocation) {
                alert('Browser Anda tidak mendukung Geolocation.');
                btn.disabled = false;
                return;
            }

            navigator.geolocation.getCurrentPosition(
                function(pos) {
                    const lat    = pos.coords.latitude;
                    const lng    = pos.coords.longitude;
                    const radius = parseInt(document.getElementById('radius_meter').value);
                    updateMarkerAndCircle(lat, lng, radius);
                    map.setView([lat, lng], 17);
                    btn.disabled = false;
                    btn.innerHTML = `<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg><span class="ml-2">Lokasi Saya</span>`;
                },
                function(err) {
                    alert('Gagal mendapatkan lokasi: ' + err.message);
                    btn.disabled = false;
                    btn.innerHTML = `<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg><span class="ml-2">Lokasi Saya</span>`;
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        });

        // Form submit: fix range input issue (remove duplicate name)
        document.getElementById('location-form').addEventListener('submit', function() {
            slider.removeAttribute('name');
        });

        // Auto-hide success alert
        const alertEl = document.getElementById('alert-success');
        if (alertEl) setTimeout(() => alertEl.style.display = 'none', 4000);
    </script>
</body>
</html>
