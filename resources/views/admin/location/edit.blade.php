@extends('layouts.app')


@section('content')
<div class="container">
    <h2 class="page-title">Edit Lokasi Sekolah</h2>


    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">📍 Pilih Lokasi Sekolah pada Peta</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Klik pada peta atau drag marker untuk memilih lokasi sekolah. Marker merah menunjukkan lokasi yang dipilih.</p>


                    <div id="mapContainer" style="position: relative;">
                        <div id="map" style="height: 400px; border-radius: 8px;"></div>
                        <div id="mapLoading" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: rgba(255,255,255,0.9); padding: 20px; border-radius: 8px; display: none;">
                            <div class="text-center">
                                <div class="spinner-border text-primary" role="status"></div>
                                <p class="mt-2 mb-0">Memuat peta...</p>
                            </div>
                        </div>
                        <div id="mapError" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: rgba(255,255,255,0.9); padding: 20px; border-radius: 8px; display: none;">
                            <div class="text-center text-danger">
                                <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                                <p class="mb-2">Gagal memuat peta</p>
                                <button class="btn btn-sm btn-primary" onclick="retryLoadMap()">Coba Lagi</button>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">📍 Latitude Terpilih:</label>
                                <input type="text" id="selectedLat" class="form-control" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">📍 Longitude Terpilih:</label>
                                <input type="text" id="selectedLng" class="form-control" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Form Pengaturan Lokasi -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">⚙️ Pengaturan Lokasi</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.location.update') }}" id="locationForm">
                        @csrf
                        @method('PUT')


                        <input type="hidden" name="latitude" id="latitude" value="{{ $location->latitude }}">
                        <input type="hidden" name="longitude" id="longitude" value="{{ $location->longitude }}">


                        <div class="form-group mb-3">
                            <label class="form-label">🏫 Nama Lokasi</label>
                            <input type="text" name="name" value="{{ $location->name }}" class="form-control" placeholder="Contoh: SMK Negeri 1">
                        </div>


                        <!-- Manual Input Latitude & Longitude -->
                        <div class="form-group mb-3">
                            <label class="form-label">✏️ Isi Latitude Manual</label>
                            <input type="text" id="manualLat" class="form-control" placeholder="-6.9175">
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">✏️ Isi Longitude Manual</label>
                            <input type="text" id="manualLng" class="form-control" placeholder="107.6191">
                        </div>


<div class="form-group mb-3">
    <label class="form-label">📏 Radius Validasi (meter)</label>
    <input type="number" name="radius" value="{{ $location->radius }}" step="1" min="10" max="5000" required class="form-control">
    <small class="form-text text-muted">Masukkan jarak maksimal dalam meter (contoh: 50 = 50 meter, 500 = 500 meter)</small>
</div>


                        <div class="alert alert-info">
                            <small>
                                <strong>💡 Tips:</strong><br>
                                • Klik pada peta atau isi manual untuk memilih lokasi<br>
                                • Gunakan zoom untuk presisi yang lebih baik<br>
                                • Radius menentukan area absensi yang valid
                            </small>
                        </div>


                        <button type="submit" class="btn btn-success w-100" id="saveBtn" disabled>
                            💾 Simpan Lokasi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>


<script>
let map, marker, circle;
let currentLat = {{ $location->latitude ?? -6.9175 }};
let currentLng = {{ $location->longitude ?? 107.6191 }};
let currentRadius = {{ $location->radius ?? 0.5 }};


function updateFormFields(lat, lng) {
    document.getElementById('latitude').value = lat.toFixed(7);
    document.getElementById('longitude').value = lng.toFixed(7);
    document.getElementById('selectedLat').value = lat.toFixed(7);
    document.getElementById('selectedLng').value = lng.toFixed(7);


    document.getElementById('manualLat').value = lat.toFixed(7);
    document.getElementById('manualLng').value = lng.toFixed(7);


    currentLat = lat; currentLng = lng;


    const saveBtn = document.getElementById('saveBtn');
    saveBtn.disabled = false;
}


function initMap() {
    map = L.map('map').setView([currentLat, currentLng], 15);


    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap',
        maxZoom: 19
    }).addTo(map);


    marker = L.marker([currentLat, currentLng], { draggable: true }).addTo(map);
circle = L.circle([currentLat, currentLng], {
    color: 'red', fillColor: '#f03', fillOpacity: 0.2,
    radius: currentRadius // langsung meter, tanpa *1000
}).addTo(map);




    marker.on('dragend', e => {
        let pos = e.target.getLatLng();
        updateFormFields(pos.lat, pos.lng);
        circle.setLatLng(pos);
    });


    map.on('click', e => {
        updateFormFields(e.latlng.lat, e.latlng.lng);
        marker.setLatLng(e.latlng);
        circle.setLatLng(e.latlng);
    });


    updateFormFields(currentLat, currentLng);
}


// Handle manual input
function initManualInputs() {
    document.getElementById('manualLat').addEventListener('input', () => {
        let lat = parseFloat(document.getElementById('manualLat').value);
        let lng = parseFloat(document.getElementById('manualLng').value);
        if (!isNaN(lat) && !isNaN(lng)) {
            updateFormFields(lat, lng);
            marker.setLatLng([lat, lng]);
            circle.setLatLng([lat, lng]);
            map.setView([lat, lng], 15);
        }
    });
    document.getElementById('manualLng').addEventListener('input', () => {
        let lat = parseFloat(document.getElementById('manualLat').value);
        let lng = parseFloat(document.getElementById('manualLng').value);
        if (!isNaN(lat) && !isNaN(lng)) {
            updateFormFields(lat, lng);
            marker.setLatLng([lat, lng]);
            circle.setLatLng([lat, lng]);
            map.setView([lat, lng], 15);
        }
    });
}


document.addEventListener('DOMContentLoaded', () => {
    initMap();
    initManualInputs();
});
</script>
@endpush
