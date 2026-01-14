<!-- Calendar Event Modal -->
<div id="calendarEventModal" class="modal" style="display: none;">
    <div class="modal-overlay" id="modalOverlay"></div>
    
    <div class="modal-content calendar-event-modal">
        <div class="modal-header">
            <h3>Tambah Penanda</h3>
            <button type="button" class="modal-close" id="closeEventModal">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="modal-body">
            <form id="eventForm">
                @csrf
                
                <!-- Tanggal -->
                <div class="form-group">
                    <label for="eventDate">Tanggal</label>
                    <input 
                        type="date" 
                        id="eventDate" 
                        name="date" 
                        required
                        class="form-control"
                    >
                </div>

                <!-- Judul/Catatan -->
                <div class="form-group">
                    <label for="eventTitle">Judul/Catatan</label>
                    <input 
                        type="text" 
                        id="eventTitle" 
                        name="title" 
                        placeholder="Contoh: Deadline UAS"
                        required
                        class="form-control"
                    >
                </div>

                <!-- Waktu -->
                <div class="form-group">
                    <label for="eventTime">Waktu</label>
                    <input 
                        type="time" 
                        id="eventTime" 
                        name="time" 
                        class="form-control"
                    >
                </div>

                <!-- Lokasi -->
                <div class="form-group">
                    <label for="eventLocation">Lokasi (Opsional)</label>
                    <input 
                        type="text" 
                        id="eventLocation" 
                        name="location" 
                        placeholder="Misal: Ruang 302, Online, dll"
                        class="form-control"
                    >
                </div>

                <!-- Deskripsi -->
                <div class="form-group">
                    <label for="eventDescription">Deskripsi (Opsional)</label>
                    <textarea 
                        id="eventDescription" 
                        name="description" 
                        rows="3"
                        placeholder="Deskripsi penanda..."
                        class="form-control"
                    ></textarea>
                </div>

                <!-- Tipe Event -->
                <div class="form-group">
                    <label for="eventType">Tipe Penanda</label>
                    <select id="eventType" name="type" class="form-control" required>
                        <option value="">-- Pilih Tipe --</option>
                        <option value="assignment">Tugas (Assignment)</option>
                        <option value="exam">Ujian (Exam)</option>
                        <option value="meeting">Pertemuan (Meeting)</option>
                        <option value="deadline">Deadline</option>
                        <option value="other">Lainnya</option>
                    </select>
                </div>

                <!-- Warna -->
                <div class="form-group">
                    <label>Warna</label>
                    <div class="color-picker-group">
                        <div class="color-option" data-color="#3b82f6" style="background-color: #3b82f6;" title="Biru"></div>
                        <div class="color-option" data-color="#ef4444" style="background-color: #ef4444;" title="Merah"></div>
                        <div class="color-option" data-color="#10b981" style="background-color: #10b981;" title="Hijau"></div>
                        <div class="color-option" data-color="#f59e0b" style="background-color: #f59e0b;" title="Kuning"></div>
                        <div class="color-option" data-color="#8b5cf6" style="background-color: #8b5cf6;" title="Ungu"></div>
                        <div class="color-option" data-color="#ec4899" style="background-color: #ec4899;" title="Pink"></div>
                        <div class="color-option" data-color="#06b6d4" style="background-color: #06b6d4;" title="Cyan"></div>
                        <div class="color-option" data-color="#6366f1" style="background-color: #6366f1;" title="Indigo"></div>
                    </div>
                    <input type="hidden" id="eventColor" name="color" value="#3b82f6">
                </div>

                <!-- Status -->
                <div class="form-group">
                    <label for="eventStatus">Status</label>
                    <select id="eventStatus" name="status" class="form-control">
                        <option value="pending">Pending</option>
                        <option value="completed">Selesai</option>
                        <option value="cancelled">Dibatalkan</option>
                    </select>
                </div>

                <!-- Error Message -->
                <div id="eventFormError" class="alert alert-error" style="display: none;">
                    <i class="fas fa-exclamation-circle"></i>
                    <span id="errorMessage"></span>
                </div>

                <!-- Success Message -->
                <div id="eventFormSuccess" class="alert alert-success" style="display: none;">
                    <i class="fas fa-check-circle"></i>
                    <span>Penanda berhasil ditambahkan!</span>
                </div>
            </form>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" id="cancelEventBtn">Batal</button>
            <button type="button" class="btn btn-primary" id="submitEventBtn">
                <i class="fas fa-check"></i> Simpan Penanda
            </button>
        </div>
    </div>
</div>

<style>
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    cursor: pointer;
}

.modal-content {
    background: white;
    border-radius: 12px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    position: relative;
    z-index: 1001;
    max-width: 500px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
    animation: modalSlideUp 0.3s ease-out;
}

@keyframes modalSlideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border-bottom: 1px solid #e2e8f0;
}

.modal-header h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    color: #1e293b;
}

