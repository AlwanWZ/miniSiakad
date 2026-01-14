// Calendar Functions - Reusable untuk semua pages
// Usage: Include this file di halaman yang butuh calendar

let currentDate = new Date();
let selectedColor = '#3b82f6';
let markedDates = [];
let currentEventId = null;

function openCalendarModal() {
    console.log('Opening calendar modal, loading marked dates...');
    markedDates = [];
    const modal = document.getElementById('calendarModal');
    if (modal) {
        // Add active class first to show modal
        modal.classList.add('active');
        
        // Temporarily disable overlay click to close
        const overlay = modal;
        overlay.style.pointerEvents = 'none';
        
        loadMarkedDates().then((data) => {
            console.log('Marked dates loaded:', markedDates);
            renderCalendar();
            renderMarkedDatesList();
            
            // Re-enable pointer events after content is loaded
            overlay.style.pointerEvents = 'auto';
            
            // Setup overlay click handler to close modal
            overlay.onclick = function(event) {
                // Only close if clicking on overlay, not on modal-content
                if (event.target === overlay) {
                    closeCalendarModal();
                }
            };
        }).catch(error => {
            console.error('Error loading marked dates in modal:', error);
            alert('Terjadi kesalahan saat memuat penanda. Cek browser console.');
            // Re-enable pointer events even on error
            overlay.style.pointerEvents = 'auto';
        });
    }
}

function closeCalendarModal() {
    const modal = document.getElementById('calendarModal');
    if (modal) {
        modal.classList.remove('active');
    }
}

function previousMonth() {
    currentDate.setMonth(currentDate.getMonth() - 1);
    renderCalendar();
}

function nextMonth() {
    currentDate.setMonth(currentDate.getMonth() + 1);
    renderCalendar();
}

function renderCalendar() {
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();
    
    const monthYearEl = document.getElementById('monthYear');
    if (monthYearEl) {
        monthYearEl.textContent = currentDate.toLocaleString('id-ID', { month: 'long', year: 'numeric' });
    }

    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);
    const daysInMonth = lastDay.getDate();
    const startingDayOfWeek = firstDay.getDay();

    let calendarHtml = '<div class="calendar-grid">';
    
    const days = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
    days.forEach(day => {
        calendarHtml += `<div class="calendar-day-header">${day}</div>`;
    });

    // Days from previous month
    for (let i = startingDayOfWeek - 1; i >= 0; i--) {
        const prevDate = new Date(year, month, -i);
        calendarHtml += `<div class="calendar-day other-month">${prevDate.getDate()}</div>`;
    }

    // Days of current month
    const today = new Date();
    for (let day = 1; day <= daysInMonth; day++) {
        const date = new Date(year, month, day);
        const dateStr = date.toISOString().split('T')[0];
        const isToday = date.toDateString() === today.toDateString();
        const markedEvents = markedDates.filter(md => md.date === dateStr);
        
        let classList = 'calendar-day';
        let style = '';
        let content = `<div style="font-weight: 700; font-size: 16px; color: inherit;">${day}</div>`;
        
        if (isToday) classList += ' today';
        
        if (markedEvents.length > 0) {
            classList += ' marked';
            const primaryEvent = markedEvents[0];
            style = `background-color: ${primaryEvent.color || '#3b82f6'}; border: 2px solid ${primaryEvent.color || '#3b82f6'}; color: white !important;`;
            
            content += `<div style="font-size: 11px; color: white !important; font-weight: 600; margin-top: 4px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${primaryEvent.title}</div>`;
            
            if (markedEvents.length > 1) {
                content += `<div style="font-size: 10px; color: white !important; margin-top: 2px; letter-spacing: 2px;">•••</div>`;
            }
        }

        calendarHtml += `
            <div class="${classList}" style="${style}" onclick="showEventList('${dateStr}')" title="${markedEvents.map(e => e.title).join(', ')}">
                ${content}
            </div>
        `;
    }

    // Days from next month
    const remainingDays = 42 - (startingDayOfWeek - 1 + daysInMonth);
    for (let day = 1; day <= remainingDays; day++) {
        calendarHtml += `<div class="calendar-day other-month">${day}</div>`;
    }

    calendarHtml += '</div>';
    const calendarGrid = document.getElementById('calendarGrid');
    if (calendarGrid) {
        calendarGrid.innerHTML = calendarHtml;
    }
}

function selectDate(dateStr) {
    const markDateEl = document.getElementById('markDate');
    if (markDateEl) {
        markDateEl.value = dateStr;
    }
}

function showEventList(dateStr) {
    const eventsOnDate = markedDates.filter(md => md.date === dateStr);
    console.log(`Events on ${dateStr}:`, eventsOnDate);
    
    if (eventsOnDate.length === 0) {
        alert('Tidak ada penanda pada tanggal ini');
        return;
    } else if (eventsOnDate.length === 1) {
        showEventDetail(dateStr);
    } else {
        showEventListModal(dateStr, eventsOnDate);
    }
}

