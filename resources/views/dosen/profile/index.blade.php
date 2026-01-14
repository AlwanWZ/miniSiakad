@extends('layouts.dosen')

@section('title', 'Profil Dosen')

@section('content')

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div style="background: #dcfce7; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 24px; border-left: 4px solid #10b981;">
            <strong>✓ {{ session('success') }}</strong>
        </div>
    @endif

    @if(session('error'))
        <div style="background: #fee2e2; color: #991b1b; padding: 16px; border-radius: 8px; margin-bottom: 24px; border-left: 4px solid #ef4444;">
            <strong>✕ {{ session('error') }}</strong>
        </div>
    @endif

    @if($errors->any())
        <div style="background: #fee2e2; color: #991b1b; padding: 16px; border-radius: 8px; margin-bottom: 24px; border-left: 4px solid #ef4444;">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 8px 0 0 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Hero Section with Gradient Background -->
    <div style="background: var(--hero-gradient); border-radius: 16px; padding: 40px; margin-bottom: 40px; color: white; transition: all 0.3s ease;" id="heroSection">
        <div style="display: grid; grid-template-columns: auto 1fr; gap: 32px; align-items: center;">
            <!-- Avatar -->
            <div style="position: relative;">
                <div id="profileImageContainer" style="width: 120px; height: 120px; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3); border: 4px solid rgba(255, 255, 255, 0.2);">
                    <img id="profileImage" src="{{ $dosen->avatar ? asset('storage/' . $dosen->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($dosen->name) . '&size=120&background=667eea&color=fff' }}" alt="Profil" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="position: absolute; bottom: 0; right: 0; background: #10b981; color: white; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px; border: 3px solid white;">
                    <i class="fas fa-check"></i>
                </div>
            </div>

            <!-- Info -->
            <div>
                <h1 style="margin: 0 0 8px 0; font-size: 32px; font-weight: 800;">{{ $dosen->name }}</h1>
                <p style="margin: 0 0 16px 0; font-size: 16px; opacity: 0.9;">{{ $dosen->department ?? 'Departemen' }} • Universitas</p>
                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    <div>
                        <p style="margin: 0; font-size: 12px; opacity: 0.8; text-transform: uppercase;">NIDN</p>
                        <p style="margin: 4px 0 0 0; font-size: 18px; font-weight: 700;">{{ $dosen->nidn ?? '-' }}</p>
                    </div>
                    <div>
                        <p style="margin: 0; font-size: 12px; opacity: 0.8; text-transform: uppercase;">Status</p>
                        <p style="margin: 4px 0 0 0; font-size: 18px; font-weight: 700;"><i class="fas fa-circle" style="color: #10b981; margin-right: 6px;"></i>Aktif</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div style="display: flex; gap: 8px; margin-bottom: 32px; border-bottom: 2px solid var(--border-color); transition: all 0.3s ease;">
        <button onclick="switchTab('profile')" id="tab-profile" style="padding: 12px 24px; background: none; border: none; border-bottom: 3px solid #667eea; color: #667eea; font-weight: 700; cursor: pointer; font-size: 14px; transition: all 0.3s ease;">
            <i class="fas fa-user"></i> Profil
        </button>
        <button onclick="switchTab('achievements')" id="tab-achievements" style="padding: 12px 24px; background: none; border: none; border-bottom: 3px solid transparent; color: var(--text-secondary); font-weight: 700; cursor: pointer; font-size: 14px; transition: all 0.3s ease;">
            <i class="fas fa-award"></i> Pencapaian
        </button>
        <button onclick="switchTab('security')" id="tab-security" style="padding: 12px 24px; background: none; border: none; border-bottom: 3px solid transparent; color: var(--text-secondary); font-weight: 700; cursor: pointer; font-size: 14px; transition: all 0.3s ease;">
            <i class="fas fa-lock"></i> Keamanan
        </button>
    </div>

    <!-- Tab Content: Profile -->
    <div id="content-profile">
    <!-- Profile Card -->
    <div class="card" style="margin-bottom: 32px;">
        <div style="padding: 32px; color: var(--text-primary);">
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 32px; align-items: start;">
                <!-- Left: Photo Section -->
                <div style="text-align: center;">
                    <div style="position: relative; width: 180px; height: 180px; margin: 0 auto 24px;">
                        <img id="profileImageEdit" src="https://ui-avatars.com/api/?name=Dosen&size=180&background=3b82f6&color=fff" alt="Profil" style="width: 100%; height: 100%; border-radius: 16px; object-fit: cover; box-shadow: 0 12px 32px rgba(102, 126, 234, 0.3); cursor: pointer; transition: all 0.3s ease;" onclick="togglePhotoButtons()" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 16px 40px rgba(102, 126, 234, 0.4)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 12px 32px rgba(102, 126, 234, 0.3)'">
                        <div style="position: absolute; bottom: 8px; right: 8px; background: rgba(102, 126, 234, 0.9); color: white; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 14px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);">
                            <i class="fas fa-camera"></i>
                        </div>
                    </div>

                    <!-- Upload Photo Options -->
                    <div id="photoButtonsContainer" style="display: none; flex-direction: column; gap: 10px; position: relative; z-index: 100;">
                        <button onclick="document.getElementById('photoInput').click(); togglePhotoButtons();" style="padding: 10px 16px; background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; font-size: 13px; animation: slideDown 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(59, 130, 246, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            <i class="fas fa-image"></i> Galeri
                        </button>
                        <button onclick="openCameraModal(); togglePhotoButtons();" style="padding: 10px 16px; background: linear-gradient(135deg, #8b5cf6, #a78bfa); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; font-size: 13px; animation: slideDown 0.3s ease 0.05s backwards;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(139, 92, 246, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            <i class="fas fa-camera"></i> Kamera
                        </button>
                        <button onclick="removePhoto(); togglePhotoButtons();" style="padding: 10px 16px; background: #f3f4f6; color: #ef4444; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s ease; font-size: 13px; animation: slideDown 0.3s ease 0.1s backwards;" onmouseover="this.style.background='#e5e7eb'; this.style.transform='translateY(-2px)'" onmouseout="this.style.background='#f3f4f6'; this.style.transform='translateY(0)'">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </div>
                    <input type="file" id="photoInput" accept="image/*" style="display: none;" onchange="handlePhotoUpload(event)">

                    <!-- Verification Badge -->
                    <div style="margin-top: 20px; padding: 16px; background: linear-gradient(135deg, #f0fdf4, #dcfce7); border-radius: 12px; border-left: 4px solid #10b981; color: var(--text-primary);">
                        <p style="font-size: 12px; color: #065f46; margin: 0; font-weight: 700;">
                            <i class="fas fa-check-circle"></i> Profil Terverifikasi
                        </p>
                        <p style="font-size: 11px; color: #059669; margin: 6px 0 0 0;">Email dan dokumen terverifikasi</p>
                    </div>
                </div>

                <!-- Right: Info Section -->
                <div>
                    <h2 style="font-size: 26px; font-weight: 800; color: var(--text-primary); margin: 0 0 8px 0;" id="dosenName">Nama Dosen</h2>
                    <p style="color: var(--text-secondary); margin: 0 0 24px 0; font-size: 14px;" id="dosenDepartment">Departemen / Fakultas</p>

                    <!-- Stats Grid -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px;">
                        <div style="padding: 16px; background: linear-gradient(135deg, #dbeafe, #e0f2fe); border-radius: 12px; border-left: 3px solid #3b82f6; color: var(--text-primary);">
                            <p style="font-size: 11px; color: #0c4a6e; margin: 0 0 6px 0; text-transform: uppercase; font-weight: 700;">NIDN</p>
                            <p style="font-size: 16px; font-weight: 700; color: var(--text-primary); margin: 0;" id="dosenNip">-</p>
                        </div>
                        <div style="padding: 16px; background: linear-gradient(135deg, #d1fae5, #dcfce7); border-radius: 12px; border-left: 3px solid #10b981; color: var(--text-primary);">
                            <p style="font-size: 11px; color: #065f46; margin: 0 0 6px 0; text-transform: uppercase; font-weight: 700;">Status</p>
                            <p style="font-size: 16px; font-weight: 700; color: var(--text-primary); margin: 0;">
                                <span style="background: #dcfce7; color: #065f46; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700;">🟢 Aktif</span>
                            </p>
                        </div>
                        <div style="padding: 16px; background: linear-gradient(135deg, #fef08a, #fef3c7); border-radius: 12px; border-left: 3px solid #f59e0b; color: var(--text-primary);">
                            <p style="font-size: 11px; color: #78350f; margin: 0 0 6px 0; text-transform: uppercase; font-weight: 700;">Pengalaman</p>
                            <p style="font-size: 16px; font-weight: 700; color: var(--text-primary); margin: 0;">15+ Tahun</p>
                        </div>
                        <div style="padding: 16px; background: linear-gradient(135deg, #f3e8ff, #ede9fe); border-radius: 12px; border-left: 3px solid #8b5cf6; color: var(--text-primary);">
                            <p style="font-size: 11px; color: #4c1d95; margin: 0 0 6px 0; text-transform: uppercase; font-weight: 700;">Rating</p>
                            <p style="font-size: 16px; font-weight: 700; color: var(--text-primary); margin: 0;">
                                <i class="fas fa-star" style="color: #f59e0b;"></i> 4.8/5.0
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <hr style="margin: 32px 0; border: none; border-top: 1px solid var(--border-color);">

            <!-- Profile Form -->
            <div>
                <h3 style="font-size: 16px; font-weight: 700; color: var(--text-primary); margin: 0 0 20px 0; display: flex; align-items: center; gap: 8px;">
                    <span style="width: 4px; height: 20px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 2px;"></span>
                    <i class="fas fa-user-edit"></i> Informasi Pribadi
                </h3>

                <form id="profileForm" method="POST" action="{{ route('dosen.profile.update') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                    @csrf
                    @method('PUT')
                    
                    <!-- Nama Lengkap -->
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: var(--text-secondary); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Nama Lengkap <span style="color: #ef4444;">*</span></label>
                        <input type="text" name="name" id="fullname" value="{{ old('name', $dosen->name) }}" style="width: 100%; padding: 12px; border: 2px solid var(--input-border); border-radius: 10px; font-size: 14px; transition: all 0.3s ease; @error('name') border-color: #ef4444; @enderror" onmouseover="this.style.borderColor='#cbd5e1'" onmouseout="this.style.borderColor='var(--input-border)'" onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px var(--input-focus-shadow)'" onblur="this.style.borderColor='var(--input-border)'; this.style.boxShadow='none'">
                        @error('name')<span style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>@enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: var(--text-secondary); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Email <span style="color: #ef4444;">*</span></label>
                        <input type="email" name="email" id="email" value="{{ old('email', $dosen->email) }}" style="width: 100%; padding: 12px; border: 2px solid var(--input-border); border-radius: 10px; font-size: 14px; transition: all 0.3s ease; @error('email') border-color: #ef4444; @enderror" onmouseover="this.style.borderColor='#cbd5e1'" onmouseout="this.style.borderColor='var(--input-border)'" onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px var(--input-focus-shadow)'" onblur="this.style.borderColor='var(--input-border)'; this.style.boxShadow='none'">
                        @error('email')<span style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>@enderror
                    </div>

                    <!-- No Telepon -->
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: var(--text-secondary); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">No Telepon</label>
                        <input type="tel" name="phone" id="phone" value="{{ old('phone', $dosen->phone) }}" style="width: 100%; padding: 12px; border: 2px solid var(--input-border); border-radius: 10px; font-size: 14px; transition: all 0.3s ease;" onmouseover="this.style.borderColor='#cbd5e1'" onmouseout="this.style.borderColor='var(--input-border)'" onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px var(--input-focus-shadow)'" onblur="this.style.borderColor='var(--input-border)'; this.style.boxShadow='none'">
                    </div>

                    <!-- NIP/NIDN -->
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: var(--text-secondary); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">NIP/NIDN</label>
                        <input type="text" name="nidn" id="nip" value="{{ old('nidn', $dosen->nidn) }}" style="width: 100%; padding: 12px; border: 2px solid var(--input-border); border-radius: 10px; font-size: 14px; background: #f8fafc;" readonly>
                    </div>

                    <!-- NIP -->
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: var(--text-secondary); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">NIP</label>
                        <input type="text" name="nip" id="nip2" value="{{ old('nip', $dosen->nip) }}" style="width: 100%; padding: 12px; border: 2px solid var(--input-border); border-radius: 10px; font-size: 14px; transition: all 0.3s ease;" onmouseover="this.style.borderColor='#cbd5e1'" onmouseout="this.style.borderColor='var(--input-border)'" onfocus="this.style.borderColor='#667eea'" onblur="this.style.borderColor='var(--input-border)'">
                    </div>

                    <!-- Departemen -->
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: var(--text-secondary); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Departemen</label>
                        <input type="text" name="department" id="department" value="{{ old('department', $dosen->department) }}" style="width: 100%; padding: 12px; border: 2px solid var(--input-border); border-radius: 10px; font-size: 14px; transition: all 0.3s ease;" onmouseover="this.style.borderColor='#cbd5e1'" onmouseout="this.style.borderColor='var(--input-border)'" onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px var(--input-focus-shadow)'" onblur="this.style.borderColor='var(--input-border)'; this.style.boxShadow='none'">
                    </div>

                    <!-- Fakultas -->
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: var(--text-secondary); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Fakultas</label>
                        <input type="text" name="faculty" id="faculty" value="{{ old('faculty', $dosen->faculty) }}" style="width: 100%; padding: 12px; border: 2px solid var(--input-border); border-radius: 10px; font-size: 14px; transition: all 0.3s ease;" onmouseover="this.style.borderColor='#cbd5e1'" onmouseout="this.style.borderColor='var(--input-border)'" onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px var(--input-focus-shadow)'" onblur="this.style.borderColor='var(--input-border)'; this.style.boxShadow='none'">
                    </div>
                </form>

                <hr style="margin: 28px 0; border: none; border-top: 1px solid var(--border-color);">

                <!-- Biodata Section -->
                <div>
                    <h3 style="font-size: 16px; font-weight: 700; color: var(--text-primary); margin: 0 0 20px 0; display: flex; align-items: center; gap: 8px;">
                        <span style="width: 4px; height: 20px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 2px;"></span>
                        <i class="fas fa-file-alt"></i> Biodata
                    </h3>

                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: var(--text-secondary); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Riwayat Singkat</label>
                        <textarea name="biography" id="biography" style="width: 100%; padding: 12px; border: 2px solid var(--input-border); border-radius: 10px; font-size: 14px; font-family: inherit; resize: vertical; min-height: 120px; transition: all 0.3s ease;" onmouseover="this.style.borderColor='#cbd5e1'" onmouseout="this.style.borderColor='var(--input-border)'" onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px var(--input-focus-shadow)'" onblur="this.style.borderColor='var(--input-border)'; this.style.boxShadow='none'">{{ old('biography', $dosen->biography) }}</textarea>
                    </div>
                </div>

                <hr style="margin: 28px 0; border: none; border-top: 1px solid var(--border-color);">

                <!-- Action Buttons -->
                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <button type="reset" form="profileForm" style="padding: 12px 28px; background: var(--bg-secondary); color: var(--text-primary); border: none; border-radius: 10px; font-weight: 600; cursor: pointer; transition: all 0.2s ease; font-size: 14px;" onmouseover="this.style.opacity='0.8'; this.style.transform='translateY(-2px)'" onmouseout="this.style.opacity='1'; this.style.transform='translateY(0)'">
                        <i class="fas fa-redo"></i> Batal
                    </button>
                    <button type="submit" form="profileForm" style="padding: 12px 28px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; font-size: 14px;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(102, 126, 234, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                        <i class="fas fa-save"></i> Simpan Profil
                    </button>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Tab Content: Achievements -->
    <div id="content-achievements" style="display: none;">
    <div class="card">
        <div style="padding: 32px; color: var(--text-primary);">
            <h3 style="font-size: 16px; font-weight: 700; color: var(--text-primary); margin: 0 0 24px 0; display: flex; align-items: center; gap: 8px;">
                <span style="width: 4px; height: 20px; background: linear-gradient(135deg, #f59e0b, #fbbf24); border-radius: 2px;"></span>
                <i class="fas fa-award"></i> Pencapaian & Sertifikasi
            </h3>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 32px;">
                <!-- Achievement Card 1 -->
                <div style="padding: 20px; background: linear-gradient(135deg, #fef3c7, #fde68a); border-radius: 12px; border-left: 4px solid #f59e0b;">
                    <div style="display: flex; align-items: start; gap: 16px;">
                        <div style="width: 48px; height: 48px; background: #f59e0b; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px; flex-shrink: 0;">
                            <i class="fas fa-book"></i>
                        </div>
                        <div style="flex: 1;">
                            <h4 style="margin: 0; color: #78350f; font-weight: 700; font-size: 14px;">Publikasi Internasional</h4>
                            <p style="margin: 6px 0 0 0; color: #92400e; font-size: 12px;">25+ Jurnal terindeks Scopus</p>
                        </div>
                    </div>
                </div>

                <!-- Achievement Card 2 -->
                <div style="padding: 20px; background: linear-gradient(135deg, #dcfce7, #bbf7d0); border-radius: 12px; border-left: 4px solid #10b981;">
                    <div style="display: flex; align-items: start; gap: 16px;">
                        <div style="width: 48px; height: 48px; background: #10b981; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px; flex-shrink: 0;">
                            <i class="fas fa-users"></i>
                        </div>
                        <div style="flex: 1;">
                            <h4 style="margin: 0; color: #065f46; font-weight: 700; font-size: 14px;">Mahasiswa Bimbingan</h4>
                            <p style="margin: 6px 0 0 0; color: #047857; font-size: 12px;">145 Mahasiswa S1/S2</p>
                        </div>
                    </div>
                </div>

                <!-- Achievement Card 3 -->
                <div style="padding: 20px; background: linear-gradient(135deg, #dbeafe, #bfdbfe); border-radius: 12px; border-left: 4px solid #3b82f6;">
                    <div style="display: flex; align-items: start; gap: 16px;">
                        <div style="width: 48px; height: 48px; background: #3b82f6; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px; flex-shrink: 0;">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <div style="flex: 1;">
                            <h4 style="margin: 0; color: #0c4a6e; font-weight: 700; font-size: 14px;">Penghargaan Akademik</h4>
                            <p style="margin: 6px 0 0 0; color: #0369a1; font-size: 12px;">Best Teacher Award 2023</p>
                        </div>
                    </div>
                </div>

                <!-- Achievement Card 4 -->
                <div style="padding: 20px; background: linear-gradient(135deg, #f3e8ff, #e9d5ff); border-radius: 12px; border-left: 4px solid #8b5cf6;">
                    <div style="display: flex; align-items: start; gap: 16px;">
                        <div style="width: 48px; height: 48px; background: #8b5cf6; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px; flex-shrink: 0;">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <div style="flex: 1;">
                            <h4 style="margin: 0; color: #4c1d95; font-weight: 700; font-size: 14px;">Sertifikasi Internasional</h4>
                            <p style="margin: 6px 0 0 0; color: #6b21a8; font-size: 12px;">IEEE Fellow 2022</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Skills Section -->
            <hr style="margin: 28px 0; border: none; border-top: 1px solid var(--border-color);">

            <h3 style="font-size: 16px; font-weight: 700; color: var(--text-primary); margin: 28px 0 20px 0; display: flex; align-items: center; gap: 8px;">
                <span style="width: 4px; height: 20px; background: linear-gradient(135deg, #f59e0b, #fbbf24); border-radius: 2px;"></span>
                <i class="fas fa-code"></i> Keahlian Teknis
            </h3>

            <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                <span style="padding: 8px 16px; background: linear-gradient(135deg, #dbeafe, #e0f2fe); color: #0c4a6e; border-radius: 20px; font-size: 12px; font-weight: 600;">Python</span>
                <span style="padding: 8px 16px; background: linear-gradient(135deg, #dbeafe, #e0f2fe); color: #0c4a6e; border-radius: 20px; font-size: 12px; font-weight: 600;">Machine Learning</span>
                <span style="padding: 8px 16px; background: linear-gradient(135deg, #dbeafe, #e0f2fe); color: #0c4a6e; border-radius: 20px; font-size: 12px; font-weight: 600;">Data Science</span>
                <span style="padding: 8px 16px; background: linear-gradient(135deg, #dbeafe, #e0f2fe); color: #0c4a6e; border-radius: 20px; font-size: 12px; font-weight: 600;">Deep Learning</span>
                <span style="padding: 8px 16px; background: linear-gradient(135deg, #dbeafe, #e0f2fe); color: #0c4a6e; border-radius: 20px; font-size: 12px; font-weight: 600;">TensorFlow</span>
                <span style="padding: 8px 16px; background: linear-gradient(135deg, #dbeafe, #e0f2fe); color: #0c4a6e; border-radius: 20px; font-size: 12px; font-weight: 600;">Research</span>
            </div>
        </div>
    </div>
    </div>

    <!-- Tab Content: Security -->
    <div id="content-security" style="display: none;">

    <div class="card">
        <div style="padding: 32px; color: var(--text-primary);">
            <h3 style="font-size: 16px; font-weight: 700; color: var(--text-primary); margin: 0 0 24px 0; display: flex; align-items: center; gap: 8px;">
                <span style="width: 4px; height: 20px; background: linear-gradient(135deg, #f59e0b, #fbbf24); border-radius: 2px;"></span>
                <i class="fas fa-lock"></i> Ubah Kata Sandi
            </h3>

            <form id="passwordForm" method="POST" action="{{ route('dosen.profile.change-password') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 24px;">
                @csrf
                
                <div>
                    <label style="display: block; font-size: 12px; font-weight: 700; color: var(--text-secondary); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Kata Sandi Lama <span style="color: #ef4444;">*</span></label>
                    <div style="position: relative;">
                        <input type="password" name="old_password" id="oldPassword" placeholder="Masukkan kata sandi lama" style="width: 100%; padding: 12px; border: 2px solid var(--input-border); border-radius: 10px; font-size: 14px; transition: all 0.3s ease; @error('old_password') border-color: #ef4444; @enderror" onmouseover="this.style.borderColor='#cbd5e1'" onmouseout="this.style.borderColor='var(--input-border)'" onfocus="this.style.borderColor='#f59e0b'; this.style.boxShadow='0 0 0 3px rgba(245, 158, 11, 0.1)'" onblur="this.style.borderColor='var(--input-border)'; this.style.boxShadow='none'">
                        <i class="fas fa-eye-slash" onclick="togglePasswordVisibility(this)" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: var(--text-secondary); cursor: pointer;"></i>
                    </div>
                    @error('old_password')<span style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>@enderror
                </div>

                <div>
                    <label style="display: block; font-size: 12px; font-weight: 700; color: var(--text-secondary); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Kata Sandi Baru <span style="color: #ef4444;">*</span></label>
                    <div style="position: relative;">
                        <input type="password" name="password" id="newPassword" placeholder="Masukkan kata sandi baru (min 6 karakter)" style="width: 100%; padding: 12px; border: 2px solid var(--input-border); border-radius: 10px; font-size: 14px; transition: all 0.3s ease; @error('password') border-color: #ef4444; @enderror" onmouseover="this.style.borderColor='#cbd5e1'" onmouseout="this.style.borderColor='var(--input-border)'" onfocus="this.style.borderColor='#f59e0b'; this.style.boxShadow='0 0 0 3px rgba(245, 158, 11, 0.1)'" onblur="this.style.borderColor='var(--input-border)'; this.style.boxShadow='none'">
                        <i class="fas fa-eye-slash" onclick="togglePasswordVisibility(this)" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: var(--text-secondary); cursor: pointer;"></i>
                    </div>
                    @error('password')<span style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>@enderror
                </div>

                <div>
                    <label style="display: block; font-size: 12px; font-weight: 700; color: var(--text-secondary); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Konfirmasi Kata Sandi <span style="color: #ef4444;">*</span></label>
                    <div style="position: relative;">
                        <input type="password" name="password_confirmation" id="confirmPassword" placeholder="Konfirmasi kata sandi baru" style="width: 100%; padding: 12px; border: 2px solid var(--input-border); border-radius: 10px; font-size: 14px; transition: all 0.3s ease;" onmouseover="this.style.borderColor='#cbd5e1'" onmouseout="this.style.borderColor='var(--input-border)'" onfocus="this.style.borderColor='#f59e0b'; this.style.boxShadow='0 0 0 3px rgba(245, 158, 11, 0.1)'" onblur="this.style.borderColor='var(--input-border)'; this.style.boxShadow='none'">
                        <i class="fas fa-eye-slash" onclick="togglePasswordVisibility(this)" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: var(--text-secondary); cursor: pointer;"></i>
                    </div>
                </div>
            </form>

            <!-- Info Box -->
            <div style="padding: 16px; background: linear-gradient(135deg, #fef3c7, #fde68a); border-radius: 10px; border-left: 4px solid #f59e0b; margin-bottom: 24px;">
                <p style="margin: 0; color: #78350f; font-size: 13px;">
                    <i class="fas fa-info-circle"></i> Kata sandi harus minimal 6 karakter dan mengandung kombinasi huruf dan angka untuk keamanan maksimal.
                </p>
            </div>

            <!-- Action Buttons -->
            <div style="display: flex; gap: 12px;">
                <button type="reset" form="passwordForm" style="padding: 12px 28px; background: var(--bg-secondary, #f3f4f6); color: var(--text-primary, #374151); border: none; border-radius: 10px; font-weight: 600; cursor: pointer; transition: all 0.2s ease; font-size: 14px;" onmouseover="this.style.opacity='0.8'; this.style.transform='translateY(-2px)'" onmouseout="this.style.opacity='1'; this.style.transform='translateY(0)'">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="submit" form="passwordForm" style="padding: 12px 28px; background: linear-gradient(135deg, #f59e0b, #fbbf24); color: white; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; font-size: 14px;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(245, 158, 11, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                    <i class="fas fa-check"></i> Ubah Kata Sandi
                </button>
            </div>
        </div>
    </div>
    </div>

    <!-- Camera Modal -->
    <div id="cameraModal" class="camera-modal">
        <div class="camera-modal-content">
            <!-- Modal Header -->
            <div class="camera-modal-header">
                <span>📷 Ambil Foto Profil</span>
                <button class="camera-modal-close" onclick="closeCameraModal()">✕</button>
            </div>

            <!-- Video Stream (MAIN) -->
            <video id="cameraVideo" playsinline autoplay style="display: none;"></video>

            <!-- Canvas for capture -->
            <canvas id="captureCanvas" style="display: none;"></canvas>

            <!-- Captured Photo Preview -->
            <img id="capturedPhoto" src="" alt="Captured" style="display: none; width: 100%; border-radius: 8px; margin-bottom: 12px;">

            <!-- Live Camera Controls -->
            <div id="liveControls" class="camera-modal-controls">
                <button class="camera-btn btn-capture" onclick="capturePhoto()">📸 Potret</button>
                <button class="camera-btn btn-cancel" onclick="closeCameraModal()">Batal</button>
            </div>

            <!-- Capture Confirmation Controls -->
            <div id="confirmPhotoButtons" class="camera-modal-controls" style="display: none;">
                <button class="camera-btn btn-retake" onclick="retakePhoto()">🔄 Ulangi</button>
                <button class="camera-btn btn-use" onclick="confirmCapturedPhoto()">✓ Gunakan</button>
            </div>
        </div>
    </div>

    <style>
        :root {
            --bg-primary: #ffffff;
            --bg-secondary: #f8fafc;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --border-color: #e2e8f0;
            --card-shadow: rgba(0, 0, 0, 0.08);
            --hero-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --input-border: #e2e8f0;
            --input-focus-shadow: rgba(102, 126, 234, 0.1);
        }

        html, body {
            background: var(--bg-primary);
            color: var(--text-primary);
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* ===== DARK MODE SUPPORT ===== */
        html.dark-mode {
            --bg-primary: #0f172a;
            --bg-secondary: #1e293b;
            --text-primary: #f1f5f9;
            --text-secondary: #cbd5e1;
            --border-color: #334155;
            --card-shadow: rgba(0, 0, 0, 0.3);
            --hero-gradient: linear-gradient(135deg, #4c1d95 0%, #581c87 100%);
            --input-border: #334155;
            --input-focus-shadow: rgba(102, 126, 234, 0.2);
        }

        html.dark-mode .card {
            background: var(--bg-secondary) !important;
            border-color: var(--border-color) !important;
            box-shadow: 0 2px 8px var(--card-shadow) !important;
        }

        /* Hero Section Dark Mode */
        html.dark-mode #heroSection {
            background: var(--hero-gradient) !important;
        }

        html.dark-mode #heroSection h1,
        html.dark-mode #heroSection p {
            color: white !important;
        }

        /* Tabs Dark Mode */
        html.dark-mode button[onclick*="switchTab"] {
            color: var(--text-secondary) !important;
            border-bottom-color: transparent !important;
        }

        html.dark-mode button[onclick*="switchTab"][style*="border-bottom: 3px solid #667eea"] {
            color: #667eea !important;
            border-bottom-color: #667eea !important;
        }

        /* Input Fields Dark Mode */
        html.dark-mode input[type="text"],
        html.dark-mode input[type="email"],
        html.dark-mode input[type="tel"],
        html.dark-mode input[type="password"],
        html.dark-mode select,
        html.dark-mode textarea {
            background: var(--bg-primary) !important;
            color: var(--text-primary) !important;
            border-color: var(--input-border) !important;
        }

        html.dark-mode input:hover,
        html.dark-mode select:hover,
        html.dark-mode textarea:hover {
            border-color: var(--text-secondary) !important;
        }

        html.dark-mode input:focus,
        html.dark-mode select:focus,
        html.dark-mode textarea:focus {
            border-color: #667eea !important;
            box-shadow: 0 0 0 3px var(--input-focus-shadow) !important;
        }

        html.dark-mode input[readonly] {
            background: var(--bg-secondary) !important;
            cursor: not-allowed;
        }

        /* Labels Dark Mode */
        html.dark-mode label {
            color: var(--text-primary) !important;
        }

        /* Profile Info Cards Dark Mode */
        html.dark-mode [style*="background: linear-gradient(135deg, #dbeafe"] {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.2), rgba(224, 242, 254, 0.1)) !important;
        }

        html.dark-mode [style*="background: linear-gradient(135deg, #d1fae5"] {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(167, 243, 208, 0.1)) !important;
        }

        html.dark-mode [style*="background: linear-gradient(135deg, #fef08a"] {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.2), rgba(253, 230, 138, 0.1)) !important;
        }

        html.dark-mode [style*="background: linear-gradient(135deg, #f3e8ff"] {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.2), rgba(237, 233, 254, 0.1)) !important;
        }

        /* Achievement Cards Dark Mode */
        html.dark-mode [style*="background: linear-gradient(135deg, #fef3c7"] {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.2), rgba(253, 230, 138, 0.1)) !important;
        }

        html.dark-mode [style*="background: linear-gradient(135deg, #dcfce7"] {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(187, 247, 208, 0.1)) !important;
        }

        html.dark-mode [style*="color: #78350f"] {
            color: #fbbf24 !important;
        }

        html.dark-mode [style*="color: #065f46"] {
            color: #86efac !important;
        }

        html.dark-mode [style*="color: #0c4a6e"] {
            color: #93c5fd !important;
        }

        html.dark-mode [style*="color: #4c1d95"] {
            color: #d8b4fe !important;
        }

        /* Badges Dark Mode */
        html.dark-mode span[style*="background: linear-gradient(135deg, #dbeafe"] {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.3), rgba(96, 165, 250, 0.3)) !important;
            color: #93c5fd !important;
        }

        /* Button Dark Mode */
        html.dark-mode button[onclick*="saveProfile"],
        html.dark-mode button[onclick*="changePassword"] {
            background: linear-gradient(135deg, #667eea, #764ba2) !important;
            color: white !important;
        }

        html.dark-mode button[onclick*="resetForm"],
        html.dark-mode button[onclick*="resetPasswordForm"],
        html.dark-mode button[onclick*="closeMessageModal"],
        html.dark-mode button[onclick*="closeStudentModal"],
        html.dark-mode button[onclick*="closeCameraModal"] {
            background: var(--bg-secondary) !important;
            color: var(--text-primary) !important;
        }

        /* Modal Dark Mode */
        html.dark-mode #cameraModal {
            background: rgba(0, 0, 0, 0.7) !important;
        }

        html.dark-mode #cameraModal > div {
            background: var(--bg-secondary) !important;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5) !important;
        }

        html.dark-mode #cameraModal h2 {
            color: var(--text-primary) !important;
        }

        html.dark-mode #cameraModal button {
            background: var(--btn-bg, linear-gradient(135deg, #667eea, #764ba2)) !important;
            color: white !important;
        }

        html.dark-mode #cameraModal input,
        html.dark-mode #cameraModal p {
            color: var(--text-primary) !important;
        }

        /* Photo Button Dark Mode */
        html.dark-mode button[onclick*="togglePhotoButtons"],
        html.dark-mode button[onclick*="openCameraModal"],
        html.dark-mode button[onclick*="removePhoto"] {
            background: var(--btn-bg, linear-gradient(135deg, #667eea, #764ba2)) !important;
            color: white !important;
        }

        /* Eye Icon Toggle Dark Mode */
        html.dark-mode i[onclick*="togglePasswordVisibility"] {
            color: var(--text-secondary) !important;
        }

        html.dark-mode i[onclick*="togglePasswordVisibility"]:hover {
            color: var(--text-primary) !important;
        }

        /* Form Sections Dark Mode */
        html.dark-mode hr {
            border-color: var(--border-color) !important;
        }

        html.dark-mode [style*="background: linear-gradient(135deg, #f0fdf4"] {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(220, 252, 231, 0.1)) !important;
            border-left-color: rgba(16, 185, 129, 0.5) !important;
        }

        html.dark-mode [style*="color: #065f46"] {
            color: #86efac !important;
        }

        html.dark-mode [style*="color: #059669"] {
            color: #6ee7b7 !important;
        }

        h1, h2, h3, h4, h5, h6 {
            color: var(--text-primary);
            transition: color 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Camera Modal Styles */
        .camera-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.9);
            z-index: 1001;
            align-items: center;
            justify-content: center;
        }

        .camera-modal.active {
            display: flex;
        }

        .camera-modal-content {
            background: #0f172a;
            border-radius: 12px;
            padding: 20px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        }

        html.dark-mode .camera-modal-content {
            background: #1e293b;
        }

        .camera-modal-header {
            font-size: 16px;
            font-weight: 700;
            color: #f1f5f9;
            margin-bottom: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .camera-modal-close {
            background: none;
            border: none;
            color: #e2e8f0;
            font-size: 24px;
            cursor: pointer;
            padding: 0;
            width: 32px;
            height: 32px;
        }

        .camera-modal-close:hover {
            opacity: 0.8;
        }

        #cameraVideo {
            width: 100%;
            height: 400px;
            background: #000;
            border-radius: 8px;
            object-fit: cover;
            margin-bottom: 12px;
        }

        #capturedPhoto {
            width: 100%;
            height: auto;
            border-radius: 8px;
            margin-bottom: 12px;
            object-fit: cover;
        }

        .camera-modal-controls {
            display: flex;
            gap: 8px;
        }

        .camera-btn {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .btn-capture {
            background: #3b82f6;
            color: white;
        }

        .btn-capture:hover {
            background: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        .btn-retake {
            background: #6b7280;
            color: white;
        }

        .btn-retake:hover {
            background: #4b5563;
        }

        .btn-use {
            background: #10b981;
            color: white;
        }

        .btn-use:hover {
            background: #059669;
        }

        .btn-cancel {
            background: #e2e8f0;
            color: #1e293b;
        }

        .btn-cancel:hover {
            background: #cbd5e1;
        }

        #captureCanvas {
            display: none;
        }
    
    
    </style>

    <script>
        let stream = null;
        let originalPhotoUrl = null;

        // Toggle photo buttons visibility
        function togglePhotoButtons() {
            const container = document.getElementById('photoButtonsContainer');
            if (container.style.display === 'none') {
                container.style.display = 'flex';
            } else {
                container.style.display = 'none';
            }
        }

        // Close photo buttons when clicking outside
        document.addEventListener('click', function(event) {
            const photoContainer = event.target.closest('[style*="text-align: center"]');
            const photoButtons = document.getElementById('photoButtonsContainer');
            
            if (!photoContainer && photoButtons.style.display === 'flex') {
                photoButtons.style.display = 'none';
            }
        });

        // Switch tabs
        function switchTab(tabName) {
            // Hide all content
            document.querySelectorAll('[id^="content-"]').forEach(el => {
                el.style.display = 'none';
            });
            // Show selected content
            document.getElementById('content-' + tabName).style.display = 'block';

            // Update active tab
            document.querySelectorAll('[id^="tab-"]').forEach(el => {
                el.style.color = '#94a3b8';
                el.style.borderBottomColor = 'transparent';
            });
            document.getElementById('tab-' + tabName).style.color = '#667eea';
            document.getElementById('tab-' + tabName).style.borderBottomColor = '#667eea';
        }

        // Open camera modal
        function openCameraModal() {
            const modal = document.getElementById('cameraModal');
            modal.classList.add('active');
            
            const video = document.getElementById('cameraVideo');
            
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
                video.style.display = 'block';
                document.getElementById('liveControls').style.display = 'flex';
            })
            .catch(error => {
                console.error('✗ Camera access denied:', error);
                alert('Kamera tidak dapat diakses. Silakan periksa izin kamera di pengaturan.');
                closeCameraModal();
                document.getElementById('photoInput').click();
            });
        }

        // Close camera modal
        function closeCameraModal() {
            const modal = document.getElementById('cameraModal');
            const video = document.getElementById('cameraVideo');
            
            if (video.srcObject) {
                video.srcObject.getTracks().forEach(track => track.stop());
                video.srcObject = null;
            }
            
            modal.classList.remove('active');
            video.style.display = 'none';
            document.getElementById('capturedPhoto').style.display = 'none';
            document.getElementById('liveControls').style.display = 'flex';
            document.getElementById('confirmPhotoButtons').style.display = 'none';
        }

        // Capture photo
        function capturePhoto() {
            const video = document.getElementById('cameraVideo');
            const canvas = document.getElementById('captureCanvas');
            const ctx = canvas.getContext('2d');
            
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            ctx.drawImage(video, 0, 0);
            
            console.log('✓ Photo captured: ' + canvas.width + 'x' + canvas.height);
            
            const photoDataUrl = canvas.toDataURL('image/jpeg');
            
            // Hide video, show photo preview
            video.style.display = 'none';
            const photoImg = document.getElementById('capturedPhoto');
            photoImg.src = photoDataUrl;
            photoImg.style.display = 'block';
            
            // Switch buttons
            document.getElementById('liveControls').style.display = 'none';
            document.getElementById('confirmPhotoButtons').style.display = 'flex';
            
            // Stop camera stream
            if (video.srcObject) {
                video.srcObject.getTracks().forEach(track => track.stop());
            }
        }

        // Retake photo
        function retakePhoto() {
            const video = document.getElementById('cameraVideo');
            document.getElementById('capturedPhoto').style.display = 'none';
            document.getElementById('confirmPhotoButtons').style.display = 'none';
            video.style.display = 'block';
            document.getElementById('liveControls').style.display = 'flex';
            
            // Restart camera
            navigator.mediaDevices.getUserMedia({
                video: { 
                    facingMode: 'user',
                    width: { ideal: 640 },
                    height: { ideal: 480 }
                }
            })
            .then(stream => {
                video.srcObject = stream;
                video.stream = stream;
            })
            .catch(error => {
                console.error('Error restarting camera:', error);
            });
        }

        // Confirm and upload captured photo
        function confirmCapturedPhoto() {
            const canvas = document.getElementById('captureCanvas');
            const dataUrl = canvas.toDataURL('image/jpeg', 0.95);
            
            // Store the preview URL for potential revert
            const previewUrl = dataUrl;
            
            // LANGSUNG tampilkan foto sebagai preview
            document.getElementById('profileImage').src = previewUrl;
            document.getElementById('profileImageEdit').src = previewUrl;
            showNotification('📸 Foto dipilih! Sedang menyimpan ke database...', 'info');
            
            // Close modal
            closeCameraModal();
            
            // Convert canvas to blob dan upload ke backend
            canvas.toBlob(function(blob) {
                // Validate blob size
                if (blob.size > 2048000) {
                    showNotification('❌ Ukuran file terlalu besar (max 2MB)', 'error');
                    console.error('Blob size too large:', blob.size);
                    return;
                }

                const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
                const formData = new FormData();
                const timestamp = Date.now();
                formData.append('avatar', blob, 'captured_photo_' + timestamp + '.jpg');
                formData.append('_token', csrfToken);
                
                console.log('📤 Starting upload...', {
                    blob_size: blob.size,
                    timestamp: timestamp
                });
                
                fetch('{{ route("dosen.profile.upload-avatar") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    console.log('📥 Server response received', {
                        status: response.status,
                        ok: response.ok,
                        headers: Object.fromEntries(response.headers)
                    });
                    
                    if (!response.ok) {
                        throw new Error('HTTP error ' + response.status);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('✓ Response JSON parsed:', data);
                    
                    if (!data) {
                        throw new Error('Empty response from server');
                    }
                    
                    if (data.success && data.avatar_url) {
                        const newAvatarUrl = data.avatar_url;
                        console.log('✓ Valid success response received', {
                            filename: data.filename,
                            avatar_url: newAvatarUrl
                        });
                        
                        // CRITICAL: Update dengan URL dari database
                        console.log('🔄 Updating image source to database URL...');
                        document.getElementById('profileImage').src = newAvatarUrl;
                        document.getElementById('profileImageEdit').src = newAvatarUrl;
                        
                        // Verify image loaded from new URL
                        const testImg = new Image();
                        testImg.onload = function() {
                            console.log('✓ Database URL image loaded successfully');
                            showNotification('✓ Foto profil berhasil disimpan ke database!', 'success');
                        };
                        testImg.onerror = function() {
                            console.error('⚠ Warning: Database URL image failed to load');
                            console.error('URL that failed:', newAvatarUrl);
                            showNotification('⚠ Foto tersimpan tapi ada masalah menampilkan', 'warning');
                        };
                        testImg.src = newAvatarUrl;
                        
                    } else {
                        throw new Error(data.message || 'Unknown error from server');
                    }
                })
                .catch(error => {
                    console.error('❌ Upload failed:', error);
                    console.error('Error details:', {
                        message: error.message,
                        stack: error.stack
                    });
                    showNotification('❌ Gagal menyimpan: ' + error.message, 'error');
                    
                    // Revert to preview (temporary) so user knows something went wrong
                    setTimeout(() => {
                        console.log('Keeping preview image for user...');
                    }, 2000);
                });
            }, 'image/jpeg', 0.95);
        }

        // Handle photo upload from gallery
        function handlePhotoUpload(event) {
            const file = event.target.files[0];
            if (file) {
                // Validate file type and size
                const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
                const maxSize = 2 * 1024 * 1024; // 2MB

                if (!validTypes.includes(file.type)) {
                    showNotification('❌ Tipe file tidak didukung. Gunakan JPG, PNG, atau GIF', 'error');
                    event.target.value = '';
                    return;
                }

                if (file.size > maxSize) {
                    showNotification('❌ Ukuran file terlalu besar (max 2MB)', 'error');
                    event.target.value = '';
                    return;
                }

                // Preview immediately
                const reader = new FileReader();
                reader.onload = function(e) {
                    const previewUrl = e.target.result;
                    document.getElementById('profileImage').src = previewUrl;
                    document.getElementById('profileImageEdit').src = previewUrl;
                    showNotification('📸 Foto dipilih! Sedang menyimpan ke database...', 'info');
                };
                reader.readAsDataURL(file);

                // Upload to backend
                const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
                const formData = new FormData();
                formData.append('avatar', file);
                formData.append('_token', csrfToken);
                
                console.log('📤 Starting gallery upload...', {
                    file_name: file.name,
                    file_size: file.size,
                    file_type: file.type
                });
                
                fetch('{{ route("dosen.profile.upload-avatar") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    console.log('📥 Server response received', {
                        status: response.status,
                        ok: response.ok
                    });
                    
                    if (!response.ok) {
                        throw new Error('HTTP error ' + response.status);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('✓ Response JSON parsed:', data);
                    
                    if (!data) {
                        throw new Error('Empty response from server');
                    }
                    
                    if (data.success && data.avatar_url) {
                        const newAvatarUrl = data.avatar_url;
                        console.log('✓ Valid success response received', {
                            filename: data.filename,
                            avatar_url: newAvatarUrl
                        });
                        
                        // CRITICAL: Update dengan URL dari database
                        console.log('🔄 Updating image source to database URL...');
                        document.getElementById('profileImage').src = newAvatarUrl;
                        document.getElementById('profileImageEdit').src = newAvatarUrl;
                        
                        // Verify image loaded from new URL
                        const testImg = new Image();
                        testImg.onload = function() {
                            console.log('✓ Database URL image loaded successfully');
                            showNotification('✓ Foto profil berhasil disimpan ke database!', 'success');
                        };
                        testImg.onerror = function() {
                            console.error('⚠ Warning: Database URL image failed to load');
                            console.error('URL that failed:', newAvatarUrl);
                            showNotification('⚠ Foto tersimpan tapi ada masalah menampilkan', 'warning');
                        };
                        testImg.src = newAvatarUrl;
                        
                    } else {
                        throw new Error(data.message || 'Unknown error from server');
                    }
                })
                .catch(error => {
                    console.error('❌ Upload failed:', error);
                    console.error('Error details:', {
                        message: error.message,
                        stack: error.stack
                    });
                    showNotification('❌ Gagal menyimpan: ' + error.message, 'error');
                })
                .finally(() => {
                    event.target.value = '';
                    togglePhotoButtons();
                });

            }
        }

        // Remove photo
        function removePhoto() {
            if (confirm('Yakin ingin menghapus foto profil?')) {
                // For now, just update to generated avatar
                const dosenName = document.querySelector('h1')?.textContent || 'Dosen';
                const defaultAvatar = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(dosenName) + '&size=200&background=3b82f6&color=fff';
                document.getElementById('profileImage').src = defaultAvatar;
                document.getElementById('profileImageEdit').src = defaultAvatar;
                showNotification('Foto profil dihapus', 'info');
            }
        }

        // Toggle password visibility
        function togglePasswordVisibility(icon) {
            const input = icon.previousElementSibling;
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }

        // Show notification
        function showNotification(message, type) {
            const bgColor = type === 'success' ? '#d1fae5' : type === 'error' ? '#fee2e2' : '#dbeafe';
            const textColor = type === 'success' ? '#065f46' : type === 'error' ? '#991b1b' : '#1e40af';
            const icon = type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle';

            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${bgColor};
                color: ${textColor};
                padding: 16px 24px;
                border-radius: 10px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                z-index: 2000;
                display: flex;
                align-items: center;
                gap: 12px;
                animation: slideIn 0.3s ease;
                font-weight: 600;
            `;
            notification.innerHTML = `<i class="fas ${icon}"></i> <span>${message}</span>`;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transition = 'opacity 0.3s ease';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        // Initialize page
        window.addEventListener('DOMContentLoaded', function() {
            document.getElementById('dosenName').textContent = document.getElementById('fullname').value;
            document.getElementById('dosenDepartment').textContent = document.getElementById('department').value;
            document.getElementById('dosenNip').textContent = document.getElementById('nip').value;
        });
    </script>
@endsection
