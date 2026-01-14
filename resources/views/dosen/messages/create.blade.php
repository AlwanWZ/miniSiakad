@extends('layouts.dosen')

@section('title', 'Kirim Pesan')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="page-header mb-4" style="margin-bottom: 32px;">
        <h1 style="color: #0f172a; margin-bottom: 8px; transition: color 0.3s ease;">Kirim Pesan ke Mahasiswa</h1>
        <p style="color: #64748b; font-size: 15px; margin: 0; transition: color 0.3s ease;">Hubungi mahasiswa Anda dengan pesan penting</p>
    </div>

    <!-- Form Card -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card" style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(59, 130, 246, 0.03)); border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15); border: 1px solid rgba(59, 130, 246, 0.2); transition: all 0.3s ease;">
                <div style="background: linear-gradient(135deg, #06b6d4, #22d3ee); padding: 24px; color: white; border-bottom: 2px solid rgba(6, 182, 212, 0.3);">
                    <h5 style="margin: 0; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-envelope"></i>Detail Pesan
                    </h5>
                </div>
                <div style="padding: 32px;">
                    @if(isset($errors) && count($errors) > 0)
                        <div style="background: #fee2e2; color: #991b1b; padding: 16px; border-radius: 8px; margin-bottom: 24px; border-left: 4px solid #ef4444;">
                            <strong>Terjadi kesalahan:</strong>
                            <ul style="margin: 8px 0 0 0; padding-left: 20px;">
                                @foreach($errors as $error)
                                    <li style="margin-top: 4px;">{{ is_array($error) ? implode(', ', $error) : $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('success'))
                        <div style="background: #dcfce7; color: #166534; padding: 16px; border-radius: 8px; margin-bottom: 24px; border-left: 4px solid #10b981;">
                            <strong>✓ {{ session('success') }}</strong>
                        </div>
                    @endif

                    @if(session('warning'))
                        <div style="background: #fef3c7; color: #92400e; padding: 16px; border-radius: 8px; margin-bottom: 24px; border-left: 4px solid #f59e0b;">
                            <strong>⚠ {{ session('warning') }}</strong>
                        </div>
                    @endif

                    @if(session('error'))
                        <div style="background: #fee2e2; color: #991b1b; padding: 16px; border-radius: 8px; margin-bottom: 24px; border-left: 4px solid #ef4444;">
                            <strong>✕ {{ session('error') }}</strong>
                        </div>
                    @endif

                    <form action="{{ route('dosen.messages.store') }}" method="POST" novalidate>
                        @csrf

                        <!-- Tipe Penerima -->
                        <div style="margin-bottom: 28px;">
                            <label style="display: block; font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 10px; transition: color 0.3s ease;">
                                <i class="fas fa-users" style="color: #06b6d4; margin-right: 8px;"></i>Tipe Penerima <span style="color: #ef4444;">*</span>
                            </label>
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px;">
                                <label style="cursor: pointer; padding: 12px; border: 2px solid #cffafe; border-radius: 8px; background: #f0f9fa; transition: all 0.2s ease; display: flex; align-items: center; gap: 8px;" onmouseover="this.style.borderColor='#a5f3fc'; this.style.background='#ecf9fb'" onmouseout="this.style.borderColor='#cffafe'; this.style.background='#f0f9fa'">
                                    <input type="radio" name="recipient_type" value="student" {{ old('recipient_type') == 'student' ? 'checked' : '' }} onchange="toggleRecipientType()" style="width: 18px; height: 18px; cursor: pointer;" required>
                                    <span style="font-weight: 600; color: #0f172a; flex: 1;">Mahasiswa Tertentu</span>
                                </label>
                                <label style="cursor: pointer; padding: 12px; border: 2px solid #cffafe; border-radius: 8px; background: #f0f9fa; transition: all 0.2s ease; display: flex; align-items: center; gap: 8px;" onmouseover="this.style.borderColor='#a5f3fc'; this.style.background='#ecf9fb'" onmouseout="this.style.borderColor='#cffafe'; this.style.background='#f0f9fa'">
                                    <input type="radio" name="recipient_type" value="class" {{ old('recipient_type') == 'class' ? 'checked' : '' }} onchange="toggleRecipientType()" style="width: 18px; height: 18px; cursor: pointer;" required>
                                    <span style="font-weight: 600; color: #0f172a; flex: 1;">Satu Kelas</span>
                                </label>
                                <label style="cursor: pointer; padding: 12px; border: 2px solid #cffafe; border-radius: 8px; background: #f0f9fa; transition: all 0.2s ease; display: flex; align-items: center; gap: 8px;" onmouseover="this.style.borderColor='#a5f3fc'; this.style.background='#ecf9fb'" onmouseout="this.style.borderColor='#cffafe'; this.style.background='#f0f9fa'">
                                    <input type="radio" name="recipient_type" value="all" {{ old('recipient_type') == 'all' || !old('recipient_type') ? 'checked' : '' }} onchange="toggleRecipientType()" style="width: 18px; height: 18px; cursor: pointer;" required>
                                    <span style="font-weight: 600; color: #0f172a; flex: 1;">Semua Mahasiswa</span>
                                </label>
                            </div>
                        </div>

                        <!-- Pilih Mahasiswa -->
                        <div style="margin-bottom: 28px; display: none;" id="studentSelect">
                            <label for="recipient_id" style="display: block; font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 10px; transition: color 0.3s ease;">
                                <i class="fas fa-user" style="color: #06b6d4; margin-right: 8px;"></i>Pilih Mahasiswa
                            </label>
                            <select class="form-select" id="recipient_id" name="recipient_id" style="width: 100%; padding: 12px 14px; border: 2px solid #cffafe; border-radius: 8px; font-size: 14px; background: #f0f9fa; color: #0f172a; transition: all 0.2s ease; font-weight: 500;" onmouseover="this.style.borderColor='#a5f3fc'; this.style.background='#ecf9fb'" onmouseout="this.style.borderColor='#cffafe'; this.style.background='#f0f9fa'" onfocus="this.style.borderColor='#06b6d4'; this.style.boxShadow='0 0 0 3px rgba(6, 182, 212, 0.15)'; this.style.background='#ecf9fb'" onblur="this.style.borderColor='#cffafe'; this.style.boxShadow='none'; this.style.background='#f0f9fa'">
                                <option value="">-- Pilih Mahasiswa --</option>
                                @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ old('recipient_id') == $student->id ? 'selected' : '' }}>{{ $student->name }} ({{ $student->nim ?? 'N/A' }})</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Pilih Kelas -->
                        <div style="margin-bottom: 28px; display: none;" id="classSelect">
                            <label for="course_id" style="display: block; font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 10px; transition: color 0.3s ease;">
                                <i class="fas fa-book" style="color: #06b6d4; margin-right: 8px;"></i>Pilih Mata Kuliah
                            </label>
                            <select class="form-select" id="course_id" name="course_id" style="width: 100%; padding: 12px 14px; border: 2px solid #cffafe; border-radius: 8px; font-size: 14px; background: #f0f9fa; color: #0f172a; transition: all 0.2s ease; font-weight: 500;" onmouseover="this.style.borderColor='#a5f3fc'; this.style.background='#ecf9fb'" onmouseout="this.style.borderColor='#cffafe'; this.style.background='#f0f9fa'" onfocus="this.style.borderColor='#06b6d4'; this.style.boxShadow='0 0 0 3px rgba(6, 182, 212, 0.15)'; this.style.background='#ecf9fb'" onblur="this.style.borderColor='#cffafe'; this.style.boxShadow='none'; this.style.background='#f0f9fa'">
                                <option value="">-- Pilih Mata Kuliah --</option>
                                @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>{{ $course->code }} - {{ $course->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Pesan -->
                        <div style="margin-bottom: 28px;">
                            <label for="message" style="display: block; font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 10px; transition: color 0.3s ease;">
                                <i class="fas fa-message" style="color: #06b6d4; margin-right: 8px;"></i>Pesan
                            </label>
                            <textarea class="form-control" id="message" name="message" rows="6" placeholder="Ketik pesan Anda di sini..." style="width: 100%; padding: 12px 14px; border: 2px solid #cffafe; border-radius: 8px; font-size: 14px; background: #f0f9fa; color: #0f172a; transition: all 0.2s ease; font-weight: 500; resize: vertical;" required onmouseover="this.style.borderColor='#a5f3fc'; this.style.background='#ecf9fb'" onmouseout="this.style.borderColor='#cffafe'; this.style.background='#f0f9fa'" onfocus="this.style.borderColor='#06b6d4'; this.style.boxShadow='0 0 0 3px rgba(6, 182, 212, 0.15)'; this.style.background='#ecf9fb'" onblur="this.style.borderColor='#cffafe'; this.style.boxShadow='none'; this.style.background='#f0f9fa'">{{ old('message') }}</textarea>
                        </div>

                        <!-- Preview -->
                        <div style="background: linear-gradient(135deg, rgba(6, 182, 212, 0.05), rgba(34, 197, 94, 0.05)); padding: 20px; border-radius: 10px; margin-bottom: 28px; border: 1px solid rgba(6, 182, 212, 0.15);" id="preview">
                            <h6 style="font-weight: 700; margin-bottom: 16px; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                                <i class="fas fa-eye" style="color: #06b6d4;"></i>Pratinjau Pesan
                            </h6>
                            <div style="font-size: 14px; line-height: 1.6; color: #64748b;">
                                <p style="color: #94a3b8;">Pratinjau akan ditampilkan di sini...</p>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div style="display: flex; gap: 12px;">
                            <button type="submit" class="btn btn-primary btn-lg flex-grow-1" style="flex: 1; padding: 14px 24px; font-size: 15px; display: flex; align-items: center; justify-content: center; gap: 8px; background: linear-gradient(135deg, #06b6d4, #22d3ee); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 700; box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3); transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 8px 16px rgba(6, 182, 212, 0.5)'; this.style.transform='translateY(-2px)'; this.style.background='linear-gradient(135deg, #22d3ee, #06b6d4)'" onmouseout="this.style.boxShadow='0 4px 12px rgba(6, 182, 212, 0.3)'; this.style.transform='translateY(0)'; this.style.background='linear-gradient(135deg, #06b6d4, #22d3ee)'" onclick="submitForm(event)">
                                <i class="fas fa-send"></i>Kirim Pesan
                            </button>
                            <a href="{{ route('dosen.messages.index') }}" class="btn btn-outline-secondary btn-lg" style="padding: 14px 24px; font-size: 15px; display: flex; align-items: center; justify-content: center; gap: 8px; background: white; color: #64748b; border: 2px solid #e2e8f0; border-radius: 8px; text-decoration: none; cursor: pointer; font-weight: 700; transition: all 0.3s ease;" onmouseover="this.style.borderColor='#cbd5e1'; this.style.background='#f8fafc'" onmouseout="this.style.borderColor='#e2e8f0'; this.style.background='white'">
                                <i class="fas fa-arrow-left"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Cards -->
        <div class="col-lg-4">
            <div class="card" style="background: linear-gradient(135deg, #fef3c7, #fef08a); border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2); border: 1px solid rgba(245, 158, 11, 0.3); margin-bottom: 20px; transition: all 0.3s ease;">
                <div style="background: linear-gradient(135deg, #f59e0b, #fbbf24); padding: 16px; color: white; border-bottom: 1px solid rgba(245, 158, 11, 0.2);">
                    <h6 style="margin: 0; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-lightbulb"></i>Tips
                    </h6>
                </div>
                <div style="padding: 16px;">
                    <ul style="margin: 0; padding-left: 20px; font-size: 13px; color: #92400e;">
                        <li style="margin-bottom: 10px;">Tulis pesan yang jelas dan ringkas</li>
                        <li style="margin-bottom: 10px;">Gunakan bahasa yang profesional</li>
                        <li style="margin-bottom: 10px;">Pesan akan langsung diterima mahasiswa</li>
                        <li style="margin-bottom: 10px;">Mahasiswa akan dapat notifikasi</li>
                        <li>Maksimal karakter tidak terbatas</li>
                    </ul>
                </div>
            </div>

            <div class="card" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2); border: 1px solid rgba(59, 130, 246, 0.3); transition: all 0.3s ease;">
                <div style="background: linear-gradient(135deg, #06b6d4, #22d3ee); padding: 16px; color: white; border-bottom: 1px solid rgba(6, 182, 212, 0.2);">
                    <h6 style="margin: 0; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-info-circle"></i>Info
                    </h6>
                </div>
                <div style="padding: 16px;">
                    <p style="margin: 0; font-size: 13px; color: #0f609b; line-height: 1.6;">
                        Pesan Anda akan tersimpan dalam riwayat dan mahasiswa akan menerima notifikasi real-time.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    html.dark-mode {
        --text-primary: #f1f5f9;
        --text-secondary: #cbd5e1;
        --bg-card: #1e293b;
        --border-color: #334155;
        --bg-input: #0f172a;
    }

    html.dark-mode .page-header h1 {
        color: #f1f5f9 !important;
    }

    html.dark-mode .page-header p {
        color: #cbd5e1 !important;
    }

    html.dark-mode .card {
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.95), rgba(15, 23, 42, 0.9)) !important;
        border-color: #334155 !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5) !important;
    }

    html.dark-mode label {
        color: #f1f5f9 !important;
    }

    html.dark-mode .form-control,
    html.dark-mode .form-select {
        background: #0f172a !important;
        color: #f1f5f9 !important;
        border-color: #334155 !important;
    }

    html.dark-mode .form-control::placeholder,
    html.dark-mode .form-select::placeholder {
        color: #94a3b8;
    }

    html.dark-mode .form-control:focus,
    html.dark-mode .form-select:focus {
        background: #1e293b !important;
        color: #f1f5f9 !important;
        border-color: #06b6d4 !important;
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.3) !important;
    }

    html.dark-mode .invalid-feedback {
        color: #fca5a5 !important;
    }

    html.dark-mode #preview {
        background: linear-gradient(135deg, rgba(6, 182, 212, 0.1), rgba(34, 197, 94, 0.1)) !important;
        border-color: rgba(6, 182, 212, 0.3) !important;
    }

    html.dark-mode #preview h6 {
        color: #f1f5f9 !important;
    }

    html.dark-mode .btn-outline-secondary {
        color: #cbd5e1 !important;
        border-color: #475569 !important;
        background: transparent !important;
    }

    html.dark-mode .btn-outline-secondary:hover {
        background: #1e293b !important;
        border-color: #64748b !important;
        color: #f1f5f9 !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const messageInput = document.getElementById('message');
    const previewContent = document.querySelector('#preview > div:last-child');
    const typeSelects = document.querySelectorAll('input[name="recipient_type"]');
    const form = document.querySelector('form');

    function updatePreview() {
        const message = messageInput.value || 'Pesan Anda akan tampil di sini...';
        previewContent.innerHTML = `
            <div style="background: #f0f9fa; padding: 12px; border-radius: 6px; border-left: 3px solid #06b6d4;">
                <p style="margin: 0; color: #0f609b; line-height: 1.6; word-wrap: break-word;">${message}</p>
            </div>
        `;
    }

    function toggleRecipientType() {
        const selectedType = document.querySelector('input[name="recipient_type"]:checked')?.value || 'all';
        document.getElementById('studentSelect').style.display = selectedType === 'student' ? 'block' : 'none';
        document.getElementById('classSelect').style.display = selectedType === 'class' ? 'block' : 'none';
        
        // Update required attributes
        const studentSelect = document.getElementById('recipient_id');
        const classSelect = document.getElementById('course_id');
        
        if (selectedType === 'student') {
            studentSelect.setAttribute('required', 'required');
            classSelect.removeAttribute('required');
        } else if (selectedType === 'class') {
            classSelect.setAttribute('required', 'required');
            studentSelect.removeAttribute('required');
        } else {
            studentSelect.removeAttribute('required');
            classSelect.removeAttribute('required');
        }
    }

    function submitForm(event) {
        const selectedType = document.querySelector('input[name="recipient_type"]:checked')?.value;
        const message = document.getElementById('message').value.trim();
        const studentSelect = document.getElementById('recipient_id').value;
        const classSelect = document.getElementById('course_id').value;

        // Validasi
        if (!selectedType) {
            event.preventDefault();
            alert('Pilih tipe penerima terlebih dahulu');
            return false;
        }

        if (!message) {
            event.preventDefault();
            alert('Pesan tidak boleh kosong');
            return false;
        }

        if (selectedType === 'student' && !studentSelect) {
            event.preventDefault();
            alert('Pilih mahasiswa terlebih dahulu');
            return false;
        }

        if (selectedType === 'class' && !classSelect) {
            event.preventDefault();
            alert('Pilih mata kuliah terlebih dahulu');
            return false;
        }

        // Jika semua validasi lolos, submit form
        return true;
    }

    messageInput.addEventListener('input', updatePreview);
    typeSelects.forEach(radio => {
        radio.addEventListener('change', toggleRecipientType);
    });

    // Trigger initial setup
    toggleRecipientType();
    updatePreview();
});
</script>
@endsection
