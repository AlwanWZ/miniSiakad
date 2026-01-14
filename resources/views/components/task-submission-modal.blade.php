<!-- Submit Task to Dosen Modal - FIXED WITH CORRECT ID -->
<div id="submitTaskModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 12px; padding: 30px; max-width: 500px; width: 90%; max-height: 80vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin: 0; color: #1e293b; font-size: 24px;">
                <i class="fas fa-file-upload" style="margin-right: 8px; color: #3b82f6;"></i>
                Kumpulkan Tugas
            </h2>
            <button onclick="closeSubmitTaskModal()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #94a3b8;">×</button>
        </div>

        <div style="margin-bottom: 16px; padding: 12px; background: #f0f9ff; border-radius: 8px; border-left: 4px solid #3b82f6;">
            <div style="font-size: 13px; color: #0c4a6e; font-weight: 600;">
                <i class="fas fa-book"></i> <span id="submitTaskTitle"></span>
            </div>
        </div>

        <div id="submitTaskForm" style="display: contents;">
            <input type="hidden" id="submitTaskId" />
            
            <!-- DEBUG: Show when form is ready -->
            <div style="background: #fff3cd; border: 1px solid #ffc107; padding: 8px 12px; border-radius: 4px; margin-bottom: 12px; font-size: 12px; color: #856404;">
                <strong>✓ Form Ready</strong> | Task ID: <span id="debugTaskId">-</span> | File Selected: <span id="debugFileSelected">-</span>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #1e293b; font-size: 14px;">Upload File *</label>
                <div style="border: 2px dashed #e2e8f0; border-radius: 8px; padding: 20px; text-align: center; cursor: pointer; transition: all 0.3s ease;" id="fileDropZone">
                    <input type="file" id="submitTaskFile" required style="display: none;" />
                    <i class="fas fa-cloud-upload-alt" style="font-size: 32px; color: #cbd5e1; margin-bottom: 12px; display: block;"></i>
                    <p style="margin: 0; color: #64748b; font-size: 14px;"><strong>Klik atau drag file ke sini</strong></p>
                    <p style="margin: 6px 0 0 0; color: #94a3b8; font-size: 12px;">Max 10MB (PDF, DOC, DOCX, PPT, ZIP, RAR)</p>
                </div>
                <p id="fileName" style="margin-top: 8px; color: #3b82f6; font-size: 13px; font-weight: 500;"></p>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #1e293b; font-size: 14px;">Catatan untuk Dosen (Opsional)</label>
                <textarea id="submitTaskNotes" placeholder="Contoh: Ada kesulitan di bagian X, atau penjelasan tentang file..." rows="3" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px; font-family: inherit; resize: vertical;"></textarea>
            </div>

            <div style="background: #f8fafc; padding: 12px; border-radius: 6px; margin-bottom: 16px; font-size: 12px; color: #64748b;">
                <i class="fas fa-info-circle" style="color: #3b82f6; margin-right: 6px;"></i>
                Setelah submit, tugas akan masuk ke halaman manajemen dosen untuk diperiksa dan diberi nilai.
            </div>

            <div style="display: flex; gap: 12px; justify-content: flex-end;">
                <button type="button" onclick="closeSubmitTaskModal()" style="padding: 10px 20px; background: #e2e8f0; color: #1e293b; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; transition: all 0.3s ease;" onmouseover="this.style.background='#cbd5e1'" onmouseout="this.style.background='#e2e8f0'">Batal</button>
                <button id="submitBtn" type="button" onclick="submitTaskFile(event)" style="padding: 10px 24px; background: #3b82f6; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; transition: all 0.3s ease;" onmouseover="this.style.background='#2563eb'" onmouseout="this.style.background='#3b82f6'">
                    <i class="fas fa-send" style="margin-right: 6px;"></i> Kumpulkan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // File drag and drop
    const fileDropZone = document.getElementById('fileDropZone');
    const fileInput = document.getElementById('submitTaskFile');
    const fileName = document.getElementById('fileName');

    if (fileDropZone) {
        fileDropZone.addEventListener('click', () => fileInput.click());
        fileDropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            fileDropZone.style.borderColor = '#3b82f6';
            fileDropZone.style.background = '#f0f9ff';
        });
        fileDropZone.addEventListener('dragleave', () => {
            fileDropZone.style.borderColor = '#e2e8f0';
            fileDropZone.style.background = 'white';
        });
        fileDropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                updateFileName();
            }
        });
        fileInput.addEventListener('change', updateFileName);
    }

    function updateFileName() {
        if (fileInput.files.length) {
            fileName.textContent = '✓ ' + fileInput.files[0].name + ' (' + (fileInput.files[0].size / 1024).toFixed(2) + ' KB)';
            document.getElementById('debugFileSelected').textContent = '✅ YES (' + fileInput.files[0].name + ')';
        } else {
            document.getElementById('debugFileSelected').textContent = '❌ NO';
        }
    }

