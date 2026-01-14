<!-- Calendar Modal - Extracted from Dashboard -->
<div class="modal-overlay" id="calendarModal">
    <div class="modal-content calendar-modal-content">
        <div class="calendar-navigation">
            <button class="calendar-nav-btn" onclick="previousMonth()">
                <i class="fas fa-chevron-left"></i>
            </button>
            <h3 id="monthYear"></h3>
            <button class="calendar-nav-btn" onclick="nextMonth()">
                <i class="fas fa-chevron-right"></i>
            </button>
            <button class="modal-close" onclick="closeCalendarModal()" style="position: absolute; right: 24px; top: 24px;">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div id="calendarGrid"></div>

        <div class="marked-dates-section">
            <div id="markedDatesList"></div>
        </div>

        <div class="add-mark-form">
            <h4 style="margin: 0 0 12px 0; font-size: 14px; color: #1e293b;">Tambah Penanda</h4>
            
            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" id="markDate" required>
            </div>

            <div class="form-group">
                <label>Judul/Catatan</label>
                <input type="text" id="markTitle" placeholder="Contoh: Deadline UAS" required>
            </div>

            <div class="form-group">
                <label>Deskripsi (Opsional)</label>
                <textarea id="markDesc" placeholder="Deskripsi penanda..."></textarea>
            </div>

            <div class="form-group">
                <label>Tipe Penanda</label>
                <select id="markType">
                    <option value="personal">Personal</option>
                    <option value="task_deadline">Deadline Tugas</option>
                    <option value="schedule_important">Jadwal Penting</option>
                    <option value="announcement">Pengumuman</option>
                </select>
            </div>

            <div class="form-group">
                <label>Warna</label>
                <div class="color-picker">
                    <div class="color-option selected" style="background: #3b82f6;" onclick="selectColor(this, '#3b82f6')"></div>
                    <div class="color-option" style="background: #ef4444;" onclick="selectColor(this, '#ef4444')"></div>
                    <div class="color-option" style="background: #10b981;" onclick="selectColor(this, '#10b981')"></div>
                    <div class="color-option" style="background: #f59e0b;" onclick="selectColor(this, '#f59e0b')"></div>
                    <div class="color-option" style="background: #8b5cf6;" onclick="selectColor(this, '#8b5cf6')"></div>
                    <div class="color-option" style="background: #ec4899;" onclick="selectColor(this, '#ec4899')"></div>
                </div>
            </div>

            <button class="submit-mark-btn" onclick="saveMark()">Simpan Penanda</button>
        </div>
    </div>
</div>

