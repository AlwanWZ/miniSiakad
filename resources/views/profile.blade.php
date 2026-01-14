<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Profil & KHS - Mini Siakad</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dark-mode.css') }}">
    <script>
        // Immediate theme initialization
        (function() {
            const savedTheme = localStorage.getItem('app_theme') || 'light';
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark-mode');
            }
            
            // Fallback for button clicks if theme.js hasn't loaded yet
            document.addEventListener('DOMContentLoaded', function() {
                const setupThemeButtons = function() {
                    const buttons = document.querySelectorAll('[data-toggle-theme]');
                    buttons.forEach(btn => {
                        if (!btn.hasListener) {
                            btn.addEventListener('click', function(e) {
                                e.preventDefault();
                                const html = document.documentElement;
                                const isDark = html.classList.contains('dark-mode');
                                const newTheme = isDark ? 'light' : 'dark';
                                
                                if (isDark) {
                                    html.classList.remove('dark-mode');
                                } else {
                                    html.classList.add('dark-mode');
                                }
                                localStorage.setItem('app_theme', newTheme);
                                
                                // Update icon
                                const icon = btn.querySelector('i');
                                if (icon) {
                                    icon.className = isDark ? 'fas fa-moon' : 'fas fa-sun';
                                }
                            });
                            btn.hasListener = true;
                        }
                    });
                };
                
                setupThemeButtons();
                
                // Watch for new buttons
                const observer = new MutationObserver(setupThemeButtons);
                observer.observe(document.body, { childList: true, subtree: true });
            });
        })();
    </script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: 'Inter', sans-serif; 
            background: #f8fafc;
            min-height: 100vh; 
            color: #1e293b;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        
        html.dark-mode body {
            background: #0f172a;
            color: #e2e8f0;
        }

        .page-title { font-size: 32px; font-weight: 700; color: #1e293b; margin-bottom: 30px; transition: color 0.3s ease; }
        html.dark-mode .page-title { color: #f1f5f9; }

        .container { max-width: 1200px; margin: 0 auto; padding: 30px 24px; }

        .profile-section { background: white; border-radius: 12px; padding: 40px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07); margin-bottom: 30px; transition: all 0.3s ease; }
        html.dark-mode .profile-section { background: #1e293b !important; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3) !important; }

        .profile-header { display: flex; gap: 30px; margin-bottom: 30px; align-items: flex-start; flex-wrap: wrap; }

        .profile-avatar { width: 150px; height: 150px; background: linear-gradient(135deg, #3b82f6, #60a5fa); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 60px; flex-shrink: 0; box-shadow: 0 8px 16px rgba(59, 130, 246, 0.3); position: relative; overflow: hidden; }

        .avatar-upload { position: relative; cursor: pointer; }
        .avatar-upload input[type="file"] { display: none; }
        .avatar-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.5); display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s ease; cursor: pointer; }
        .avatar-upload:hover .avatar-overlay { opacity: 1; }
        .avatar-overlay-text { color: white; text-align: center; font-size: 12px; }
        .avatar-overlay-text i { font-size: 24px; display: block; margin-bottom: 6px; }

        .profile-info { flex: 1; min-width: 300px; }
        .profile-name { font-size: 28px; font-weight: 700; color: #1e293b; margin-bottom: 8px; transition: color 0.3s ease; }
        html.dark-mode .profile-name { color: #f1f5f9; }
        
        .profile-nim { font-size: 16px; color: #64748b; margin-bottom: 16px; transition: color 0.3s ease; }
        html.dark-mode .profile-nim { color: #94a3b8; }
        
        .profile-details { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px; }

        .detail-item { background: #f8fafc; padding: 16px; border-radius: 8px; transition: all 0.3s ease; border-left: 4px solid #e2e8f0; }
        html.dark-mode .detail-item { background: #334155 !important; }
        
        .detail-item:nth-child(1) { background: linear-gradient(135deg, #f0f9ff, #e0f2fe); border-left-color: #3b82f6; }
        html.dark-mode .detail-item:nth-child(1) { background: linear-gradient(135deg, #1e3a8a, #1e40af) !important; }
        
        .detail-item:nth-child(2) { background: linear-gradient(135deg, #fef3c7, #fde68a); border-left-color: #f59e0b; }
        html.dark-mode .detail-item:nth-child(2) { background: linear-gradient(135deg, #78350f, #92400e) !important; }
        
        .detail-item:nth-child(3) { background: linear-gradient(135deg, #dcfce7, #bbf7d0); border-left-color: #10b981; }
        html.dark-mode .detail-item:nth-child(3) { background: linear-gradient(135deg, #064e3b, #047857) !important; }
        
        .detail-item:nth-child(4) { background: linear-gradient(135deg, #f3e8ff, #e9d5ff); border-left-color: #a855f7; }
        html.dark-mode .detail-item:nth-child(4) { background: linear-gradient(135deg, #581c87, #7c3aed) !important; }
        
        .detail-label { font-size: 12px; color: #64748b; font-weight: 600; margin-bottom: 4px; transition: color 0.3s ease; text-transform: uppercase; letter-spacing: 0.5px; }
        html.dark-mode .detail-label { color: #94a3b8 !important; }
        
        .detail-value { font-size: 16px; font-weight: 700; color: #1e293b; transition: color 0.3s ease; }
        html.dark-mode .detail-value { color: #f1f5f9 !important; }
        
        .tabs { display: flex; gap: 0; margin-bottom: 24px; border-bottom: 2px solid #e2e8f0; transition: border-color 0.3s ease; flex-wrap: wrap; }
        html.dark-mode .tabs { border-bottom: 2px solid #334155 !important; }
        
        .tab { padding: 16px 24px; cursor: pointer; font-weight: 600; color: #64748b; border-bottom: 3px solid transparent; margin-bottom: -2px; transition: all 0.3s ease; }
        html.dark-mode .tab { color: #94a3b8 !important; }
        
        .tab.active { color: #3b82f6; border-bottom-color: #3b82f6; }
        html.dark-mode .tab.active { color: #60a5fa !important; border-bottom-color: #60a5fa !important; }

        .tab-content { display: none; }
        .tab-content.active { display: block; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }

        .stat-card { background: linear-gradient(135deg, #f0f9ff, #e0f2fe); padding: 20px; border-radius: 12px; border-left: 4px solid #3b82f6; transition: all 0.3s ease; }
        html.dark-mode .stat-card { background: linear-gradient(135deg, #1e3a8a, #1e40af) !important; }
        
        .stat-value { font-size: 32px; font-weight: 700; color: #1e293b; transition: color 0.3s ease; }
        html.dark-mode .stat-value { color: #f0f9ff !important; }
        
        .stat-label { font-size: 13px; color: #64748b; margin-top: 8px; transition: color 0.3s ease; }
        html.dark-mode .stat-label { color: #bfdbfe !important; }
        
        .info-box { background: linear-gradient(135deg, #dbeafe, #e0f2fe); border-left: 4px solid #3b82f6; padding: 16px; border-radius: 8px; margin-bottom: 20px; transition: all 0.3s ease; }
        html.dark-mode .info-box { background: linear-gradient(135deg, #1e3a8a, #1e40af) !important; border-left: 4px solid #60a5fa !important; }
        
        .info-text { color: #1e40af; font-size: 13px; transition: color 0.3s ease; }
        html.dark-mode .info-text { color: #dbeafe !important; }

        .section-title { font-size: 20px; font-weight: 700; color: #1e293b; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; transition: color 0.3s ease; }
        html.dark-mode .section-title { color: #f1f5f9 !important; }
        
        /* ========== TABLE STYLES ========== */
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        
        thead { background: #f8fafc; border-bottom: 2px solid #e2e8f0; transition: all 0.3s ease; }
        html.dark-mode thead { background: #0f172a !important; border-bottom: 2px solid #334155 !important; }
        
        th { padding: 16px; text-align: left; font-weight: 700; color: #1e293b; font-size: 13px; transition: color 0.3s ease; letter-spacing: 0.5px; }
        html.dark-mode th { color: #e2e8f0 !important; }
        
        td { padding: 16px; border-bottom: 1px solid #e2e8f0; font-size: 14px; color: #475569; transition: all 0.3s ease; }
        html.dark-mode td { border-bottom: 1px solid #334155 !important; color: #cbd5e1 !important; }
        
        tr:hover { background: #f0f9ff; }
        html.dark-mode tr:hover { background: #334155 !important; }

        .table-responsive { overflow-x: auto; }
        
        /* ========== FORM CONTROLS & MODALS ========== */
        .form-control,
        .form-select,
        textarea,
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="date"] {
            background: white;
            color: #1e293b;
            border: 1px solid #e2e8f0;
            padding: 10px 12px;
            border-radius: 6px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        html.dark-mode .form-control,
        html.dark-mode .form-select,
        html.dark-mode textarea,
        html.dark-mode input[type="text"],
        html.dark-mode input[type="email"],
        html.dark-mode input[type="password"],
        html.dark-mode input[type="date"] {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
        }

        .form-control:focus,
        .form-select:focus,
        textarea:focus,
        input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            outline: none;
        }

        html.dark-mode .form-control:focus,
        html.dark-mode .form-select:focus,
        html.dark-mode textarea:focus,
        html.dark-mode input:focus {
            border-color: #60a5fa !important;
            box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.1) !important;
        }

        .form-control::placeholder,
        textarea::placeholder,
        input::placeholder {
            color: #cbd5e1;
        }

        html.dark-mode .form-control::placeholder,
        html.dark-mode textarea::placeholder,
        html.dark-mode input::placeholder {
            color: #64748b !important;
        }
        /* Settings section grid */
        .settings-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }

        .settings-card { background: #f8fafc; padding: 20px; border-radius: 12px; transition: all 0.3s ease; }
        html.dark-mode .settings-card { background: #334155 !important; }

        .settings-card h3 { font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 12px; transition: color 0.3s ease; }
        html.dark-mode .settings-card h3 { color: #f1f5f9 !important; }

        .settings-card p { font-size: 13px; color: #64748b; margin-bottom: 12px; transition: color 0.3s ease; }
        html.dark-mode .settings-card p { color: #94a3b8 !important; }

        .btn-action { padding: 10px 16px; background: #3b82f6; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px; width: 100%; transition: all 0.3s ease; }
        .btn-action:hover { background: #2563eb; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); }

        html.dark-mode .btn-action { background: #3b82f6 !important; }
        html.dark-mode .btn-action:hover { background: #60a5fa !important; }

        /* ========== MODAL AVATAR ========== */
        .modal-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.5); display: none; align-items: center; justify-content: center; z-index: 1000; }
        .modal-overlay.active { display: flex; }
        
        .modal-content { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); width: 90%; max-width: 400px; animation: slideUp 0.3s ease; }
        html.dark-mode .modal-content { background: #1e293b !important; }
        
        @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        
        .modal-header { font-size: 18px; font-weight: 700; color: #1e293b; margin-bottom: 20px; display: flex; align-items: center; gap: 12px; }
        html.dark-mode .modal-header { color: #f1f5f9; }
        
        .modal-option { display: flex; align-items: center; gap: 12px; padding: 16px; border-radius: 8px; cursor: pointer; border: 1px solid #e2e8f0; margin-bottom: 12px; transition: all 0.3s ease; background: #f8fafc; }
        html.dark-mode .modal-option { background: #334155 !important; border-color: #475569 !important; }
        
        .modal-option:hover { border-color: #3b82f6; background: #f0f9ff; transform: translateX(4px); }
        html.dark-mode .modal-option:hover { background: #475569 !important; }
        
        .modal-option-icon { font-size: 24px; color: #3b82f6; width: 32px; text-align: center; }
        .modal-option-delete .modal-option-icon { color: #ef4444; }
        
        .modal-option-text { flex: 1; }
        .modal-option-title { font-weight: 600; color: #1e293b; font-size: 14px; }
        html.dark-mode .modal-option-title { color: #f1f5f9; }
        
        .modal-option-subtitle { font-size: 12px; color: #64748b; margin-top: 2px; }
        html.dark-mode .modal-option-subtitle { color: #94a3b8; }
        
        .modal-option-delete .modal-option-title { color: #ef4444; }
        html.dark-mode .modal-option-delete .modal-option-title { color: #fca5a5; }
        
        .modal-option-delete:hover { border-color: #ef4444; background: #fef2f2; }
        html.dark-mode .modal-option-delete:hover { background: #7f1d1d !important; }

        /* ========== CAMERA CAPTURE MODAL ========== */
        .camera-modal { display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.9); z-index: 1001; align-items: center; justify-content: center; }
        .camera-modal.active { display: flex; }
        
        .camera-modal-content { background: #0f172a; border-radius: 12px; padding: 20px; width: 90%; max-width: 500px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5); }
        
        .camera-modal-header { font-size: 16px; font-weight: 700; color: #f1f5f9; margin-bottom: 16px; display: flex; justify-content: space-between; align-items: center; }
        
        .camera-modal-close { background: none; border: none; color: #e2e8f0; font-size: 24px; cursor: pointer; }
        
        #cameraPreview { width: 100%; height: 400px; background: #000; border-radius: 8px; object-fit: cover; margin-bottom: 12px; }
        
        .camera-modal-controls { display: flex; gap: 8px; }
        
        .camera-btn { flex: 1; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px; transition: all 0.3s ease; }
        
        .btn-capture { background: #3b82f6; color: white; }
        .btn-capture:hover { background: #2563eb; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4); }
        
        .btn-retake { background: #6b7280; color: white; }
        .btn-retake:hover { background: #4b5563; }
        
        .btn-use { background: #10b981; color: white; }
        .btn-use:hover { background: #059669; }
        
        .btn-cancel { background: #e2e8f0; color: #1e293b; }
        .btn-cancel:hover { background: #cbd5e1; }
        
        #hiddenCanvas { display: none; }
    </style>
</head>
<body>
    <!-- Navbar -->
    @include('components.navbar')

    <!-- Avatar Modal -->
    <div id="avatarModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <i class="fas fa-image" style="color: #3b82f6;"></i>
                Ubah Foto Profil
            </div>
            
            <div id="modalOptions">
                <div class="modal-option" onclick="selectAvatarSource('camera')" style="cursor: pointer;">
                    <div class="modal-option-icon">
                        <i class="fas fa-camera"></i>
                    </div>
                    <div class="modal-option-text">
                        <div class="modal-option-title">Ambil Foto</div>
                        <div class="modal-option-subtitle">Gunakan kamera perangkat</div>
                    </div>
                </div>
                
                <div class="modal-option" onclick="selectAvatarSource('gallery')" style="cursor: pointer;">
                    <div class="modal-option-icon">
                        <i class="fas fa-images"></i>
                    </div>
                    <div class="modal-option-text">
                        <div class="modal-option-title">Pilih dari Galeri</div>
                        <div class="modal-option-subtitle">Pilih foto dari perangkat Anda</div>
                    </div>
                </div>
                
                <div class="modal-option modal-option-delete" onclick="deleteAvatar()" style="cursor: pointer;">
                    <div class="modal-option-icon">
                        <i class="fas fa-trash"></i>
                    </div>
                    <div class="modal-option-text">
                        <div class="modal-option-title">Hapus Foto Profil</div>
                        <div class="modal-option-subtitle">Gunakan inisial nama Anda</div>
                    </div>
                </div>
            </div>
            
            <button onclick="closeAvatarModal()" style="width: 100%; padding: 12px; background: #f41b1bff; color: #1e293b; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; margin-top: 12px; transition: all 0.3s ease;" onmouseover="this.style.background='#ff1515ff'" onmouseout="this.style.background='#d00707ff'">
                Batal
            </button>
        </div>
    </div>

    <!-- Camera Capture Modal -->
    <div id="cameraModal" class="camera-modal">
        <div class="camera-modal-content">
            <div class="camera-modal-header">
                <span>📷 Ambil Foto Profil</span>
                <button class="camera-modal-close" onclick="closeCameraModal()">✕</button>
            </div>
            
            <video id="cameraPreview" playsinline autoplay></video>
            <canvas id="hiddenCanvas" style="display: none;"></canvas>
            
            <div class="camera-modal-controls" id="liveControls">
                <button class="camera-btn btn-capture" onclick="capturePhoto()">Potret</button>
                <button class="camera-btn btn-cancel" onclick="closeCameraModal()">Batal</button>
            </div>
            
            <div id="captureControls" class="camera-modal-controls" style="display: none;">
                <button class="camera-btn btn-retake" onclick="retakePhoto()">🔄 Ulang</button>
                <button class="camera-btn btn-use" onclick="usePhoto()">✓ Gunakan</button>
            </div>
        </div>
    </div>

    <!-- Password Change Modal -->
    <div id="passwordModal" class="modal-overlay">
        <div class="modal-content" style="max-width: 400px;">
            <div class="modal-header">
                <i class="fas fa-lock" style="color: #3b82f6;"></i>
                Ubah Kata Sandi
            </div>
            
            <form id="passwordForm" style="display: flex; flex-direction: column; gap: 12px;">
                <div>
                    <label style="display: block; font-size: 12px; font-weight: 600; color: #1e293b; margin-bottom: 6px;">
                        Kata Sandi Saat Ini
                    </label>
                    <input type="password" id="currentPassword" name="current_password" class="form-control" placeholder="Masukkan kata sandi Anda saat ini" required>
                    <div id="currentPasswordError" style="color: #ef4444; font-size: 12px; margin-top: 4px; display: none;"></div>
                </div>
                
                <div>
                    <label style="display: block; font-size: 12px; font-weight: 600; color: #1e293b; margin-bottom: 6px;">
                        Kata Sandi Baru
                    </label>
                    <input type="password" id="newPassword" name="new_password" class="form-control" placeholder="Minimal 8 karakter" required>
                    <div id="newPasswordError" style="color: #ef4444; font-size: 12px; margin-top: 4px; display: none;"></div>
                    <div style="font-size: 12px; color: #64748b; margin-top: 4px;">
                        Minimal 8 karakter, gunakan kombinasi huruf besar, huruf kecil, angka, dan simbol
                    </div>
                </div>
                
                <div>
                    <label style="display: block; font-size: 12px; font-weight: 600; color: #1e293b; margin-bottom: 6px;">
                        Konfirmasi Kata Sandi Baru
                    </label>
                    <input type="password" id="confirmPassword" name="confirm_password" class="form-control" placeholder="Ketik ulang kata sandi baru" required>
                    <div id="confirmPasswordError" style="color: #ef4444; font-size: 12px; margin-top: 4px; display: none;"></div>
                </div>
                
                <div style="display: flex; gap: 8px; margin-top: 12px;">
                    <button type="submit" style="flex: 1; padding: 12px; background: #3b82f6; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px; transition: all 0.3s ease;" onmouseover="this.style.background='#2563eb'" onmouseout="this.style.background='#3b82f6'">
                        <i class="fas fa-check"></i> Simpan
                    </button>
                    <button type="button" onclick="closePasswordModal()" style="flex: 1; padding: 12px; background: #ef4444; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px; transition: all 0.3s ease;" onmouseover="this.style.background='#dc2626'" onmouseout="this.style.background='#ef4444'">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="container">
        <h1 class="page-title">
            <i class="fas fa-user-circle"></i> Profil & KHS
        </h1>

        <!-- Profile Card -->
        <div class="profile-section">
            <div class="profile-header">
                <div class="avatar-upload" onclick="openAvatarModal()">
                    <div class="profile-avatar" id="avatarDisplay">
                        @if(auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px;">
                        @else
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        @endif
                    </div>
                    <div class="avatar-overlay">
                        <div class="avatar-overlay-text">
                            <i class="fas fa-camera"></i>
                            Ganti Foto
                        </div>
                    </div>
                    <input type="file" id="cameraInput" accept="image/*" capture="user" style="display: none;" onchange="handleAvatarUpload(event)">
                    <input type="file" id="galleryInput" accept="image/*" style="display: none;" onchange="handleAvatarUpload(event)">
                </div>
                <div class="profile-info">
                    <div class="profile-name">{{ auth()->user()->name }}</div>
                    <div class="profile-nim">NIM: {{ auth()->user()->nim }}</div>
                    <div class="profile-details">
                        <div class="detail-item">
                            <div class="detail-label">Program Studi</div>
                            <div class="detail-value">Teknik Informatika</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Semester</div>
                            <div class="detail-value">{{ auth()->user()->academicRecord->semester ?? '-' }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Status</div>
                            <div class="detail-value" style="color: #10b981;">Aktif</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Tahun Masuk</div>
                            <div class="detail-value">2021</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="profile-section">
            <div class="tabs">
                <div class="tab active" onclick="switchTab(event, 'biodata')">
                    <i class="fas fa-id-card"></i> Biodata Lengkap
                </div>
                <div class="tab" onclick="switchTab(event, 'academic')">
                    <i class="fas fa-chart-line"></i> Ringkasan Akademik
                </div>
                <div class="tab" onclick="switchTab(event, 'grades')">
                    <i class="fas fa-file-alt"></i> Nilai Semester
                </div>
                <div class="tab" onclick="switchTab(event, 'settings')">
                    <i class="fas fa-cog"></i> Pengaturan
                </div>
            </div>

            <!-- Biodata Tab -->
            <div id="biodata" class="tab-content active">
                <div class="section-title">
                    <i class="fas fa-id-card"></i> Data Pribadi Lengkap
                </div>
                
                <form id="biodataForm" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 24px;">
                    <!-- Left Column -->
                    <div>
                        <h4 style="font-size: 14px; font-weight: 700; color: #1e293b; margin-bottom: 16px;">
                            <i class="fas fa-user" style="color: #3b82f6; margin-right: 6px;"></i>
                            Data Identitas
                        </h4>
                        
                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #1e293b; margin-bottom: 6px;">Nama Lengkap</label>
                            <input type="text" id="name" name="name" class="form-control" value="{{ auth()->user()->name }}" placeholder="Nama lengkap Anda">
                        </div>

                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #1e293b; margin-bottom: 6px;">NIM</label>
                            <input type="text" id="nim" name="nim" class="form-control" value="{{ auth()->user()->nim }}" readonly style="background: #f1f5f9;">
                        </div>

                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #1e293b; margin-bottom: 6px;">Email</label>
                            <input type="email" id="email" name="email" class="form-control" value="{{ auth()->user()->email }}" readonly style="background: #f1f5f9;">
                        </div>

                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #1e293b; margin-bottom: 6px;">Tanggal Lahir</label>
                            <input type="date" id="date_of_birth" name="date_of_birth" class="form-control" value="{{ auth()->user()->date_of_birth }}">
                        </div>

                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #1e293b; margin-bottom: 6px;">Jenis Kelamin</label>
                            <select id="gender" name="gender" class="form-control">
                                <option value="">Pilih...</option>
                                <option value="male" @selected(auth()->user()->gender === 'male')>Laki-laki</option>
                                <option value="female" @selected(auth()->user()->gender === 'female')>Perempuan</option>
                                <option value="other" @selected(auth()->user()->gender === 'other')>Lainnya</option>
                            </select>
                        </div>

                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #1e293b; margin-bottom: 6px;">Tempat Lahir</label>
                            <input type="text" id="place_of_birth" name="place_of_birth" class="form-control" placeholder="Kota/Provinsi" value="{{ auth()->user()->place_of_birth }}">
                        </div>

                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #1e293b; margin-bottom: 6px;">Golongan Darah</label>
                            <select id="blood_type" name="blood_type" class="form-control">
                                <option value="">Pilih...</option>
                                <option value="O" @selected(auth()->user()->blood_type === 'O')>O</option>
                                <option value="A" @selected(auth()->user()->blood_type === 'A')>A</option>
                                <option value="B" @selected(auth()->user()->blood_type === 'B')>B</option>
                                <option value="AB" @selected(auth()->user()->blood_type === 'AB')>AB</option>
                            </select>
                        </div>
                    </div>

                    <!-- Middle Column -->
                    <div>
                        <h4 style="font-size: 14px; font-weight: 700; color: #1e293b; margin-bottom: 16px;">
                            <i class="fas fa-map-marker-alt" style="color: #3b82f6; margin-right: 6px;"></i>
                            Alamat
                        </h4>
                        
                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #1e293b; margin-bottom: 6px;">Alamat Lengkap</label>
                            <textarea id="address" name="address" class="form-control" rows="4" placeholder="Jalan, No. Rumah, Desa/Kelurahan">{{ auth()->user()->address }}</textarea>
                        </div>

                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #1e293b; margin-bottom: 6px;">Kota/Kabupaten</label>
                            <input type="text" id="city" name="city" class="form-control" placeholder="Nama Kota" value="{{ auth()->user()->city }}">
                        </div>

                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #1e293b; margin-bottom: 6px;">Provinsi</label>
                            <input type="text" id="province" name="province" class="form-control" placeholder="Nama Provinsi" value="{{ auth()->user()->province }}">
                        </div>

                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #1e293b; margin-bottom: 6px;">Kode Pos</label>
                            <input type="text" id="postal_code" name="postal_code" class="form-control" placeholder="5 digit" value="{{ auth()->user()->postal_code }}" maxlength="5">
                        </div>

                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #1e293b; margin-bottom: 6px;">Negara</label>
                            <input type="text" id="country" name="country" class="form-control" value="{{ auth()->user()->country ?? 'Indonesia' }}">
                        </div>

                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #1e293b; margin-bottom: 6px;">Nomor Telepon</label>
                            <input type="tel" id="phone" name="phone" class="form-control" placeholder="0812xxx..." value="{{ auth()->user()->phone }}">
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div>
                        <h4 style="font-size: 14px; font-weight: 700; color: #1e293b; margin-bottom: 16px;">
                            <i class="fas fa-heart" style="color: #ef4444; margin-right: 6px;"></i>
                            Data Tambahan
                        </h4>
                        
                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #1e293b; margin-bottom: 6px;">Nama Ibu Kandung</label>
                            <input type="text" id="mother_name" name="mother_name" class="form-control" placeholder="Nama ibu kandung" value="{{ auth()->user()->mother_name }}">
                        </div>

                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #1e293b; margin-bottom: 6px;">Agama</label>
                            <select id="religion" name="religion" class="form-control">
                                <option value="">Pilih...</option>
                                <option value="Islam" @selected(auth()->user()->religion === 'Islam')>Islam</option>
                                <option value="Kristen" @selected(auth()->user()->religion === 'Kristen')>Kristen</option>
                                <option value="Katolik" @selected(auth()->user()->religion === 'Katolik')>Katolik</option>
                                <option value="Hindu" @selected(auth()->user()->religion === 'Hindu')>Hindu</option>
                                <option value="Buddha" @selected(auth()->user()->religion === 'Buddha')>Buddha</option>
                                <option value="Konghucu" @selected(auth()->user()->religion === 'Konghucu')>Konghucu</option>
                            </select>
                        </div>

                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #1e293b; margin-bottom: 6px;">Kewarganegaraan</label>
                            <input type="text" id="nationality" name="nationality" class="form-control" value="{{ auth()->user()->nationality ?? 'Indonesia' }}">
                        </div>

                        <div style="margin-bottom: 20px; padding: 12px; background: #f0f9ff; border-left: 4px solid #3b82f6; border-radius: 6px;">
                            <p style="font-size: 12px; color: #1e40af; margin: 0;">
                                <i class="fas fa-info-circle"></i>
                                Lengkapi data pribadi Anda untuk melengkapi profil akademik.
                            </p>
                        </div>

                        <button type="submit" style="width: 100%; padding: 12px; background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 14px; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(59, 130, 246, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            <i class="fas fa-save"></i> Simpan Biodata
                        </button>
                    </div>
                </form>
            </div>
            <div id="academic" class="tab-content active">
                <div class="section-title">
                    <i class="fas fa-chart-line"></i> Ringkasan Akademik
                </div>
                
                <div class="stats-grid">
                    @php
                        $academic = auth()->user()->academicRecord;
                    @endphp
                    <div class="stat-card">
                        <div class="stat-value">{{ $academic->ipk ?? '3.45' }}</div>
                        <div class="stat-label">IPK (Indeks Prestasi Kumulatif)</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">{{ $academic->ip_semester ?? '3.65' }}</div>
                        <div class="stat-label">IP Semester</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">{{ $academic->total_sks_completed ?? '83' }}</div>
                        <div class="stat-label">SKS Lulus</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">{{ $academic->total_sks_taken ?? '85' }}</div>
                        <div class="stat-label">Total SKS</div>
                    </div>
                </div>

                <div class="info-box">
                    <div class="info-text">
                        <i class="fas fa-info-circle"></i>
                        Performa akademik Anda sangat baik! Pertahankan prestasi ini dengan terus belajar dan berpartisipasi aktif.
                    </div>
                </div>
            </div>

            <!-- Grades Tab -->
            <div id="grades" class="tab-content">
                <div class="section-title">
                    <i class="fas fa-file-alt"></i> Nilai Semester Ini
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode MK</th>
                                <th>Mata Kuliah</th>
                                <th>SKS</th>
                                <th>Nilai</th>
                                <th>Grade</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>IF301</td>
                                <td>Algoritma & Struktur Data</td>
                                <td>3</td>
                                <td>85</td>
                                <td class="grade-a">A</td>
                                <td><span style="background: #d1fae5; padding: 6px 12px; border-radius: 20px; color: #065f46; font-weight: 600;">Lulus</span></td>
                            </tr>
                            <tr>
                                <td>IF302</td>
                                <td>Basis Data</td>
                                <td>4</td>
                                <td>82</td>
                                <td class="grade-a">A</td>
                                <td><span style="background: #d1fae5; padding: 6px 12px; border-radius: 20px; color: #065f46; font-weight: 600;">Lulus</span></td>
                            </tr>
                            <tr>
                                <td>IF303</td>
                                <td>Pemrograman Web</td>
                                <td>3</td>
                                <td>88</td>
                                <td class="grade-a">A</td>
                                <td><span style="background: #d1fae5; padding: 6px 12px; border-radius: 20px; color: #065f46; font-weight: 600;">Lulus</span></td>
                            </tr>
                            <tr>
                                <td>IF304</td>
                                <td>Kecerdasan Buatan</td>
                                <td>3</td>
                                <td>75</td>
                                <td class="grade-b">B</td>
                                <td><span style="background: #d1fae5; padding: 6px 12px; border-radius: 20px; color: #065f46; font-weight: 600;">Lulus</span></td>
                            </tr>
                            <tr>
                                <td>IF305</td>
                                <td>Keamanan Siber</td>
                                <td>3</td>
                                <td>80</td>
                                <td class="grade-a">A</td>
                                <td><span style="background: #d1fae5; padding: 6px 12px; border-radius: 20px; color: #065f46; font-weight: 600;">Lulus</span></td>
                            </tr>
                            <tr>
                                <td>IF306</td>
                                <td>Sistem Operasi</td>
                                <td>3</td>
                                <td>78</td>
                                <td class="grade-b">B</td>
                                <td><span style="background: #d1fae5; padding: 6px 12px; border-radius: 20px; color: #065f46; font-weight: 600;">Lulus</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Settings Tab -->
            <div id="settings" class="tab-content">
                <div class="section-title">
                    <i class="fas fa-cog"></i> Pengaturan Akun
                </div>

                <div class="settings-grid">
                    <div class="settings-card">
                        <h3><i class="fas fa-lock"></i> Keamanan Kata Sandi</h3>
                        <p>Ubah kata sandi Anda secara berkala untuk menjaga keamanan akun.</p>
                        <button type="button" class="btn-action" onclick="openPasswordModal()">Ubah Kata Sandi</button>
                    </div>

                    <div class="settings-card">
                        <h3><i class="fas fa-bell"></i> Notifikasi</h3>
                        <p>Atur preferensi notifikasi Anda.</p>
                        <button class="btn-action">Pengaturan Notifikasi</button>
                    </div>

                    <div class="settings-card">
                        <h3><i class="fas fa-user"></i> Data Pribadi</h3>
                        <p>Perbarui informasi profil Anda.</p>
                        <button class="btn-action">Edit Profil</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function switchTab(event, tabName) {
            event.preventDefault();
            
            // Hide all tab contents
            const contents = document.querySelectorAll('.tab-content');
            contents.forEach(content => content.classList.remove('active'));
            
            // Remove active class from all tabs
            const tabs = document.querySelectorAll('.tab');
            tabs.forEach(tab => tab.classList.remove('active'));
            
            // Show selected tab content
            document.getElementById(tabName).classList.add('active');
            
            // Add active class to clicked tab
            event.currentTarget.classList.add('active');
        }

        function handleAvatarUpload(event) {
            const file = event.target.files[0];
            if (!file) return;

            console.log('📷 File selected:', file.name, file.size, file.type);

            // Validate file type
            if (!file.type.startsWith('image/')) {
                alert('Harap pilih file gambar!');
                return;
            }

            // Validate file size (max 5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran file maksimal 5MB!');
                return;
            }

            // Create FormData
            const formData = new FormData();
            formData.append('avatar', file);

            // Show preview temporarily
            const reader = new FileReader();
            reader.onload = (e) => {
                const avatarDisplay = document.getElementById('avatarDisplay');
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.width = '100%';
                img.style.height = '100%';
                img.style.objectFit = 'cover';
                img.style.borderRadius = '12px';
                avatarDisplay.innerHTML = '';
                avatarDisplay.appendChild(img);
                console.log('✓ Preview ditampilkan');
            };
            reader.readAsDataURL(file);

            // Get CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            console.log('CSRF token:', csrfToken ? 'found' : 'not found');

            // Upload to server
            console.log('📤 Uploading avatar...');
            fetch('{{ route("profile.upload-avatar") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: formData,
                credentials: 'same-origin'
            })
            .then(response => {
                console.log('📨 Response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP Error: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('✅ Response data:', data);
                if (data.success) {
                    console.log('✓ Avatar uploaded successfully. Path:', data.avatar);
                    alert('✓ Foto profil berhasil diperbarui!');
                    closeAvatarModal();
                    
                    // Update avatar display with the saved image from storage
                    setTimeout(() => {
                        const avatarDisplay = document.getElementById('avatarDisplay');
                        const img = document.createElement('img');
                        img.src = '{{ asset("storage") }}/' + data.avatar + '?t=' + new Date().getTime(); // Add timestamp to prevent caching
                        img.alt = 'Avatar';
                        img.style.width = '100%';
                        img.style.height = '100%';
                        img.style.objectFit = 'cover';
                        img.style.borderRadius = '12px';
                        avatarDisplay.innerHTML = '';
                        avatarDisplay.appendChild(img);
                        console.log('✓ Avatar display updated with saved image');
                    }, 200);
                } else {
                    alert('✗ Error: ' + (data.message || 'Terjadi kesalahan'));
                    console.error('❌ Upload failed:', data);
                }
            })
            .catch(error => {
                console.error('❌ Error:', error);
                alert('✗ Terjadi kesalahan saat upload: ' + error.message);
            });
        }

        // Handle biodata form submission
        document.getElementById('biodataForm')?.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

            const data = {
                name: formData.get('name'),
                date_of_birth: formData.get('date_of_birth'),
                gender: formData.get('gender'),
                phone: formData.get('phone'),
                address: formData.get('address'),
                city: formData.get('city'),
                province: formData.get('province'),
                postal_code: formData.get('postal_code'),
                country: formData.get('country'),
                place_of_birth: formData.get('place_of_birth'),
                mother_name: formData.get('mother_name'),
                religion: formData.get('religion'),
                nationality: formData.get('nationality'),
                blood_type: formData.get('blood_type'),
            };

            fetch('{{ route("profile.update-biodata") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✓ ' + data.message);
                    // Reload page to reflect changes
                    setTimeout(() => location.reload(), 1000);
                } else {
                    alert('✗ Error: ' + (data.message || 'Terjadi kesalahan'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('✗ Gagal menyimpan biodata: ' + error.message);
            });
        });

        // Avatar Modal Functions
        function openAvatarModal() {
            document.getElementById('avatarModal').classList.add('active');
        }

        function closeAvatarModal() {
            document.getElementById('avatarModal').classList.remove('active');
        }

        function selectAvatarSource(source) {
            if (source === 'camera') {
                // Try WebRTC first for desktop, fallback to file input
                if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                    openCameraModal();
                } else {
                    // Fallback to file input if WebRTC not available
                    document.getElementById('cameraInput').click();
                }
            } else if (source === 'gallery') {
                document.getElementById('galleryInput').click();
            }
            closeAvatarModal();
        }

        // Camera Modal Functions
        function openCameraModal() {
            const modal = document.getElementById('cameraModal');
            modal.classList.add('active');
            
            const video = document.getElementById('cameraPreview');
            
            // Request camera access
            navigator.mediaDevices.getUserMedia({
                video: { 
                    facingMode: 'user',
                    width: { ideal: 640 },
                    height: { ideal: 480 }
                }
            })
            .then(stream => {
                console.log('✓ Camera stream obtained');
                video.srcObject = stream;
                video.stream = stream;
            })
            .catch(error => {
                console.error('✗ Camera access denied:', error);
                alert('Kamera tidak dapat diakses. Silakan periksa izin kamera di pengaturan.');
                closeCameraModal();
                document.getElementById('cameraInput').click();
            });
        }

        function closeCameraModal() {
            const modal = document.getElementById('cameraModal');
            const video = document.getElementById('cameraPreview');
            
            if (video.srcObject) {
                video.srcObject.getTracks().forEach(track => track.stop());
                video.srcObject = null;
            }
            
            modal.classList.remove('active');
            document.getElementById('liveControls').style.display = 'flex';
            document.getElementById('captureControls').style.display = 'none';
        }

        function capturePhoto() {
            const video = document.getElementById('cameraPreview');
            const canvas = document.getElementById('hiddenCanvas');
            const ctx = canvas.getContext('2d');
            
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            ctx.drawImage(video, 0, 0);
            
            console.log('✓ Photo captured: ' + canvas.width + 'x' + canvas.height);
            
            const previewImg = new Image();
            previewImg.src = canvas.toDataURL('image/jpeg');
            
            video.style.display = 'none';
            video.parentNode.insertBefore(previewImg, video);
            previewImg.id = 'capturedPhotoPreview';
            previewImg.style.width = '100%';
            previewImg.style.height = '400px';
            previewImg.style.borderRadius = '8px';
            previewImg.style.objectFit = 'cover';
            
            if (video.srcObject) {
                video.srcObject.getTracks().forEach(track => track.stop());
            }
            
            document.getElementById('liveControls').style.display = 'none';
            document.getElementById('captureControls').style.display = 'flex';
        }

        function retakePhoto() {
            const video = document.getElementById('cameraPreview');
            const previewImg = document.getElementById('capturedPhotoPreview');
            
            if (previewImg) {
                previewImg.remove();
            }
            
            video.style.display = 'block';
            
            navigator.mediaDevices.getUserMedia({
                video: { 
                    facingMode: 'user',
                    width: { ideal: 640 },
                    height: { ideal: 480 }
                }
            })
            .then(stream => {
                video.srcObject = stream;
                console.log('✓ Camera restarted for retake');
            })
            .catch(error => {
                console.error('✗ Error restarting camera:', error);
                alert('Gagal mengakses kamera');
                closeCameraModal();
            });
            
            document.getElementById('liveControls').style.display = 'flex';
            document.getElementById('captureControls').style.display = 'none';
        }

        function usePhoto() {
            const canvas = document.getElementById('hiddenCanvas');
            
            canvas.toBlob(blob => {
                console.log('✓ Photo blob created: ' + blob.size + ' bytes');
                
                const file = new File([blob], 'camera_photo.jpg', { type: 'image/jpeg' });
                const event = {
                    target: {
                        files: [file]
                    }
                };
                
                closeCameraModal();
                handleAvatarUpload(event);
            }, 'image/jpeg', 0.95);
        }

        // Close modal when clicking outside
        document.getElementById('avatarModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeAvatarModal();
            }
        });

        document.getElementById('passwordModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closePasswordModal();
            }
        });

        // Password Change Functions
        function openPasswordModal() {
            document.getElementById('passwordModal').classList.add('active');
            document.getElementById('passwordForm').reset();
            document.getElementById('currentPasswordError').style.display = 'none';
            document.getElementById('newPasswordError').style.display = 'none';
            document.getElementById('confirmPasswordError').style.display = 'none';
        }

        function closePasswordModal() {
            document.getElementById('passwordModal').classList.remove('active');
            document.getElementById('passwordForm').reset();
        }

        // Handle password form submission
        document.getElementById('passwordForm')?.addEventListener('submit', function(e) {
            e.preventDefault();

            const currentPassword = document.getElementById('currentPassword').value;
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;

            // Clear previous errors
            document.getElementById('currentPasswordError').style.display = 'none';
            document.getElementById('newPasswordError').style.display = 'none';
            document.getElementById('confirmPasswordError').style.display = 'none';

            // Client-side validation
            let hasError = false;

            if (!currentPassword) {
                document.getElementById('currentPasswordError').innerHTML = 'Kata sandi saat ini harus diisi';
                document.getElementById('currentPasswordError').style.display = 'block';
                hasError = true;
            }

            if (!newPassword || newPassword.length < 8) {
                document.getElementById('newPasswordError').innerHTML = 'Kata sandi baru minimal 8 karakter';
                document.getElementById('newPasswordError').style.display = 'block';
                hasError = true;
            }

            if (newPassword !== confirmPassword) {
                document.getElementById('confirmPasswordError').innerHTML = 'Konfirmasi kata sandi tidak cocok';
                document.getElementById('confirmPasswordError').style.display = 'block';
                hasError = true;
            }

            if (hasError) return;

            // Send to server
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

            fetch('{{ route("profile.change-password") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    current_password: currentPassword,
                    new_password: newPassword,
                    new_password_confirmation: confirmPassword
                }),
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✓ ' + data.message);
                    closePasswordModal();
                    document.getElementById('passwordForm').reset();
                } else {
                    if (data.errors?.current_password) {
                        document.getElementById('currentPasswordError').innerHTML = data.errors.current_password[0];
                        document.getElementById('currentPasswordError').style.display = 'block';
                    }
                    if (data.errors?.new_password) {
                        document.getElementById('newPasswordError').innerHTML = data.errors.new_password[0];
                        document.getElementById('newPasswordError').style.display = 'block';
                    }
                    alert('✗ Error: ' + (data.message || 'Gagal mengubah kata sandi'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('✗ Terjadi kesalahan: ' + error.message);
            });
        });

        // Delete Avatar Function
        function deleteAvatar() {
            if (!confirm('Apakah Anda yakin ingin menghapus foto profil? Inisial nama Anda akan ditampilkan.')) {
                return;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

            fetch('{{ route("profile.delete-avatar") }}', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('✓ Avatar deleted successfully');
                    alert('✓ Foto profil berhasil dihapus');
                    const user = data.user;
                    const avatarDisplay = document.getElementById('avatarDisplay');
                    avatarDisplay.style.background = 'linear-gradient(135deg, #3b82f6, #60a5fa)';
                    avatarDisplay.innerHTML = user.name.charAt(0).toUpperCase();
                    console.log('✓ Avatar display reset to initial');
                    closeAvatarModal();
                } else {
                    alert('✗ Gagal menghapus foto profil');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('✗ Terjadi kesalahan: ' + error.message);
            });
        }
    </script>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