.modal-close {
    background: none;
    border: none;
    font-size: 24px;
    color: #94a3b8;
    cursor: pointer;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: color 0.3s ease;
}

.modal-close:hover {
    color: #475569;
}

.modal-body {
    padding: 20px;
}

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 20px;
    border-top: 1px solid #e2e8f0;
    background: #f8fafc;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #334155;
    font-weight: 500;
    font-size: 14px;
}

.form-control {
    width: 100%;
    padding: 10px 12px;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 14px;
    font-family: inherit;
    transition: all 0.3s ease;
}

.form-control:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.form-control textarea {
    resize: vertical;
}

.color-picker-group {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    margin-bottom: 10px;
}

.color-option {
    width: 100%;
    aspect-ratio: 1;
    border-radius: 8px;
    cursor: pointer;
    border: 3px solid transparent;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.color-option:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.color-option.selected {
    border-color: #1e293b;
    box-shadow: 0 0 0 2px white, 0 0 0 4px #1e293b;
}

.btn {
    padding: 10px 16px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-primary {
    background: linear-gradient(135deg, #3b82f6, #60a5fa);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3);
}

.btn-primary:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

.btn-secondary {
    background: #e2e8f0;
    color: #334155;
}

.btn-secondary:hover {
    background: #cbd5e1;
}

.alert {
    padding: 12px 16px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    margin-bottom: 16px;
}

.alert-error {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fecaca;
}

.alert-error i {
    color: #ef4444;
}

.alert-success {
    background: #dcfce7;
    color: #15803d;
    border: 1px solid #bbf7d0;
}

.alert-success i {
    color: #22c55e;
}

/* Dark Mode Support */
html.dark-mode .modal-content {
    background: #1e293b;
    color: #f1f5f9;
}

html.dark-mode .modal-header,
html.dark-mode .modal-footer {
    border-color: #334155;
    background: #0f172a;
}

html.dark-mode .modal-header h3 {
    color: #f1f5f9;
}

html.dark-mode .form-group label {
    color: #cbd5e1;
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

html.dark-mode .color-picker-group .color-option {
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

html.dark-mode .btn-secondary {
    background: #334155;
    color: #f1f5f9;
}

html.dark-mode .btn-secondary:hover {
    background: #475569;
}
</style>

<script>
// Open Calendar Event Modal
function openEventModal() {
    const modal = document.getElementById('calendarEventModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}

// Close Calendar Event Modal
function closeEventModal() {
    const modal = document.getElementById('calendarEventModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

// Initialize Modal Event Listeners
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('calendarEventModal');
    const overlay = document.getElementById('modalOverlay');
    const closeBtn = document.getElementById('closeEventModal');
    const cancelBtn = document.getElementById('cancelEventBtn');
    const colorOptions = document.querySelectorAll('.color-option');
    const eventColorInput = document.getElementById('eventColor');

    // Close modal when clicking overlay
    if (overlay) {
        overlay.addEventListener('click', closeEventModal);
    }

    // Close modal when clicking close button
    if (closeBtn) {
        closeBtn.addEventListener('click', closeEventModal);
    }

    // Close modal when clicking cancel button
    if (cancelBtn) {
        cancelBtn.addEventListener('click', closeEventModal);
    }

    // Color picker functionality
    colorOptions.forEach(option => {
        option.addEventListener('click', function() {
            // Remove selected class from all options
            colorOptions.forEach(opt => opt.classList.remove('selected'));
            // Add selected class to clicked option
            this.classList.add('selected');
            // Update hidden input value
            eventColorInput.value = this.getAttribute('data-color');
        });
    });

    // Set initial selected color
    const initialColor = document.querySelector('[data-color="#3b82f6"]');
    if (initialColor) {
        initialColor.classList.add('selected');
    }

    // Form submission
    const submitBtn = document.getElementById('submitEventBtn');
    if (submitBtn) {
        submitBtn.addEventListener('click', function() {
            const form = document.getElementById('eventForm');
            if (form.checkValidity()) {
                // Here you can add your form submission logic
                console.log('Form submitted with data');
                // For now, show success message
                const successAlert = document.getElementById('eventFormSuccess');
                if (successAlert) {
                    successAlert.style.display = 'flex';
                    setTimeout(() => {
                        successAlert.style.display = 'none';
                        closeEventModal();
                    }, 2000);
                }
            }
        });
    }
});

// Expose functions globally for navbar button
window.openEventModal = openEventModal;
window.closeEventModal = closeEventModal;

// Smart function that works with both dashboard modal and event modal
window.openCalendarOrEventModal = function() {
    // Check if dashboard calendar modal exists
    const dashboardModal = document.getElementById('calendarModal');
    if (dashboardModal) {
        // Dashboard calendar modal exists, use it
        if (typeof openCalendarModal === 'function') {
            openCalendarModal();
        }
    } else {
        // Dashboard modal doesn't exist, use event modal
        openEventModal();
    }
};
</script>
