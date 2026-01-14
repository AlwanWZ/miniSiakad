<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Setup Profil - Mini Siakad</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .setup-container {
            width: 100%;
            max-width: 420px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: white;
            text-decoration: none;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .back-link:hover {
            gap: 10px;
        }

        .setup-card {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .setup-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 24px;
            margin: 0 auto 15px;
        }

        .setup-header h1 {
            font-size: 24px;
            color: #1e293b;
            margin-bottom: 5px;
            font-weight: 700;
        }

        .setup-header p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
        }

        .setup-content {
            width: 100%;
        }

        .form-section {
            margin-bottom: 20px;
        }

        .form-section:last-child {
            margin-bottom: 0;
        }

        .form-section-title {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-section-title i {
            font-size: 16px;
            color: #3b82f6;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #334155;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .password-section {
            background: #f8fafc;
            padding: 16px;
            border-radius: 8px;
            border: 2px solid #e2e8f0;
            margin-bottom: 16px;
        }

        .password-requirement {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: #64748b;
            margin-bottom: 10px;
        }

        .password-requirement:last-child {
            margin-bottom: 0;
        }

        .password-requirement i {
            font-size: 12px;
            width: 16px;
            height: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #cbd5e1;
        }

        .password-requirement.met {
            color: #22c55e;
        }

        .password-requirement.met i {
            color: #22c55e;
        }

        .info-box {
            background: #f0f9ff;
            border: 2px solid #bfdbfe;
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 13px;
            color: #1e40af;
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }

        .info-box i {
            flex-shrink: 0;
            margin-top: 2px;
        }

        .alert-warning {
            background: #fef3c7;
            border: 2px solid #fde68a;
            color: #92400e;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }

        .alert-warning i {
            color: #d97706;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .error-message {
            color: #ef4444;
            font-size: 12px;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .error-message i {
            font-size: 11px;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        button {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-primary:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #334155;
            border: 2px solid #e2e8f0;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
        }

        .loading {
            display: none;
            text-align: center;
            padding: 20px;
        }

        .spinner {
            border: 3px solid #f1f5f9;
            border-top: 3px solid #3b82f6;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 10px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .footer-text {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #94a3b8;
        }

        .footer-text a {
            color: #3b82f6;
            text-decoration: none;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .setup-card {
                border-radius: 0;
                padding: 30px 20px;
            }

            .setup-header h1 {
                font-size: 22px;
            }

            .actions {
                flex-direction: column;
            }

            button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <a href="{{ route('login') }}" class="back-link">
        <i class="fas fa-arrow-left"></i>
        Kembali ke Login
    </a>

    <div class="setup-container">
        <div class="setup-card">
            <!-- Header -->
            <div class="setup-header">
                <div class="logo">
                    <i class="fas fa-lock"></i>
                </div>
                <h1>Ubah Kata Sandi</h1>
                <p>Selesaikan setup keamanan akun Anda</p>
            </div>

            <!-- Content -->
            <div class="setup-content">
                @if (session('warning'))
                    <div class="alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>{{ session('warning') }}</span>
                    </div>
                @endif

                <form id="setupForm" method="POST" action="{{ route('profile.change-password') }}">
                    @csrf

                    <!-- Info Box -->
                    <div class="info-box">
                        <i class="fas fa-info-circle"></i>
                        <span>Kata sandi default Anda saat ini adalah NIM. Silakan ubah dengan kata sandi yang aman.</span>
                    </div>

                    <!-- Section: Change Password -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-lock"></i>
                            Kata Sandi Baru
                        </div>

                        <div class="form-group">
                            <label for="current_password">Kata Sandi Saat Ini (NIM Anda)</label>
                            <input 
                                type="password" 
                                id="current_password" 
                                name="current_password" 
                                placeholder="Masukkan NIM Anda"
                                required
                            >
                            <div class="error-message" style="display: none;" id="current_password_error"></div>
                        </div>

                        <div class="form-group">
                            <label for="new_password">Kata Sandi Baru</label>
                            <input 
                                type="password" 
                                id="new_password" 
                                name="new_password" 
                                placeholder="Minimal 8 karakter"
                                required
                            >
                            <div class="error-message" style="display: none;" id="new_password_error"></div>
                        </div>

                        <!-- Password Requirements -->
                        <div class="password-section">
                            <div class="password-requirement" id="req-length">
                                <i class="fas fa-circle"></i>
                                <span>Minimal 8 karakter</span>
                            </div>
                            <div class="password-requirement" id="req-uppercase">
                                <i class="fas fa-circle"></i>
                                <span>Minimal 1 huruf besar (A-Z)</span>
                            </div>
                            <div class="password-requirement" id="req-lowercase">
                                <i class="fas fa-circle"></i>
                                <span>Minimal 1 huruf kecil (a-z)</span>
                            </div>
                            <div class="password-requirement" id="req-number">
                                <i class="fas fa-circle"></i>
                                <span>Minimal 1 angka (0-9)</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="new_password_confirmation">Konfirmasi Kata Sandi Baru</label>
                            <input 
                                type="password" 
                                id="new_password_confirmation" 
                                name="new_password_confirmation" 
                                placeholder="Ulangi kata sandi baru"
                                required
                            >
                            <div class="error-message" style="display: none;" id="confirm_password_error"></div>
                        </div>
                    </div>

                    <!-- Loading State -->
                    <div class="loading" id="loadingState">
                        <div class="spinner"></div>
                        <p>Menyimpan perubahan...</p>
                    </div>

                    <!-- Actions -->
                    <div class="actions">
                        <button type="button" class="btn-secondary" id="skipBtn">Lewati</button>
                        <button type="submit" class="btn-primary" id="submitBtn">
                            <i class="fas fa-check"></i> Simpan Password
                        </button>
                    </div>

                    <!-- Footer -->
                    <div class="footer-text">
                        <p>Anda dapat mengubah profil lebih lanjut setelah login ke dashboard</p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const form = document.getElementById('setupForm');
        const newPasswordInput = document.getElementById('new_password');
        const confirmPasswordInput = document.getElementById('new_password_confirmation');
        const submitBtn = document.getElementById('submitBtn');
        const skipBtn = document.getElementById('skipBtn');
        const loadingState = document.getElementById('loadingState');
        const formSection = form.querySelector('.form-section');

        const requirements = {
            'req-length': (pwd) => pwd.length >= 8,
            'req-uppercase': (pwd) => /[A-Z]/.test(pwd),
            'req-lowercase': (pwd) => /[a-z]/.test(pwd),
            'req-number': (pwd) => /[0-9]/.test(pwd)
        };

        // Validate password requirements
        newPasswordInput.addEventListener('input', function() {
            const password = this.value;
            let allMet = true;

            Object.entries(requirements).forEach(([id, check]) => {
                const element = document.getElementById(id);
                const isMet = check(password);
                
                if (isMet) {
                    element.classList.add('met');
                } else {
                    element.classList.remove('met');
                    allMet = false;
                }
            });

            // Update button state
            submitBtn.disabled = !allMet;
            submitBtn.style.opacity = allMet ? '1' : '0.5';
        });

        // Validate password confirmation
        confirmPasswordInput.addEventListener('input', function() {
            if (newPasswordInput.value && this.value !== newPasswordInput.value) {
                document.getElementById('confirm_password_error').textContent = 'Konfirmasi kata sandi tidak cocok';
                document.getElementById('confirm_password_error').style.display = 'flex';
            } else {
                document.getElementById('confirm_password_error').style.display = 'none';
            }
        });

        // Form submission
        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            // Validate
            if (!newPasswordInput.value) {
                alert('Silakan isi kata sandi baru');
                return;
            }

            if (newPasswordInput.value !== confirmPasswordInput.value) {
                alert('Konfirmasi kata sandi tidak cocok');
                return;
            }

            // Disable button and show loading
            submitBtn.disabled = true;
            loadingState.style.display = 'block';

            try {
                const response = await fetch('{{ route("profile.change-password") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        current_password: document.getElementById('current_password').value,
                        new_password: newPasswordInput.value,
                        new_password_confirmation: confirmPasswordInput.value
                    })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    // Success - redirect to biodata setup
                    alert('Kata sandi berhasil diubah! Silakan login kembali.');
                    window.location.href = '{{ route("login") }}';
                } else {
                    // Error
                    if (data.errors) {
                        Object.entries(data.errors).forEach(([field, messages]) => {
                            const errorEl = document.getElementById(`${field}_error`);
                            if (errorEl) {
                                errorEl.textContent = messages[0];
                                errorEl.style.display = 'flex';
                            }
                        });
                    } else {
                        alert(data.message || 'Gagal mengubah kata sandi');
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan. Silakan coba lagi.');
            } finally {
                submitBtn.disabled = false;
                loadingState.style.display = 'none';
            }
        });

        // Skip button - redirect to dashboard anyway
        skipBtn.addEventListener('click', function() {
            if (confirm('Anda yakin ingin melewatkan setup password? Anda dapat mengubahnya nanti di profil.')) {
                window.location.href = '{{ route("profile") }}';
            }
        });

        // Initialize
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.5';
    </script>
</body>
</html>
