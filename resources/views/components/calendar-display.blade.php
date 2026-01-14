<div class="calendar-container">
    <div class="calendar-header">
        <button class="calendar-nav-btn" id="prevMonth">
            <i class="fas fa-chevron-left"></i>
        </button>
        <h2 id="monthYearDisplay">December 2025</h2>
        <button class="calendar-nav-btn" id="nextMonth">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>

    <div class="calendar-weekdays">
        <div class="weekday">MIN</div>
        <div class="weekday">SEN</div>
        <div class="weekday">SEL</div>
        <div class="weekday">RAB</div>
        <div class="weekday">KAM</div>
        <div class="weekday">JUM</div>
        <div class="weekday">SAB</div>
    </div>

    <div class="calendar-days" id="calendarDays">
        <!-- Days will be populated by JavaScript -->
    </div>
</div>

<!-- Event Details Modal -->
<div id="eventDetailsModal" class="modal" style="display: none;">
    <div class="modal-overlay" id="detailsModalOverlay"></div>
    
    <div class="modal-content event-details-modal">
        <div class="modal-header">
            <h3>Detail Penanda</h3>
            <button type="button" class="modal-close" id="closeDetailsModal">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="modal-body" id="eventDetailsBody">
            <!-- Event details will be populated here -->
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-danger" id="deleteEventBtn">
                <i class="fas fa-trash"></i> Hapus
            </button>
            <button type="button" class="btn btn-secondary" id="closeDetailsBtn">Tutup</button>
        </div>
    </div>
</div>

<style>
.calendar-container {
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
}

.calendar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.calendar-header h2 {
    font-size: 18px;
    font-weight: 600;
    color: #1e293b;
    margin: 0;
}

