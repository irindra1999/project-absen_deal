@extends('layouts.app')

@section('content')
<div class="container">
    <div class="page-title text-center mb-5">
        ✅ Form Absensi
    </div>

    @if(session('success')) 
        <div class="alert alert-success">
            <strong>✅ Berhasil!</strong> {{ session('success') }}
        </div> 
    @endif
    @if(session('error')) 
        <div class="alert alert-error">
            <strong>❌ Error!</strong> {{ session('error') }}
        </div> 
    @endif
    @if(session('info')) 
        <div class="alert alert-info">
            <strong>ℹ️ Info!</strong> {{ session('info') }}
        </div> 
    @endif
{{-- Jam Absensi dari Admin --}}
@if($timeSetting)
    <div class="card mb-4 shadow-sm">
        <div class="card-body text-center">
            <h5 class="mb-3">⏰ Jam Absensi</h5>
            <div class="row">
                <div class="col-md-6 mb-2 mb-md-0">
                    <div class="p-2 border rounded bg-light">
                        <strong>Mulai</strong><br>
                        <span class="fs-5 text-success">
                            {{ \Carbon\Carbon::parse($timeSetting->waktu_mulai)->format('H:i:s') }}
                        </span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-2 border rounded bg-light">
                        <strong>Selesai</strong><br>
                        <span class="fs-5 text-danger">
                            {{ \Carbon\Carbon::parse($timeSetting->waktu_selesai)->format('H:i:s') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Status Card -->
            <div class="card mb-4">
                <div class="card-body text-center">
                    <h5 class="text-gradient mb-3">📅 Status Absensi Hari Ini</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card-stat">
                                <div class="label">Tanggal</div>
                                <div class="value">{{ date('d M Y') }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card-stat">
                                <div class="label">Waktu Sekarang</div>
                                <div class="value" id="currentTime">{{ date('H:i:s') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attendance Actions -->
            <div class="card">
                <div class="card-body">
                    <h5 class="text-gradient text-center mb-4">🕐 Pilih Aksi Absensi</h5>
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="attendance-card check-in">
                                <div class="attendance-icon">🟢</div>
                                <h6>Check-In</h6>
                                <p class="text-muted">Catat waktu kedatangan Anda</p>
                                <form id="absensiForm" method="POST" action="{{ route('attendance.checkin') }}">
                                    @csrf
                                    <input type="hidden" name="latitude" id="latitude">
                                    <input type="hidden" name="longitude" id="longitude">
                                    <button type="submit" id="checkinBtn" class="btn btn-success w-100" disabled>
                                        <span class="btn-text">Check-In Sekarang</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="attendance-card check-out">
                                <div class="attendance-icon">🔴</div>
                                <h6>Check-Out</h6>
                                <p class="text-muted">Catat waktu pulang Anda</p>
                                <form method="POST" action="{{ route('attendance.checkout') }}">
                                    @csrf
                                    <button type="submit" id="checkoutBtn" class="btn btn-danger w-100" disabled>
                                        <span class="btn-text">Check-Out Sekarang</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center mt-4">
                        <div class="location-status" id="locationStatus">
                            <span class="badge bg-warning">📍 Mendeteksi lokasi...</span>
                        </div>
                        
                        <!-- Informasi Koordinat -->
                        <div class="mt-3 mb-3">
                            <div class="row justify-content-center">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0">📌 Koordinat Lokasi Anda</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="mb-2">
                                                        <strong>Latitude:</strong>
                                                        <div id="userLatitude" class="text-primary">-</div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="mb-2">
                                                        <strong>Longitude:</strong>
                                                        <div id="userLongitude" class="text-primary">-</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Peta Lokasi -->
                        <div class="mt-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">🗺️ Peta Lokasi Absensi</h6>
                                    <small class="text-muted">Titik merah: Lokasi Anda | Titik biru: Titik Absensi | Lingkaran: Area Valid</small>
                                </div>
                                <div class="card-body p-0">
                                    <div id="map" style="height: 400px; width: 100%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Koordinat sekolah dari database
const schoolLat = {{ $location->latitude ?? -6.9252979 }};
const schoolLng = {{ $location->longitude ?? 106.9426191 }};
const schoolRadius = {{ $location->radius ?? 50 }}; // dalam meter

// Fungsi haversine hitung jarak (hasil = km)
function getDistanceFromLatLon(lat1, lon1, lat2, lon2) {
    const R = 6371; // radius bumi (km)
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLon = (lon2 - lon1) * Math.PI / 180;
    const a =
        Math.sin(dLat/2) * Math.sin(dLat/2) +
        Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
        Math.sin(dLon/2) * Math.sin(dLon/2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    return R * c; // jarak dalam km
}

function validateDistance(lat, lng) {
    const distanceKm = getDistanceFromLatLon(lat, lng, schoolLat, schoolLng);
    const distanceM = distanceKm * 1000; // konversi ke meter
    const locationStatus = document.getElementById('locationStatus');
    const checkinBtn = document.getElementById('checkinBtn');
    const checkoutBtn = document.getElementById('checkoutBtn');

    if (distanceM <= schoolRadius) {
        locationStatus.innerHTML = '<span class="badge bg-success">✅ Lokasi sesuai ('+distanceM.toFixed(0)+' m)</span>';
        checkinBtn.disabled = false;
        checkoutBtn.disabled = false;
    } else {
        locationStatus.innerHTML = '<span class="badge bg-danger">❌ Terlalu jauh dari lokasi sekolah! ('+distanceM.toFixed(0)+' m, maksimal: '+schoolRadius+' m)</span>';
        checkinBtn.disabled = true;
        checkoutBtn.disabled = true;
    }
}

// Variabel global untuk peta dan marker
let map;
let userMarker;
let schoolMarker;
let radiusCircle;

// Inisialisasi peta
function initMap() {
    // Buat peta dengan center di lokasi sekolah
    map = L.map('map').setView([schoolLat, schoolLng], 18);

    // Tambahkan tile layer (OpenStreetMap)
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Marker untuk lokasi sekolah (biru)
    schoolMarker = L.marker([schoolLat, schoolLng], {
        icon: L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-blue.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        })
    }).addTo(map);
    schoolMarker.bindPopup('📍 Titik Absensi Sekolah').openPopup();

    // Lingkaran radius absensi (pakai meter)
    radiusCircle = L.circle([schoolLat, schoolLng], {
        color: 'blue',
        fillColor: '#3388ff',
        fillOpacity: 0.2,
        radius: schoolRadius // meter langsung
    }).addTo(map);
    radiusCircle.bindPopup(`Area Valid Absensi (${schoolRadius} m)`);
}

// Update posisi user di peta
function updateUserLocation(lat, lng) {
    if (userMarker) {
        map.removeLayer(userMarker);
    }

    // Marker user (merah)
    userMarker = L.marker([lat, lng], {
        icon: L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        })
    }).addTo(map);

    // Marker untuk lokasi sekolah (biru)
    schoolMarker = L.marker([schoolLat, schoolLng], {
        icon: L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-blue.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        })
    }).addTo(map);
    schoolMarker.bindPopup('📍 Titik Absensi Sekolah').openPopup();
    
    // Lingkaran radius absensi
    radiusCircle = L.circle([schoolLat, schoolLng], {
        color: 'blue',
        fillColor: '#3388ff',
        fillOpacity: 0.2,
        radius: schoolRadius * 1000 // konversi km ke meter
    }).addTo(map);
    radiusCircle.bindPopup(`Area Valid Absensi (${schoolRadius} km)`);
}

