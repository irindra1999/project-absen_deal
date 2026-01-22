<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard')</title>
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('images/logo.png') }}" type="image/x-icon">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <!-- Livewire -->
    @livewireStyles

    <!-- Vite - app.js (Vue akan mount ke #app) -->
    @vite(['resources/js/app.js'])
</head>
<body>
    <!-- Vue mount point -->
    <div id="app">
        <!-- Mobile Menu Toggle -->
        <button class="mobile-menu-toggle d-md-none" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>
        
        <!-- Mobile Overlay -->
        <div class="mobile-overlay" onclick="closeSidebar()"></div>
        
        <div class="wrapper">
            <!-- Sidebar -->
            <nav class="sidebar" id="sidebar">
                <div class="sidebar-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="sidebar-logo me-2" style="width: 40px; height: 40px; object-fit: contain;">
                            <h4 class="mb-0">Sistem Absensi</h4>
                        </div>
                        <button class="sidebar-close-btn d-md-none" onclick="closeSidebar()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <ul class="list-unstyled">
                    @if(auth()->user()->role === 'admin')
                        <li><a href="{{ route('admin.dashboard') }}">📊 Dashboard</a></li>
                        <li><a href="{{ route('admin.users.index') }}">👥 Data Guru & Staff</a></li>
                        <li><a href="{{ route('admin.location.index') }}">📍 Lokasi Sekolah</a></li>
                        <li><a href="{{ route('admin.absensi.index') }}">📈 Rekap Absensi</a></li>
                        <li><a href="{{ route('admin.submissions.index') }}">📋 Kelola Pengajuan</a></li>
                        <li><a href="{{ route('admin.reports.attendance') }}">📊 Rekap Absen Bulanan</a></li>
                        <li><a href="{{ route('admin.ip-whitelist.index') }}">🌐 Kelola IP Address</a></li>
                        <li><a href="{{ route('admin.time-management.index') }}">⏰ Kelola Waktu</a></li>

                    @else
                        <li><a href="{{ url('/dashboard') }}">🏠 Dashboard</a></li>
                        <li><a href="{{ route('absensi.index') }}">✅ Form Absensi</a></li>
                        <li><a href="{{ route('absensi.izin') }}">📝 Form Pengajuan</a></li>
                        <li><a href="{{ route('absensi.riwayat') }}">📋 Riwayat Absensi</a></li>
                        <li><a href="{{ route('user.submissions.index') }}">📄 Riwayat Pengajuan</a></li>
                    @endif
                    <li>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                        <a href="#" onclick="event.preventDefault(); confirmLogout();">
                            🚪 Logout
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Main Content -->
            <div class="content">
                <nav class="navbar">
                    <div class="d-flex align-items-center justify-content-between w-100">
                        <span class="navbar-text">👋 Halo, <strong>{{ auth()->user()->name }}</strong>!</span>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-primary me-2">{{ ucfirst(auth()->user()->role) }}</span>
                            <span class="text-muted me-3">{{ date('d M Y') }}</span>
                            
                            <!-- Profile Photo Dropdown -->
                            <div class="dropdown">
                                <a href="#" class="profile-photo-link" data-bs-toggle="dropdown" aria-expanded="false">
                                    @if(auth()->user()->foto)
                                        <img src="{{ asset('storage/' . auth()->user()->foto) }}" alt="Foto Profil" class="navbar-profile-photo">
                                    @else
                                        <div class="navbar-profile-placeholder">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    @endif
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="fas fa-user me-2"></i>Lihat Profil</a></li>
                                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-edit me-2"></i>Edit Profil</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item" href="#" onclick="event.preventDefault(); confirmLogout();">
                                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>

                <div class="container">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.14.0/Sortable.min.js"></script>

    <!-- Mobile Menu Script -->
    <script>
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.querySelector('.mobile-overlay');
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
            
            // Prevent body scroll when sidebar is open
            if (sidebar.classList.contains('active')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        }
        
        function closeSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.querySelector('.mobile-overlay');
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        }
        
        // Close sidebar when clicking outside or pressing escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeSidebar();
            }
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.querySelector('.sidebar');
            const toggle = document.querySelector('.mobile-menu-toggle');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(event.target) && 
                !toggle.contains(event.target) && 
                sidebar.classList.contains('active')) {
                closeSidebar();
            }
        });
        
        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        });

        // Logout confirmation function
        function confirmLogout() {
            if (confirm('Apakah Anda yakin ingin logout dari sistem?')) {
                document.getElementById('logout-form').submit();
            }
        }

        // Delete confirmation function (global)
        function confirmDelete(message = 'Apakah Anda yakin ingin menghapus data ini?') {
            return confirm(message);
        }
    </script>

    <!-- Livewire (gunakan hanya yang ini!) -->
    @livewireScripts

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    @yield('scripts')
    @stack('scripts')
</body>
</html>
