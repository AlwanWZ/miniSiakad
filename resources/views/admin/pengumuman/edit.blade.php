@extends('layouts.admin')

@section('title', 'Edit Pengumuman')

@section('content')
    <div class="admin-topbar">
        <h1>Edit Pengumuman</h1>
    </div>

    <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); max-width: 900px;">
        <form id="announcementForm">
            @csrf
            @method('PUT')

            <!-- Row 1: Title and Category -->
            <div class="row" style="margin-bottom: 16px;">
                <div class="col-md-8">
                    <label for="title" class="form-label" style="font-weight: 600; margin-bottom: 8px;">Judul Pengumuman <span style="color: red;">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" required placeholder="Masukkan judul pengumuman" value="{{ $announcement->title }}" style="font-size: 14px;">
                </div>
                <div class="col-md-4">
                    <label for="category" class="form-label" style="font-weight: 600; margin-bottom: 8px;">Kategori <span style="color: red;">*</span></label>
                    <input type="text" class="form-control" id="category" name="category" required placeholder="Akademik, Umum, etc" value="{{ $announcement->category }}" style="font-size: 14px;">
                </div>
            </div>

            <!-- Row 2: Target Role and Status -->
            <div class="row" style="margin-bottom: 16px;">
                <div class="col-md-6">
                    <label for="target_role" class="form-label" style="font-weight: 600; margin-bottom: 8px;">Target Pengumuman <span style="color: red;">*</span></label>
                    <select class="form-select" id="target_role" name="target_role" required style="font-size: 14px;">
                        <option value="">-- Pilih Target --</option>
                        <option value="all" {{ $announcement->target_role === 'all' ? 'selected' : '' }}>Semua User</option>
                        <option value="mahasiswa" {{ $announcement->target_role === 'mahasiswa' ? 'selected' : '' }}>Hanya Mahasiswa</option>
                        <option value="dosen" {{ $announcement->target_role === 'dosen' ? 'selected' : '' }}>Hanya Dosen</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="status" class="form-label" style="font-weight: 600; margin-bottom: 8px;">Status <span style="color: red;">*</span></label>
                    <select class="form-select" id="status" name="status" required style="font-size: 14px;">
                        <option value="">-- Pilih Status --</option>
                        <option value="draft" {{ $announcement->status === 'draft' ? 'selected' : '' }}>Draf</option>
                        <option value="published" {{ $announcement->status === 'published' ? 'selected' : '' }}>Dipublikasikan</option>
                        <option value="archived" {{ $announcement->status === 'archived' ? 'selected' : '' }}>Diarsipkan</option>
                    </select>
                </div>
            </div>

            <!-- Row 3: Date Range -->
            <div class="row" style="margin-bottom: 16px;">
                <div class="col-md-6">
                    <label for="start_date" class="form-label" style="font-weight: 600; margin-bottom: 8px;">Tanggal Mulai <span style="color: red;">*</span></label>
                    <input type="date" class="form-control" id="start_date" name="start_date" required value="{{ $announcement->start_date->format('Y-m-d') }}" style="font-size: 14px;">
                </div>
                <div class="col-md-6">
                    <label for="end_date" class="form-label" style="font-weight: 600; margin-bottom: 8px;">Tanggal Selesai</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $announcement->end_date ? $announcement->end_date->format('Y-m-d') : '' }}" style="font-size: 14px;">
                    <small class="text-muted d-block" style="margin-top: 4px;">Kosongkan jika berlaku selamanya</small>
                </div>
            </div>

            <!-- Row 4: Content -->
            <div style="margin-bottom: 16px;">
                <label for="content" class="form-label" style="font-weight: 600; margin-bottom: 8px;">Isi Pengumuman <span style="color: red;">*</span></label>
                <textarea class="form-control" id="content" name="content" rows="4" required placeholder="Masukkan isi pengumuman..." style="font-size: 14px; resize: vertical;">{{ $announcement->content }}</textarea>
            </div>

            <!-- Row 5: Important Checkbox -->
            <div style="margin-bottom: 20px;">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="is_important" name="is_important" {{ $announcement->is_important ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_important" style="font-weight: 500;">
                        <i class="fas fa-star"></i> Tandai sebagai Pengumuman Penting
                    </label>
                </div>
            </div>

            <!-- Buttons -->
            <div style="display: flex; gap: 12px; padding-top: 16px; border-top: 1px solid #e2e8f0;">
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fas fa-save"></i> Update Pengumuman
                </button>
                <a href="{{ route('announcements.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>

            <!-- Status Message -->
            <div id="statusMessage" style="margin-top: 16px; display: none; padding: 12px 16px; border-radius: 8px; font-weight: 500;"></div>
        </form>
    </div>

    <script>
        // Wait for DOM and axios to be available
        let axiosReady = false;
        
        function waitForAxios(callback) {
            if (typeof window.axios !== 'undefined') {
                axiosReady = true;
                callback();
            } else {
                setTimeout(() => waitForAxios(callback), 100);
            }
        }

        function initForm() {
            console.log('Initializing edit form...');
            
            const form = document.getElementById('announcementForm');
            const submitBtn = document.getElementById('submitBtn');
            const statusDiv = document.getElementById('statusMessage');
            const announcementId = {{ $announcement->id }};

            function showStatus(message, type, duration = 5000) {
                statusDiv.className = '';
                
                if (type === 'success') {
                    statusDiv.style.background = '#d1fae5';
                    statusDiv.style.color = '#065f46';
                    statusDiv.innerHTML = '<i class="fas fa-check-circle"></i> ' + message;
                } else if (type === 'error') {
                    statusDiv.style.background = '#fee2e2';
                    statusDiv.style.color = '#7f1d1d';
                    statusDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + message;
                }
                
                statusDiv.style.display = 'block';
                
                if (duration > 0 && type === 'success') {
                    setTimeout(() => { statusDiv.style.display = 'none'; }, duration);
                }
            }

            function validateForm() {
                const title = document.getElementById('title').value.trim();
                const content = document.getElementById('content').value.trim();
                const category = document.getElementById('category').value.trim();
                const target_role = document.getElementById('target_role').value;
                const status = document.getElementById('status').value;
                const start_date = document.getElementById('start_date').value;

                if (!title) {
                    showStatus('Judul pengumuman harus diisi!', 'error', 0);
                    document.getElementById('title').focus();
                    return false;
                }

                if (title.length > 255) {
                    showStatus('Judul pengumuman maksimal 255 karakter!', 'error', 0);
                    return false;
                }

                if (!content) {
                    showStatus('Isi pengumuman harus diisi!', 'error', 0);
                    document.getElementById('content').focus();
                    return false;
                }

                if (!category) {
                    showStatus('Kategori harus dipilih!', 'error', 0);
                    document.getElementById('category').focus();
                    return false;
                }

                if (!target_role) {
                    showStatus('Target pengumuman harus dipilih!', 'error', 0);
                    document.getElementById('target_role').focus();
                    return false;
                }

                if (!status) {
                    showStatus('Status harus dipilih!', 'error', 0);
                    document.getElementById('status').focus();
                    return false;
                }

                if (!start_date) {
                    showStatus('Tanggal mulai harus diisi!', 'error', 0);
                    document.getElementById('start_date').focus();
                    return false;
                }

                const end_date = document.getElementById('end_date').value;
                if (end_date && end_date < start_date) {
                    showStatus('Tanggal selesai harus setelah atau sama dengan tanggal mulai!', 'error', 0);
                    document.getElementById('end_date').focus();
                    return false;
                }

                return true;
            }

            form.addEventListener('submit', async (e) => {
                e.preventDefault();

                console.log('Edit form submitted');

                if (!validateForm()) {
                    console.log('Validation failed');
                    return;
                }

                const originalText = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';

                const formData = {
                    title: document.getElementById('title').value.trim(),
                    content: document.getElementById('content').value.trim(),
                    category: document.getElementById('category').value.trim(),
                    target_role: document.getElementById('target_role').value,
                    status: document.getElementById('status').value,
                    start_date: document.getElementById('start_date').value,
                    end_date: document.getElementById('end_date').value || null,
                    is_important: document.getElementById('is_important').checked ? 1 : 0
                };

                console.log('Submitting update:', formData);

                try {
                    console.log('Making axios PUT request to /announcements/' + announcementId);
                    const response = await window.axios.put('/announcements/' + announcementId, formData);
                    console.log('Success response:', response.data);
                    
                    showStatus('✓ Pengumuman berhasil diupdate!', 'success', 3000);
                    
                    setTimeout(() => {
                        window.location.href = '{{ route("announcements.index") }}';
                    }, 2000);
                    
                } catch (error) {
                    console.error('Error:', error);
                    console.error('Error response:', error.response);
                    
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;

                    let errorMsg = 'Gagal update pengumuman: ';

                    if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
                        const errors = error.response.data.errors;
                        let errorDetails = '';
                        
                        for (const field in errors) {
                            errorDetails += field + ': ' + errors[field][0] + ' | ';
                        }
                        
                        showStatus(errorMsg + errorDetails, 'error', 0);
                    } else if (error.response && error.response.data && error.response.data.message) {
                        showStatus(error.response.data.message, 'error', 0);
                    } else {
                        showStatus(errorMsg + (error.message || 'Unknown error'), 'error', 0);
                    }
                }
            });

            document.getElementById('start_date').addEventListener('change', function() {
                document.getElementById('end_date').setAttribute('min', this.value);
            });

            console.log('Edit form initialized successfully!');
        }

        // Initialize when document ready and axios available
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => {
                waitForAxios(initForm);
            });
        } else {
            waitForAxios(initForm);
        }
    </script>
@endsection