// Update posisi user di peta
function updateUserLocation(lat, lng) {
    userLat = lat;
    userLng = lng;
    
    // Hapus marker user lama jika ada
    if (userMarker) {
        map.removeLayer(userMarker);
    }
    
    // Tambah marker user baru (merah)
    userMarker = L.marker([lat, lng], {
        icon: L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        })
    }).addTo(map);
    userMarker.bindPopup('📍 Lokasi Anda Saat Ini');
    
    // Set view ke lokasi user
    map.setView([lat, lng], 16);
    
    // Update form input
    document.getElementById("latitude").value = lat;
    document.getElementById("longitude").value = lng;
    
    // Update tampilan koordinat
    document.getElementById("userLatitude").textContent = lat.toFixed(6);
    document.getElementById("userLongitude").textContent = lng.toFixed(6);
    
    // Validasi jarak
    validateDistance(lat, lng);
}

document.addEventListener("DOMContentLoaded", function() {
    // Inisialisasi peta terlebih dahulu
    initMap();
    
    // Kemudian coba dapatkan lokasi user
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            updateUserLocation(lat, lng);
        }, function(error) {
            document.getElementById('locationStatus').innerHTML = '<span class="badge bg-danger">❌ GPS tidak dapat diakses. Peta menampilkan lokasi sekolah.</span>';
            console.error('Geolocation error:', error);
        }, {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 300000
        });
        
        // Watch position untuk update real-time
        navigator.geolocation.watchPosition(function(position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            updateUserLocation(lat, lng);
        }, function(error) {
            console.error('Watch position error:', error);
        }, {
            enableHighAccuracy: true,
            timeout: 5000,
            maximumAge: 60000
        });
    } else {
        document.getElementById('locationStatus').innerHTML = '<span class="badge bg-danger">❌ Geolocation tidak didukung browser</span>';
    }
});
</script>
@endpush
