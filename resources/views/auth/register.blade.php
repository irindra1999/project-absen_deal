<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - SMKN 1 Tegalbuleud</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">




</head>
<body class="auth-body register-body">
    <!-- Floating Elements -->
    <div class="floating-elements">
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        <div class="floating-element"></div>
    </div>

    <!-- Back to Home -->
    <div class="back-home">
        <a href="{{ route('home') }}" class="btn-back">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="main-container">
        <div class="auth-card">
            <!-- Logo -->
            <div class="logo-container">
                <img src="{{ asset('images/logo.png') }}" alt="Logo SMKN 1 Tegalbuleud" class="logo">
            </div>

            <!-- Title -->
            <h1 class="auth-title">Daftar</h1>
            <p class="auth-subtitle">Buat akun baru untuk mengakses sistem</p>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <ul class="mb-0" style="list-style: none; padding: 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Register Form -->
            <form action="{{ route('register.post') }}" method="POST">
                @csrf
                
                <!-- NIP/NUPTK -->
                <div class="form-group">
                    <label for="nip_nuptk" class="form-label">
                        <i class="fas fa-id-card me-2"></i>NIP atau NUPTK
                    </label>
                    <input type="text" 
                           id="nip_nuptk" 
                           name="nip_nuptk" 
                           class="form-control" 
                           placeholder="Masukkan NIP atau NUPTK Anda"
                           value="{{ old('nip_nuptk') }}"
                           required>
                    <small class="text-muted">Masukkan NIP atau NUPTK yang telah didaftarkan oleh admin</small>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope me-2"></i>Email
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           class="form-control" 
                           placeholder="Masukkan email Anda"
                           value="{{ old('email') }}"
                           required>
                </div>

                <!-- Password Row -->
                <div class="form-row">
                    <!-- Password -->
                    <div class="form-group">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock me-2"></i>Password
                        </label>
                        <div class="input-group">
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   class="form-control" 
                                   placeholder="Masukkan password"
                                   required
                                   onkeyup="checkPasswordStrength()">
                            <span class="input-group-text" onclick="togglePassword('password', 'toggleIcon1')">
                                <i class="fas fa-eye" id="toggleIcon1"></i>
                            </span>
                        </div>
                        <div class="password-strength" id="passwordStrength">
                            <div class="strength-bar">
                                <div class="strength-fill" id="strengthFill"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">
                            <i class="fas fa-lock me-2"></i>Konfirmasi Password
                        </label>
                        <div class="input-group">
                            <input type="password" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   class="form-control" 
                                   placeholder="Konfirmasi password"
                                   required
                                   onkeyup="checkPasswordMatch()">
                            <span class="input-group-text" onclick="togglePassword('password_confirmation', 'toggleIcon2')">
                                <i class="fas fa-eye" id="toggleIcon2"></i>
                            </span>
                        </div>
                        <small id="passwordMatch" class="text-muted"></small>
                    </div>
                </div>

                <!-- Terms and Conditions -->
                <div class="terms-check">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
                        <label class="form-check-label" for="terms">
                            Saya setuju dengan <a href="#" onclick="showTerms()">Syarat dan Ketentuan</a> 
                            serta <a href="#" onclick="showPrivacy()">Kebijakan Privasi</a>
                        </label>
                    </div>
                </div>

                <!-- Register Button -->
                <button type="submit" class="btn btn-register" id="registerBtn" disabled>
                    <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                </button>
            </form>

            <!-- Divider -->
            <div class="divider">
                <span>atau</span>
            </div>

            <!-- Login Link -->
            <div class="login-link">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk sekarang</a>
            </div>
        </div>
    </div>

    <!-- Terms Modal -->
    <div class="modal fade" id="termsModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content" style="border-radius: 15px; border: none;">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-file-contract me-2 text-primary"></i>Syarat dan Ketentuan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6>1. Penggunaan Sistem</h6>
                    <p>Sistem absensi ini hanya untuk keperluan internal SMKN 1 Tegalbuleud.</p>
                    
                    <h6>2. Akun Pengguna</h6>
                    <p>Setiap pengguna bertanggung jawab atas keamanan akun masing-masing.</p>
                    
                    <h6>3. Data Pribadi</h6>
                    <p>Data yang Anda berikan akan dijaga kerahasiaannya sesuai kebijakan sekolah.</p>
                    
                    <h6>4. Pelanggaran</h6>
                    <p>Penyalahgunaan sistem dapat mengakibatkan pemblokiran akun.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Privacy Modal -->
    <div class="modal fade" id="privacyModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content" style="border-radius: 15px; border: none;">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-shield-alt me-2 text-success"></i>Kebijakan Privasi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6>Pengumpulan Data</h6>
                    <p>Kami mengumpulkan data yang diperlukan untuk sistem absensi sekolah.</p>
                    
                    <h6>Penggunaan Data</h6>
                    <p>Data digunakan untuk keperluan administrasi dan pelaporan kehadiran.</p>
                    
                    <h6>Keamanan Data</h6>
                    <p>Data Anda dilindungi dengan enkripsi dan sistem keamanan yang memadai.</p>
                    
                    <h6>Hak Pengguna</h6>
                    <p>Anda berhak mengakses, mengubah, atau menghapus data pribadi Anda.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password visibility
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const toggleIcon = document.getElementById(iconId);
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Check password strength
        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const strengthBar = document.getElementById('passwordStrength');
            const strengthText = document.getElementById('strengthText');
            
            let strength = 0;
            let text = '';
            
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/)) strength++;
            if (password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;
            
            strengthBar.className = 'password-strength';
            
            if (password.length === 0) {
                text = 'Masukkan password minimal 8 karakter';
            } else if (strength <= 2) {
                strengthBar.classList.add('strength-weak');
                text = 'Password lemah';
            } else if (strength <= 3) {
                strengthBar.classList.add('strength-medium');
                text = 'Password sedang';
            } else {
                strengthBar.classList.add('strength-strong');
                text = 'Password kuat';
            }
            
            strengthText.textContent = text;
            checkFormValidity();
        }

        // Check password match
        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            const matchText = document.getElementById('passwordMatch');
            
            if (confirmPassword.length === 0) {
                matchText.textContent = '';
                matchText.className = 'text-muted';
            } else if (password === confirmPassword) {
                matchText.textContent = 'Password cocok';
                matchText.className = 'text-success';
            } else {
                matchText.textContent = 'Password tidak cocok';
                matchText.className = 'text-danger';
            }
            
            checkFormValidity();
        }

        // Check form validity
        function checkFormValidity() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            const terms = document.getElementById('terms').checked;
            const registerBtn = document.getElementById('registerBtn');
            
            const isValid = password.length >= 8 && 
                           password === confirmPassword && 
                           terms;
            
            registerBtn.disabled = !isValid;
        }

        // Show terms modal
        function showTerms() {
            const modal = new bootstrap.Modal(document.getElementById('termsModal'));
            modal.show();
        }

        // Show privacy modal
        function showPrivacy() {
            const modal = new bootstrap.Modal(document.getElementById('privacyModal'));
            modal.show();
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('terms').addEventListener('change', checkFormValidity);
            
            // Parallax effect for floating elements
            document.addEventListener('mousemove', function(e) {
                const elements = document.querySelectorAll('.floating-element');
                const x = e.clientX / window.innerWidth;
                const y = e.clientY / window.innerHeight;
                
                elements.forEach((element, index) => {
                    const speed = (index + 1) * 0.3;
                    const xPos = (x - 0.5) * speed * 30;
                    const yPos = (y - 0.5) * speed * 30;
                    element.style.transform = `translate(${xPos}px, ${yPos}px)`;
                });
            });
        });
    </script>
</body>
</html>