function showEventListModal(dateStr, eventsOnDate) {
    let html = `
        <div style="margin-bottom: 16px;">
            <h3 style="font-size: 18px; font-weight: 700; color: #1e293b; margin: 0 0 4px 0;">
                ${new Date(dateStr).toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}
            </h3>
            <p style="font-size: 12px; color: #64748b; margin: 0;">${eventsOnDate.length} penanda</p>
        </div>
    `;
    
    eventsOnDate.forEach((event, index) => {
        html += `
            <div style="
                background: #f8fafc;
                border-left: 4px solid ${event.color || '#3b82f6'};
                border-radius: 6px;
                padding: 12px;
                margin-bottom: 8px;
                cursor: pointer;
                transition: all 0.3s ease;
            " onclick="showEventDetail('${dateStr}', ${index})" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f8fafc'">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div style="flex: 1;">
                        <div style="font-weight: 600; color: #1e293b; font-size: 14px;">${event.title}</div>
                        <div style="font-size: 12px; color: #64748b; margin-top: 4px;">
                            <i class="fas fa-clock" style="margin-right: 4px;"></i>${event.time || '-'} | ${event.type || '-'}
                        </div>
                    </div>
                    <button onclick="event.stopPropagation(); deleteEventQuick('${event.id}')" style="
                        background: #ef4444;
                        border: none;
                        color: white;
                        width: 32px;
                        height: 32px;
                        border-radius: 4px;
                        cursor: pointer;
                        transition: all 0.3s ease;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    " onmouseover="this.style.background='#dc2626'" onmouseout="this.style.background='#ef4444'">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
    });
    
    html += `
        <button onclick="closeEventDetail()" style="
            width: 100%;
            padding: 10px;
            background: #64748b;
            border: none;
            border-radius: 6px;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 12px;
        " onmouseover="this.style.background='#475569'" onmouseout="this.style.background='#64748b'">
            <i class="fas fa-times"></i> Tutup
        </button>
    `;
    
    const eventDetailContent = document.getElementById('eventDetailContent');
    if (eventDetailContent) {
        eventDetailContent.innerHTML = html;
    }
    const eventDetailModal = document.getElementById('eventDetailModal');
    if (eventDetailModal) {
        eventDetailModal.classList.add('active');
    }
}

function deleteEventQuick(eventId) {
    if (confirm('Hapus penanda ini?')) {
        console.log('🗑️ Quick delete event:', eventId);
        deleteMark(eventId);
    }
}

function showEventDetail(dateStr, eventIndex = 0) {
    const eventsOnDate = markedDates.filter(md => md.date === dateStr);
    const event = eventsOnDate[eventIndex] || eventsOnDate[0];
    
    if (!event) {
        alert('Event tidak ditemukan');
        return;
    }
    
    currentEventId = event.id;
    const eventDetailDate = document.getElementById('eventDetailDate');
    const eventDetailTitle = document.getElementById('eventDetailTitle');
    const eventDetailTime = document.getElementById('eventDetailTime');
    const eventDetailType = document.getElementById('eventDetailType');
    const eventDetailDesc = document.getElementById('eventDetailDesc');
    const eventDetailColor = document.getElementById('eventDetailColor');
    
    if (eventDetailDate) eventDetailDate.textContent = new Date(event.date).toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
    if (eventDetailTitle) eventDetailTitle.textContent = event.title || 'Tanpa Judul';
    if (eventDetailTime) eventDetailTime.textContent = event.time || '-';
    if (eventDetailType) eventDetailType.textContent = event.type || '-';
    if (eventDetailDesc) eventDetailDesc.textContent = event.description || 'Tidak ada deskripsi';
    if (eventDetailColor) eventDetailColor.style.backgroundColor = event.color || '#3b82f6';
    
    const eventDetailModal = document.getElementById('eventDetailModal');
    if (eventDetailModal) {
        eventDetailModal.classList.add('active');
    }
    console.log('Opened event detail:', currentEventId);
}

function deleteEventDetail() {
    if (!currentEventId) {
        alert('❌ Event ID tidak ditemukan');
        return;
    }
    if (confirm('Hapus event ini?')) {
        console.log('🗑️ Deleting event with ID:', currentEventId);
        deleteMark(currentEventId);
        closeEventDetail();
    }
}

function closeEventDetail() {
    const eventDetailModal = document.getElementById('eventDetailModal');
    if (eventDetailModal) {
        eventDetailModal.classList.remove('active');
    }
}

function selectColor(element, color) {
    document.querySelectorAll('.color-option').forEach(el => {
        el.classList.remove('selected');
    });
    element.classList.add('selected');
    selectedColor = color;
}

function saveMark() {
    const markDate = document.getElementById('markDate');
    const markTitle = document.getElementById('markTitle');
    const markDesc = document.getElementById('markDesc');
    const markType = document.getElementById('markType');
    
    const date = markDate ? markDate.value : '';
    const title = markTitle ? markTitle.value : '';
    const description = markDesc ? markDesc.value : '';
    const type = markType ? markType.value : 'personal';

    if (!date || !title) {
        alert('Tanggal dan judul harus diisi!');
        return;
    }

    const eventId = 'event_' + Date.now();
    const eventData = {
        id: eventId,
        title: title,
        date: date,
        description: description,
        type: type,
        color: selectedColor,
        created_at: new Date().toISOString(),
        updated_at: new Date().toISOString()
    };

    console.log('Saving event:', eventData);

    saveEventToFirestore(eventData)
        .then(success => {
            if (success) {
                if (markDate) markDate.value = '';
                if (markTitle) markTitle.value = '';
                if (markDesc) markDesc.value = '';
                if (markType) markType.value = 'personal';
                selectedColor = '#3b82f6';
                
                loadMarkedDates();
                renderCalendar();
                
                alert('✅ Penanda berhasil disimpan ke Firestore!');
            } else {
                alert('❌ Gagal menyimpan ke Firestore');
            }
        })
        .catch(error => {
            console.error('Error saving to Firestore:', error);
            alert('❌ Gagal menyimpan ke Firestore:\n' + error.message);
        });
}

function saveEventToFirestore(eventData) {
    console.log('Saving event to Firestore:', eventData);
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    
    return fetch('/api/calendar/events', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        credentials: 'same-origin',
        body: JSON.stringify(eventData)
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.json().then(data => {
            console.log('Response data:', data);
            if (!response.ok) {
                throw new Error(data.message || 'Failed to save event');
            }
            return data;
        });
    })
    .then(data => {
        console.log('Success:', data);
        return data.success || data.data;
    })
    .catch(error => {
        console.error('Error saving to Firestore:', error);
        console.error('Error message:', error.message);
        throw error;
    });
}

function loadMarkedDates() {
    console.log('loadMarkedDates called - fetching /api/calendar/events from Firestore');
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    
    return fetch('/api/calendar/events', {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        credentials: 'include'
    })
    .then(response => {
        console.log('Response from /api/calendar/events:', response.status, response.statusText);
        if (response.status === 401) {
            throw new Error('Tidak terautentikasi (401). Silahkan login terlebih dahulu.');
        }
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('✓ Firestore API Response data:', data);
        
        if (data.success && data.data) {
            console.log('Found data.data (success format):', data.data);
            markedDates = Array.isArray(data.data) ? data.data : [];
        } else if (Array.isArray(data)) {
            console.log('Direct array response:', data);
            markedDates = data;
        } else if (data.data && Array.isArray(data.data)) {
            console.log('Found nested data.data:', data.data);
            markedDates = data.data;
        } else {
            console.warn('Unexpected response format:', data);
            markedDates = [];
        }
        
        console.log('✓ Marked dates loaded from Firestore. Total:', markedDates.length);
        if (markedDates.length > 0) {
            console.log('Sample data:', markedDates[0]);
        }
        renderMarkedDatesList();
        return markedDates;
    })
    .catch(error => {
        console.error('✗ Error loading from Firestore:', error);
        console.error('Error message:', error.message);
        markedDates = [];
        renderMarkedDatesList();
        return [];
    });
}

function renderMarkedDatesList() {
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();
    const monthMarked = markedDates.filter(md => {
        const mdDate = new Date(md.date);
        return mdDate.getFullYear() === year && mdDate.getMonth() === month;
    });

    let html = '';
    if (monthMarked.length === 0) {
        html = '<p style="text-align: center; color: #cbd5e1; font-size: 13px;">Tidak ada penanda bulan ini</p>';
    } else {
        monthMarked.forEach(md => {
            html += `
                <div class="marked-date-item" style="border-left-color: ${md.color}">
                    <div class="marked-date-item-text">
                        <div class="marked-date-item-title">${md.title}</div>
                        <div class="marked-date-item-date">${new Date(md.date).toLocaleDateString('id-ID')}</div>
                    </div>
                    <button class="marked-date-item-delete" onclick="deleteMark('${md.id}')">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `;
        });
    }
    
    const markedDatesList = document.getElementById('markedDatesList');
    if (markedDatesList) {
        markedDatesList.innerHTML = html;
    }
}

function deleteMark(id) {
    if (confirm('Hapus penanda ini?')) {
        console.log('🗑️ Deleting mark with id:', id);
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        console.log('CSRF Token:', csrfToken ? 'Present' : 'Missing');
        
        fetch(`/api/calendar/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken || '',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            credentials: 'include'
        })
        .then(response => {
            console.log('📨 Delete response status:', response.status, response.statusText);
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('✅ Delete response data:', data);
            if (data.success) {
                console.log('✓ Penanda berhasil dihapus dari Firestore');
                loadMarkedDates().then(() => {
                    console.log('✓ Marked dates reloaded after delete');
                    renderCalendar();
                    renderMarkedDatesList();
                });
                alert('✓ Penanda berhasil dihapus');
            } else {
                throw new Error(data.message || 'Delete returned success=false');
            }
        })
        .catch(error => {
            console.error('❌ Delete error:', error.message);
            console.error('Full error:', error);
            alert('❌ Terjadi kesalahan: ' + error.message);
        });
    }
}