.calendar-nav-btn {
    background: linear-gradient(135deg, #3b82f6, #60a5fa);
    color: white;
    border: none;
    border-radius: 8px;
    padding: 8px 12px;
    cursor: pointer;
    font-size: 16px;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.calendar-nav-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.calendar-weekdays {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 8px;
    margin-bottom: 12px;
}

.weekday {
    text-align: center;
    font-weight: 600;
    color: #64748b;
    font-size: 12px;
    padding: 8px;
    text-transform: uppercase;
}

.calendar-days {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 8px;
}

.calendar-day {
    aspect-ratio: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    background: white;
    font-weight: 500;
    color: #1e293b;
    min-height: 70px;
    padding: 4px;
}

.calendar-day:hover {
    border-color: #3b82f6;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.1);
}

.calendar-day.other-month {
    color: #cbd5e1;
    background: #f8fafc;
    cursor: default;
    border-color: #e2e8f0;
}

.calendar-day.other-month:hover {
    border-color: #e2e8f0;
    box-shadow: none;
}

.calendar-day.today {
    background: linear-gradient(135deg, #dbeafe, #bfdbfe);
    border-color: #3b82f6;
    font-weight: 700;
}

.calendar-day.has-events {
    background: linear-gradient(135deg, #f0f9ff, #ffffff);
}

.calendar-day-number {
    font-size: 14px;
    font-weight: 600;
}

.calendar-day-events {
    display: flex;
    flex-wrap: wrap;
    gap: 2px;
    margin-top: 4px;
    width: 100%;
    justify-content: center;
}

.event-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    flex-shrink: 0;
}

.event-details-modal {
    max-width: 450px;
}

.event-detail-item {
    margin-bottom: 16px;
}

.event-detail-label {
    font-size: 12px;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    margin-bottom: 4px;
}

.event-detail-value {
    font-size: 14px;
    color: #1e293b;
    padding: 8px 12px;
    background: #f1f5f9;
    border-radius: 6px;
    word-break: break-word;
}

.event-detail-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.event-detail-color {
    width: 100%;
    height: 30px;
    border-radius: 6px;
    border: 2px solid #e2e8f0;
}

.btn-danger {
    background: #ef4444;
    color: white;
}

.btn-danger:hover {
    background: #dc2626;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
}

/* Dark Mode Support */
html.dark-mode .calendar-container {
    background: #1e293b;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
}

html.dark-mode .calendar-header h2 {
    color: #f1f5f9;
}

html.dark-mode .weekday {
    color: #94a3b8;
}

html.dark-mode .calendar-day {
    border-color: #334155;
    background: #0f172a;
    color: #f1f5f9;
}

html.dark-mode .calendar-day:hover {
    border-color: #60a5fa;
    box-shadow: 0 4px 12px rgba(96, 165, 250, 0.2);
}

html.dark-mode .calendar-day.other-month {
    color: #64748b;
    background: #0f172a;
    border-color: #334155;
}

html.dark-mode .calendar-day.today {
    background: linear-gradient(135deg, #1e3a8a, #1e40af);
    border-color: #60a5fa;
}

html.dark-mode .calendar-day.has-events {
    background: linear-gradient(135deg, #0f172a, #1e293b);
}

html.dark-mode .event-detail-value {
    background: #0f172a;
    color: #f1f5f9;
    border-color: #334155;
}

html.dark-mode .modal-content {
    background: #1e293b;
    color: #f1f5f9;
}
</style>

<script>
// Calendar Event Manager with Persistent Storage
class CalendarEventManager {
    constructor() {
        this.currentDate = new Date();
        this.events = {};
        this.selectedEventId = null;
        this.authToken = this.getAuthToken();
        this.isSyncing = false;
        this.lastSync = null;
        this.syncInterval = 5 * 60 * 1000; // 5 minutes
        this.init();
    }

    getAuthToken() {
        // Try multiple sources for auth token
        let token = localStorage.getItem('auth_token');
        
        if (!token) {
            token = document.querySelector('meta[name="auth-token"]')?.getAttribute('content');
        }
        
        if (!token) {
            // Try to get from document data attribute
            token = document.documentElement.getAttribute('data-auth-token');
        }
        
        console.log('Auth token found:', !!token);
        return token;
    }

    init() {
        this.bindEventListeners();
        this.loadEventsFromCache();
        this.loadEvents();
        this.renderCalendar();
        
        // Setup auto-sync every 5 minutes
        setInterval(() => this.autoSync(), this.syncInterval);
        
        // Handle offline/online events
        window.addEventListener('online', () => this.handleOnline());
        window.addEventListener('offline', () => this.handleOffline());
        
        console.log('Calendar Manager initialized with persistent storage');
    }

    // Load events from localStorage cache
    loadEventsFromCache() {
        try {
            const cached = localStorage.getItem('calendar_events_cache');
            if (cached) {
                this.events = JSON.parse(cached);
                console.log('Loaded events from cache:', Object.keys(this.events).length, 'dates');
            }
        } catch (error) {
            console.error('Error loading cache:', error);
        }
    }

    // Save events to localStorage cache
    saveEventsToCache() {
        try {
            localStorage.setItem('calendar_events_cache', JSON.stringify(this.events));
            localStorage.setItem('calendar_cache_timestamp', new Date().toISOString());
            console.log('Events saved to cache');
        } catch (error) {
            console.error('Error saving cache:', error);
        }
    }

    // Auto-sync with server
    async autoSync() {
        if (this.isSyncing || !navigator.onLine) return;
        
        console.log('Auto-syncing calendar...');
        await this.loadEvents();
    }

    // Handle when connection comes back online
    handleOnline() {
        console.log('Connection restored, syncing calendar...');
        this.loadEvents();
    }

    // Handle when connection goes offline
    handleOffline() {
        console.log('Connection lost, using cached calendar data');
    }

    bindEventListeners() {
        // Calendar navigation
        document.getElementById('prevMonth')?.addEventListener('click', () => this.previousMonth());
        document.getElementById('nextMonth')?.addEventListener('click', () => this.nextMonth());

        // Event modal
        document.getElementById('closeEventModal')?.addEventListener('click', () => this.closeEventModal());
        document.getElementById('cancelEventBtn')?.addEventListener('click', () => this.closeEventModal());
        document.getElementById('submitEventBtn')?.addEventListener('click', () => this.submitEvent());
        document.getElementById('modalOverlay')?.addEventListener('click', () => this.closeEventModal());

        // Details modal
        document.getElementById('closeDetailsModal')?.addEventListener('click', () => this.closeDetailsModal());
        document.getElementById('detailsModalOverlay')?.addEventListener('click', () => this.closeDetailsModal());
        document.getElementById('closeDetailsBtn')?.addEventListener('click', () => this.closeDetailsModal());
        document.getElementById('deleteEventBtn')?.addEventListener('click', () => this.deleteEvent());

        // Color picker
        document.querySelectorAll('.color-option').forEach(option => {
            option.addEventListener('click', (e) => this.selectColor(e.target));
        });
    }

    async loadEvents() {
        try {
            if (!this.authToken) {
                console.warn('No auth token found, using cached events');
                return;
            }

            this.isSyncing = true;
            console.log('Loading events from Firebase...');
            
            const response = await fetch('/api/calendar', {
                method: 'GET',
                headers: {
                    'Authorization': `Bearer ${this.authToken}`,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            });

            console.log('Load events response status:', response.status);

            if (response.ok) {
                const result = await response.json();
                console.log('Events loaded from server:', result);
                
                if (result.data && Array.isArray(result.data)) {
                    this.events = {};
                    result.data.forEach(event => {
                        if (!this.events[event.date]) {
                            this.events[event.date] = [];
                        }
                        this.events[event.date].push(event);
                    });
                    console.log('Processed events:', this.events);
                    
                    // Save to cache after successful load
                    this.saveEventsToCache();
                    this.lastSync = new Date();
                }
            } else if (response.status === 401) {
                console.warn('Unauthorized - please login');
            } else {
                const error = await response.json();
                console.error('Load events error:', error);
            }
        } catch (error) {
            console.error('Error loading events:', error);
            console.log('Will use cached events if available');
        } finally {
            this.isSyncing = false;
        }

        this.renderCalendar();
    }

    renderCalendar() {
        const year = this.currentDate.getFullYear();
        const month = this.currentDate.getMonth();
        
        // Update header
        const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
                          'July', 'August', 'September', 'October', 'November', 'December'];
        document.getElementById('monthYearDisplay').textContent = 
            `${monthNames[month]} ${year}`;

        // Get first day of month and number of days
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const daysInPrevMonth = new Date(year, month, 0).getDate();

        const calendarDays = document.getElementById('calendarDays');
        calendarDays.innerHTML = '';

        // Previous month days
        for (let i = firstDay - 1; i >= 0; i--) {
            const day = daysInPrevMonth - i;
            const dayElement = this.createDayElement(day, 'other-month', null);
            calendarDays.appendChild(dayElement);
        }

        // Current month days
        const today = new Date();
        for (let day = 1; day <= daysInMonth; day++) {
            const date = new Date(year, month, day);
            const dateStr = date.toISOString().split('T')[0];
            
            let classes = '';
            if (today.toDateString() === date.toDateString()) {
                classes += 'today ';
            }
            
            const dayEvents = this.events[dateStr] || [];
            if (dayEvents.length > 0) {
                classes += 'has-events ';
            }

            const dayElement = this.createDayElement(day, classes, dayEvents, dateStr);
            calendarDays.appendChild(dayElement);
        }

        // Next month days
        const remainingDays = 42 - (firstDay + daysInMonth);
        for (let day = 1; day <= remainingDays; day++) {
            const dayElement = this.createDayElement(day, 'other-month', null);
            calendarDays.appendChild(dayElement);
        }
    }

    createDayElement(day, classes, events, dateStr) {
        const div = document.createElement('div');
        div.className = `calendar-day ${classes}`;
        
        let html = `<div class="calendar-day-number">${day}</div>`;

        if (events && events.length > 0) {
            html += '<div class="calendar-day-events">';
            events.slice(0, 3).forEach(event => {
                html += `<div class="event-dot" style="background-color: ${event.color}; cursor: pointer; position: relative;" 
                        title="${event.title}" 
                        onclick="event.stopPropagation(); calendarManager.showEventDetails([${JSON.stringify(event).replace(/"/g, '&quot;')}], '${dateStr}')"
                        oncontextmenu="event.preventDefault(); event.stopPropagation(); calendarManager.showDeleteMenu(event, '${event.id}', '${event.title}')">
                </div>`;
            });
            if (events.length > 3) {
                html += `<div class="event-dot" style="background-color: #94a3b8; font-size: 8px; display: flex; align-items: center; justify-content: center;">+</div>`;
            }
            html += '</div>';
        }

        div.innerHTML = html;

        // Click handler for day
        if (!classes.includes('other-month') && dateStr) {
            div.addEventListener('click', () => {
                if (events && events.length > 0) {
                    this.showEventDetails(events, dateStr);
                } else {
                    this.openEventModal(dateStr);
                }
            });
        }

        return div;
    }

    openEventModal(dateStr = null) {
        const modal = document.getElementById('calendarEventModal');
        const form = document.getElementById('eventForm');
        
        // Reset form
        form.reset();
        document.getElementById('eventFormError').style.display = 'none';
        document.getElementById('eventFormSuccess').style.display = 'none';

        // Set date
        if (dateStr) {
            document.getElementById('eventDate').value = dateStr;
        } else {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('eventDate').value = today;
        }

        // Reset color
        document.querySelectorAll('.color-option').forEach(opt => opt.classList.remove('selected'));
        document.querySelector('[data-color="#3b82f6"]')?.classList.add('selected');
        document.getElementById('eventColor').value = '#3b82f6';

        modal.style.display = 'flex';
    }

    closeEventModal() {
        const modal = document.getElementById('calendarEventModal');
        modal.style.display = 'none';
    }

    selectColor(element) {
        document.querySelectorAll('.color-option').forEach(opt => opt.classList.remove('selected'));
        element.classList.add('selected');
        document.getElementById('eventColor').value = element.getAttribute('data-color');
    }

    async submitEvent() {
        const form = document.getElementById('eventForm');
        const errorDiv = document.getElementById('eventFormError');
        const successDiv = document.getElementById('eventFormSuccess');

        errorDiv.style.display = 'none';
        successDiv.style.display = 'none';

        // Validate
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        // Check auth token
        if (!this.authToken) {
            errorDiv.style.display = 'flex';
            document.getElementById('errorMessage').textContent = 'Tidak ada token autentikasi - silakan login ulang';
            return;
        }

        const submitBtn = document.getElementById('submitEventBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';

        try {
            const formData = {
                title: document.getElementById('eventTitle').value,
                date: document.getElementById('eventDate').value,
                time: document.getElementById('eventTime').value || '00:00',
                location: document.getElementById('eventLocation').value,
                description: document.getElementById('eventDescription').value,
                type: document.getElementById('eventType').value,
                status: document.getElementById('eventStatus').value,
                color: document.getElementById('eventColor').value,
            };

            console.log('Submitting event:', formData);

            const response = await fetch('/api/calendar', {
                method: 'POST',
                headers: {
                    'Authorization': `Bearer ${this.authToken}`,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify(formData)
            });

            console.log('Response status:', response.status);
            const result = await response.json();
            console.log('Response data:', result);

            if (response.ok && result.success) {
                // Add to events object
                const dateStr = formData.date;
                if (!this.events[dateStr]) {
                    this.events[dateStr] = [];
                }
                
                // Ensure we have the correct event data structure
                const eventData = result.data;
                this.events[dateStr].push(eventData);

                console.log('Event added to calendar, total for date:', this.events[dateStr].length);
                console.log('All events:', this.events);
                
                // Save to cache immediately
                this.saveEventsToCache();

                // Show success message
                successDiv.style.display = 'flex';
                
                // Close modal and refresh calendar
                setTimeout(() => {
                    this.renderCalendar();
                    this.closeEventModal();
                    form.reset();
                }, 1500);
            } else {
                const errorMsg = result.message || 'Terjadi kesalahan saat menyimpan penanda';
                errorDiv.style.display = 'flex';
                document.getElementById('errorMessage').textContent = errorMsg;
                console.error('API Error:', result);
            }
        } catch (error) {
            errorDiv.style.display = 'flex';
            document.getElementById('errorMessage').textContent = 'Error: ' + error.message;
            console.error('Fetch error:', error);
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-check"></i> Simpan Penanda';
        }
    }

    showEventDetails(events, dateStr) {
        const detailsBody = document.getElementById('eventDetailsBody');
        detailsBody.innerHTML = '';

        if (events.length === 1) {
            this.selectedEventId = events[0].id;
            detailsBody.innerHTML = this.renderEventDetail(events[0]);
        } else {
            // Multiple events
            let html = '<div class="events-list">';
            events.forEach(event => {
                html += `
                    <div class="event-item-summary" onclick="calendarManager.selectEventFromList('${event.id}')">
                        <div style="display: flex; gap: 10px; align-items: center; padding: 12px; border-bottom: 1px solid #e2e8f0; cursor: pointer; border-radius: 6px; transition: all 0.3s ease;"
                             onmouseover="this.style.background='#f8fafc'"
                             onmouseout="this.style.background='white'">
                            <div style="width: 12px; height: 12px; border-radius: 3px; background-color: ${event.color};"></div>
                            <div style="flex: 1;">
                                <div style="font-weight: 600; color: #1e293b;">${event.title}</div>
                                <div style="font-size: 12px; color: #64748b;">${event.time}</div>
                            </div>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            detailsBody.innerHTML = html;
        }

        document.getElementById('eventDetailsModal').style.display = 'flex';
    }

    selectEventFromList(eventId) {
        // Find event in events
        for (const date in this.events) {
            const event = this.events[date].find(e => e.id === eventId);
            if (event) {
                this.selectedEventId = eventId;
                const detailsBody = document.getElementById('eventDetailsBody');
                detailsBody.innerHTML = this.renderEventDetail(event);
                return;
            }
        }
    }

    showDeleteMenu(clickEvent, eventId, eventTitle) {
        // Remove any existing menu
        const existingMenu = document.getElementById('eventContextMenu');
        if (existingMenu) {
            existingMenu.remove();
        }

        // Create context menu
        const menu = document.createElement('div');
        menu.id = 'eventContextMenu';
        menu.style.cssText = `
            position: fixed;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 10000;
            min-width: 200px;
            top: ${clickEvent.pageY}px;
            left: ${clickEvent.pageX}px;
        `;

        menu.innerHTML = `
            <div style="padding: 8px 0;">
                <button onclick="calendarManager.deleteEventFromMenu('${eventId}', '${eventTitle.replace(/'/g, "\\'")}'); document.getElementById('eventContextMenu').remove();" style="width: 100%; padding: 10px 16px; background: none; border: none; text-align: left; cursor: pointer; font-size: 14px; transition: all 0.2s ease; display: flex; align-items: center; gap: 10px; color: #ef4444;"
                        onmouseover="this.style.background='#fef2f2'"
                        onmouseout="this.style.background='none'">
                    <i class="fas fa-trash"></i>
                    <span>Hapus Penanda: "${eventTitle}"</span>
                </button>
            </div>
        `;

        document.body.appendChild(menu);

        // Close menu when clicking outside
        setTimeout(() => {
            document.addEventListener('click', function closeMenu(e) {
                if (!menu.contains(e.target)) {
                    menu.remove();
                    document.removeEventListener('click', closeMenu);
                }
            });
        }, 100);
    }

    async deleteEventFromMenu(eventId, eventTitle) {
        if (!confirm(`Apakah Anda yakin ingin menghapus penanda "${eventTitle}"?`)) return;

        try {
            const response = await fetch(`/api/calendar/${eventId}`, {
                method: 'DELETE',
                headers: {
                    'Authorization': `Bearer ${this.authToken}`,
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                }
            });

            if (response.ok) {
                // Remove from local events
                for (const date in this.events) {
                    this.events[date] = this.events[date].filter(e => e.id !== eventId);
                    if (this.events[date].length === 0) {
                        delete this.events[date];
                    }
                }
                
                // Save to cache after deletion
                this.saveEventsToCache();

                this.closeDetailsModal();
                this.renderCalendar();
                alert('✓ Penanda berhasil dihapus');
            } else {
                alert('✗ Gagal menghapus penanda');
            }
        } catch (error) {
            console.error('Error deleting event:', error);
            alert('✗ Terjadi kesalahan saat menghapus penanda');
        }
    }

    renderEventDetail(event) {
        const statusColors = {
            'pending': '#f59e0b',
            'completed': '#10b981',
            'cancelled': '#ef4444'
        };

        const typeLabels = {
            'assignment': 'Tugas',
            'exam': 'Ujian',
            'meeting': 'Pertemuan',
            'deadline': 'Deadline',
            'other': 'Lainnya'
        };

        const statusLabels = {
            'pending': 'Pending',
            'completed': 'Selesai',
            'cancelled': 'Dibatalkan'
        };

        return `
            <div class="event-detail-item">
                <div class="event-detail-label">Judul</div>
                <div class="event-detail-value">${event.title}</div>
            </div>

            <div class="event-detail-item">
                <div class="event-detail-label">Tanggal & Waktu</div>
                <div class="event-detail-value">${event.date} ${event.time}</div>
            </div>

            ${event.location ? `
                <div class="event-detail-item">
                    <div class="event-detail-label">Lokasi</div>
                    <div class="event-detail-value">${event.location}</div>
                </div>
            ` : ''}

            ${event.description ? `
                <div class="event-detail-item">
                    <div class="event-detail-label">Deskripsi</div>
                    <div class="event-detail-value">${event.description}</div>
                </div>
            ` : ''}

            <div class="event-detail-item">
                <div class="event-detail-label">Tipe</div>
                <div class="event-detail-badge" style="background: #dbeafe; color: #1e40af;">
                    ${typeLabels[event.type] || event.type}
                </div>
            </div>

            <div class="event-detail-item">
                <div class="event-detail-label">Status</div>
                <div class="event-detail-badge" style="background: ${statusColors[event.status] || '#94a3b8'}20; color: ${statusColors[event.status] || '#94a3b8'};">
                    ${statusLabels[event.status] || event.status}
                </div>
            </div>

            <div class="event-detail-item">
                <div class="event-detail-label">Warna</div>
                <div class="event-detail-color" style="background-color: ${event.color};"></div>
            </div>
        `;
    }

    closeDetailsModal() {
        document.getElementById('eventDetailsModal').style.display = 'none';
    }

    async deleteEvent() {
        if (!this.selectedEventId) return;
        
        if (!confirm('Apakah Anda yakin ingin menghapus penanda ini?')) return;

        try {
            const response = await fetch(`/api/calendar/${this.selectedEventId}`, {
                method: 'DELETE',
                headers: {
                    'Authorization': `Bearer ${this.authToken}`,
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                }
            });

            if (response.ok) {
                // Remove from local events
                for (const date in this.events) {
                    this.events[date] = this.events[date].filter(e => e.id !== this.selectedEventId);
                    if (this.events[date].length === 0) {
                        delete this.events[date];
                    }
                }
                
                // Save to cache after deletion
                this.saveEventsToCache();

                this.closeDetailsModal();
                this.renderCalendar();
            } else {
                alert('Gagal menghapus penanda');
            }
        } catch (error) {
            console.error('Error deleting event:', error);
            alert('Terjadi kesalahan saat menghapus penanda');
        }
    }

    previousMonth() {
        this.currentDate.setMonth(this.currentDate.getMonth() - 1);
        this.renderCalendar();
    }

    nextMonth() {
        this.currentDate.setMonth(this.currentDate.getMonth() + 1);
        this.renderCalendar();
    }
}

// Initialize when DOM is ready
let calendarManager;
document.addEventListener('DOMContentLoaded', () => {
    calendarManager = new CalendarEventManager();
});
</script>