<!-- Event Detail Modal -->
<div class="modal-overlay" id="eventDetailModal">
    <div class="modal-content event-detail-modal-content">
        <button class="modal-close" onclick="closeEventDetail()" style="position: absolute; right: 16px; top: 16px; z-index: 10;">
            <i class="fas fa-times"></i>
        </button>
        
        <div id="eventDetailContent">
            <!-- Single Event Detail View -->
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                <div id="eventDetailColor" style="width: 12px; height: 40px; border-radius: 4px; background: #3b82f6;"></div>
                <div style="flex: 1;">
                    <h3 id="eventDetailTitle" style="font-size: 18px; font-weight: 700; color: #1e293b; margin: 0;">Judul Event</h3>
                    <p id="eventDetailDate" style="font-size: 13px; color: #64748b; margin: 4px 0 0 0;">Tanggal</p>
                </div>
            </div>

            <div style="background: #f8fafc; border-radius: 8px; padding: 16px; margin-bottom: 16px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <p style="font-size: 12px; color: #64748b; margin: 0 0 4px 0; font-weight: 600;">Jam</p>
                        <p id="eventDetailTime" style="font-size: 14px; color: #1e293b; margin: 0; font-weight: 600;">--:--</p>
                    </div>
                    <div>
                        <p style="font-size: 12px; color: #64748b; margin: 0 0 4px 0; font-weight: 600;">Tipe</p>
                        <p id="eventDetailType" style="font-size: 14px; color: #1e293b; margin: 0; font-weight: 600;">-</p>
                    </div>
                </div>
            </div>

            <div>
                <p style="font-size: 12px; color: #64748b; margin: 0 0 8px 0; font-weight: 600;">Deskripsi</p>
                <p id="eventDetailDesc" style="font-size: 14px; color: #1e293b; margin: 0; line-height: 1.5;">Tidak ada deskripsi</p>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button id="eventDeleteBtn" onclick="deleteEventDetail()" style="
                    flex: 1;
                    padding: 10px;
                    background: #ef4444;
                    border: none;
                    border-radius: 6px;
                    color: white;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.3s ease;
                " onmouseover="this.style.background='#dc2626'" onmouseout="this.style.background='#ef4444'">
                    <i class="fas fa-trash"></i> Hapus
                </button>
                <button onclick="closeEventDetail()" style="
                    flex: 1;
                    padding: 10px;
                    background: #64748b;
                    border: none;
                    border-radius: 6px;
                    color: white;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.3s ease;
                " onmouseover="this.style.background='#475569'" onmouseout="this.style.background='#64748b'">
                    <i class="fas fa-times"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    /* Calendar Modal Styles - Extracted from Dashboard */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 999;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease, pointer-events 0.3s ease;
    }

    .modal-overlay.active {
        opacity: 1;
        pointer-events: auto;
    }

    .modal-content {
        background: white;
        border-radius: 12px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        max-width: 500px;
        width: 90%;
        max-height: 85vh;
        overflow-y: auto;
        position: relative;
    }

    .calendar-modal-content {
        padding: 0;
    }

    .event-detail-modal-content {
        padding: 24px;
    }

    .modal-close {
        background: none;
        border: none;
        font-size: 20px;
        color: #94a3b8;
        cursor: pointer;
        padding: 8px;
        transition: color 0.3s ease;
    }

    .modal-close:hover {
        color: #475569;
    }

    .calendar-navigation {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px;
        border-bottom: 1px solid #e2e8f0;
        position: relative;
    }

    .calendar-navigation h3 {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        color: #1e293b;
    }

    .calendar-nav-btn {
        background: none;
        border: none;
        font-size: 16px;
        color: #3b82f6;
        cursor: pointer;
        padding: 8px;
        transition: all 0.3s ease;
    }

    .calendar-nav-btn:hover {
        color: #1e40af;
    }

    #calendarGrid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 4px;
        padding: 16px;
    }

    .calendar-day {
        aspect-ratio: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.2s ease;
        position: relative;
    }

    .calendar-day:hover:not(.other-month) {
        background: #f1f5f9;
        border-color: #3b82f6;
    }

    .calendar-day.today {
        background: linear-gradient(135deg, #3b82f6, #60a5fa);
        color: white;
        border-color: #3b82f6;
    }

    .calendar-day.has-mark {
        box-shadow: inset 0 0 0 2px #f59e0b;
    }

    .calendar-day.other-month {
        color: #cbd5e1;
        cursor: default;
    }

    .marked-dates-section {
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        padding: 12px 16px;
        max-height: 150px;
        overflow-y: auto;
    }

    .marked-date-item {
        background: white;
        border-left: 4px solid #3b82f6;
        padding: 10px 12px;
        margin-bottom: 8px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 12px;
    }

    .marked-date-item:hover {
        background: #f1f5f9;
        transform: translateX(2px);
    }

    .marked-date-item-title {
        font-weight: 600;
        color: #1e293b;
        margin: 0 0 2px 0;
    }

    .marked-date-item-date {
        font-size: 11px;
        color: #64748b;
        margin: 0;
    }

    .add-mark-form {
        padding: 16px;
        border-top: 1px solid #e2e8f0;
    }

    .form-group {
        margin-bottom: 12px;
    }

    .form-group label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 4px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 13px;
        font-family: inherit;
        transition: all 0.2s ease;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .color-picker {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .color-option {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        cursor: pointer;
        border: 2px solid transparent;
        transition: all 0.2s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .color-option:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    .color-option.selected {
        border-color: #1e293b;
        box-shadow: 0 0 0 2px white, 0 0 0 4px #1e293b;
    }

    .submit-mark-btn {
        width: 100%;
        padding: 10px;
        background: linear-gradient(135deg, #3b82f6, #60a5fa);
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .submit-mark-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    /* Dark Mode Support */
    html.dark-mode .modal-content {
        background: #1e293b !important;
        color: #f1f5f9 !important;
    }

    html.dark-mode .calendar-navigation {
        border-color: #334155 !important;
        background: #0f172a !important;
    }

    html.dark-mode .calendar-navigation h3 {
        color: #f1f5f9 !important;
    }

    html.dark-mode .marked-dates-section {
        background: #0f172a !important;
        border-top-color: #334155 !important;
    }

    html.dark-mode .marked-date-item {
        background: #1e293b !important;
        border-left-color: #60a5fa !important;
    }

    html.dark-mode .marked-date-item:hover {
        background: #334155 !important;
    }

    html.dark-mode .marked-date-item-title {
        color: #f1f5f9 !important;
    }

    html.dark-mode .marked-date-item-date {
        color: #94a3b8 !important;
    }

    html.dark-mode .add-mark-form {
        border-top-color: #334155 !important;
    }

    html.dark-mode .form-group label {
        color: #cbd5e1 !important;
    }

    html.dark-mode .form-group input,
    html.dark-mode .form-group select,
    html.dark-mode .form-group textarea {
        background: #0f172a !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }

    html.dark-mode .form-group input:focus,
    html.dark-mode .form-group select:focus,
    html.dark-mode .form-group textarea:focus {
        border-color: #60a5fa !important;
        box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.1) !important;
    }

    html.dark-mode .calendar-day {
        border-color: #334155 !important;
        color: #cbd5e1 !important;
    }

    html.dark-mode .calendar-day:hover:not(.other-month) {
        background: #334155 !important;
        border-color: #60a5fa !important;
    }

    html.dark-mode .calendar-day.other-month {
        color: #475569 !important;
    }

    html.dark-mode .event-detail-modal-content {
        color: #f1f5f9 !important;
    }

    html.dark-mode .event-detail-modal-content h3 {
        color: #f1f5f9 !important;
    }

    html.dark-mode .event-detail-modal-content p {
        color: #cbd5e1 !important;
    }
</style>

<script src="{{ asset('js/calendar.js') }}"></script>