</script>

<style>
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease, pointer-events 0.3s ease;
        z-index: 1000;
    }

    .modal-overlay.active {
        opacity: 1;
        pointer-events: auto;
    }

    .modal-content {
        background: white;
        border-radius: 12px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        max-width: 600px;
        width: 90%;
        max-height: 90vh;
        overflow-y: auto;
        animation: slideUp 0.3s ease;
    }

    @keyframes slideUp {
        from {
            transform: translateY(50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .modal-header {
        padding: 24px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h2 {
        font-size: 20px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .close-btn {
        background: none;
        border: none;
        font-size: 28px;
        color: #64748b;
        cursor: pointer;
        padding: 0;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .close-btn:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    .modal-body {
        padding: 24px;
    }

    .task-info {
        background: #f8fafc;
        padding: 16px;
        border-radius: 8px;
        margin-bottom: 24px;
        border-left: 4px solid #3b82f6;
    }

    .task-info h3 {
        margin: 0 0 8px 0;
        color: #1e293b;
        font-size: 16px;
    }

    .deadline-info {
        margin: 4px 0;
        font-size: 13px;
        color: #7c3aed;
        font-weight: 600;
    }

    .task-desc {
        margin: 8px 0 0 0;
        font-size: 13px;
        color: #64748b;
        line-height: 1.5;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #1e293b;
        font-size: 14px;
    }

    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-family: inherit;
        font-size: 14px;
        color: #1e293b;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .file-upload-area {
        border: 2px dashed #cbd5e1;
        border-radius: 8px;
        padding: 32px 16px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: #f8fafc;
    }

    .file-upload-area:hover {
        border-color: #3b82f6;
        background: #eff6ff;
    }

    .file-upload-area i {
        font-size: 32px;
        color: #3b82f6;
        margin-bottom: 8px;
    }

    .file-upload-area p {
        margin: 8px 0;
        color: #1e293b;
        font-weight: 500;
    }

    .file-upload-area small {
        color: #64748b;
        font-size: 12px;
    }

    .file-display {
        margin-top: 8px;
        padding: 8px 12px;
        background: #dbeafe;
        border-radius: 6px;
        color: #1e40af;
        font-size: 13px;
        display: none;
    }

    .file-display.show {
        display: block;
    }

    .alert-danger {
        padding: 12px 16px;
        background: #fee2e2;
        border: 1px solid #fecaca;
        border-radius: 6px;
        color: #991b1b;
        font-size: 13px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .modal-footer {
        padding: 16px 24px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        gap: 12px;
        justify-content: flex-end;
    }

    .btn-cancel {
        padding: 10px 20px;
        background: #e2e8f0;
        color: #1e293b;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-cancel:hover {
        background: #cbd5e1;
    }

    .btn-submit {
        padding: 10px 20px;
        background: #3b82f6;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .btn-submit:hover {
        background: #2563eb;
    }

    .btn-submit:disabled {
        background: #cbd5e1;
        cursor: not-allowed;
    }

    /* Dark Mode */
    html.dark-mode .modal-content {
        background: #1e293b;
        color: #f1f5f9;
    }

    html.dark-mode .modal-header {
        border-bottom-color: #334155;
    }

    html.dark-mode .modal-header h2 {
        color: #f1f5f9;
    }

    html.dark-mode .close-btn {
        color: #94a3b8;
    }

    html.dark-mode .close-btn:hover {
        background: #334155;
        color: #f1f5f9;
    }

    html.dark-mode .task-info {
        background: #0f172a;
        border-left-color: #60a5fa;
    }

    html.dark-mode .task-info h3 {
        color: #f1f5f9;
    }

    html.dark-mode .task-desc {
        color: #cbd5e1;
    }

    html.dark-mode .form-group label {
        color: #f1f5f9;
    }

    html.dark-mode .form-control {
        background: #0f172a;
        border-color: #334155;
        color: #f1f5f9;
    }

    html.dark-mode .form-control:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.1);
    }

    html.dark-mode .file-upload-area {
        border-color: #334155;
        background: #0f172a;
    }

    html.dark-mode .file-upload-area:hover {
        border-color: #60a5fa;
        background: #1e3a5f;
    }

    html.dark-mode .file-upload-area p {
        color: #f1f5f9;
    }

    html.dark-mode .file-upload-area small {
        color: #94a3b8;
    }

    html.dark-mode .file-display {
        background: #1e40af;
        color: #93c5fd;
    }

    html.dark-mode .alert-danger {
        background: #7f1d1d;
        border-color: #b91c1c;
        color: #fca5a5;
    }

    html.dark-mode .modal-footer {
        border-top-color: #334155;
    }

    html.dark-mode .btn-cancel {
        background: #334155;
        color: #f1f5f9;
    }

    html.dark-mode .btn-cancel:hover {
        background: #475569;
    }

    html.dark-mode .btn-submit {
        background: #3b82f6;
    }

    html.dark-mode .btn-submit:hover {
        background: #2563eb;
    }

    html.dark-mode .btn-submit:disabled {
        background: #475569;
    }

    @media (max-width: 640px) {
        .modal-content {
            width: 95%;
            max-height: 95vh;
        }

        .modal-header {
            padding: 16px;
        }

        .modal-body {
            padding: 16px;
        }

        .modal-footer {
            padding: 12px 16px;
            flex-direction: column;
        }

        .btn-cancel, .btn-submit {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<script>
    let currentTaskId = null;

    function openTaskSubmissionModal(taskId, taskTitle, taskDescription, deadline) {
        const modal = document.getElementById('taskSubmissionModal');
        const now = new Date();
        const deadlineDate = new Date(deadline);
        const isLate = now > deadlineDate;

        // Set task info
        document.getElementById('taskTitle').textContent = taskTitle;
        document.getElementById('taskDeadline').innerHTML = `
            <i class="fas fa-calendar"></i> 
            Deadline: ${new Date(deadline).toLocaleDateString('id-ID', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            })}
        `;
        document.getElementById('taskDescription').textContent = taskDescription;

        // Show/hide late warning
        const lateWarning = document.getElementById('lateWarning');
        if (isLate) {
            lateWarning.style.display = 'flex';
        } else {
            lateWarning.style.display = 'none';
        }

        currentTaskId = taskId;
        document.getElementById('taskSubmissionForm').reset();
        document.getElementById('fileNameDisplay').classList.remove('show');
        modal.classList.add('active');
    }

    function closeTaskSubmissionModal() {
        document.getElementById('taskSubmissionModal').classList.remove('active');
        currentTaskId = null;
    }

    // File upload display
    document.getElementById('submissionFile')?.addEventListener('change', function(e) {
        const fileDisplay = document.getElementById('fileNameDisplay');
        if (this.files.length > 0) {
            const fileName = this.files[0].name;
            const fileSize = (this.files[0].size / 1024).toFixed(2);
            fileDisplay.innerHTML = `
                <i class="fas fa-file"></i>
                ${fileName} (${fileSize} KB)
            `;
            fileDisplay.classList.add('show');
        } else {
            fileDisplay.classList.remove('show');
        }
    });

    // Form submission
    document.getElementById('taskSubmissionForm')?.addEventListener('submit', async function(e) {
        e.preventDefault();

        const submissionText = document.getElementById('submissionText').value.trim();
        const file = document.getElementById('submissionFile').files[0];

        if (!submissionText && !file) {
            alert('Mohon isi jawaban atau unggah file!');
            return;
        }

        const formData = new FormData();
        if (submissionText) formData.append('submission_text', submissionText);
        if (file) formData.append('file', file);
        formData.append('_token', document.querySelector('[name="_token"]').value);

        const submitBtn = document.querySelector('.btn-submit');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';

        try {
            const response = await fetch(`/api/tasks/${currentTaskId}/submit`, {
                method: 'POST',
                body: formData,
            });

            const data = await response.json();

            if (!response.ok) {
                alert('Error: ' + (data.error || data.message || 'Terjadi kesalahan'));
                return;
            }

            alert(data.message);
            closeTaskSubmissionModal();
            location.reload(); // Refresh page
        } catch (error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan. Cek browser console.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Kirim Tugas';
        }
    });

    // Close on overlay click
    document.getElementById('taskSubmissionModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeTaskSubmissionModal();
        }
    });
</script>
