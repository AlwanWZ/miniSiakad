<!-- Global Calendar Modal - Accessible from anywhere -->
<div class="modal-overlay" id="globalCalendarModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.5); z-index: 1000; align-items: center; justify-content: center; animation: fadeIn 0.3s ease;">
    <div class="modal-content calendar-modal-content" style="background: white; border-radius: 16px; padding: 28px; width: 90%; max-width: 500px; max-height: 80vh; overflow-y: auto; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3); animation: slideUp 0.3s ease;">
        <!-- Header -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="font-size: 24px; font-weight: 700; color: #1e293b;">Kalender & Catatan</h2>
            <button class="modal-close" onclick="closeGlobalCalendarModal()" style="position: absolute; right: 24px; top: 24px; background: none; border: none; font-size: 24px; cursor: pointer; color: #64748b; transition: color 0.3s ease;" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#64748b'">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Navigation -->
        <div class="calendar-navigation" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <button onclick="previousMonthGlobal()" class="calendar-nav-btn" style="background: #3b82f6; color: white; border: none; padding: 8px 12px; border-radius: 6px; cursor: pointer; font-weight: 600; transition: background 0.3s ease;">
                <i class="fas fa-chevron-left"></i>
            </button>
            <h3 id="monthYearDisplay" style="font-size: 16px; font-weight: 700; color: #1e293b; min-width: 150px; text-align: center;"></h3>
            <button onclick="nextMonthGlobal()" class="calendar-nav-btn" style="background: #3b82f6; color: white; border: none; padding: 8px 12px; border-radius: 6px; cursor: pointer; font-weight: 600; transition: background 0.3s ease;">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>

        <!-- Calendar Grid -->
        <div id="globalCalendarGrid" class="calendar-grid" style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 8px; margin-bottom: 20px;"></div>

        <!-- Marked Dates Section -->
        <div class="marked-dates-section" id="globalMarkedDatesSection" style="border-top: 1px solid #e2e8f0; padding-top: 20px;">
            <h4 style="font-size: 14px; font-weight: 700; color: #1e293b; margin-bottom: 12px;">Catatan Penting</h4>
            <div id="globalMarkedDatesList" style="max-height: 200px; overflow-y: auto;"></div>
        </div>

        <!-- Add Mark Form -->
        <div class="add-mark-form" style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #e2e8f0;">
            <h4 style="font-size: 14px; font-weight: 700; color: #1e293b; margin-bottom: 12px;">Tambah Catatan</h4>
            
            <div class="form-group" style="margin-bottom: 12px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 6px;">Tanggal</label>
                <input type="date" id="globalMarkDate" style="width: 100%; padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; color: #1e293b;">
            </div>

            <div class="form-group" style="margin-bottom: 12px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 6px;">Judul Catatan</label>
                <input type="text" id="globalMarkTitle" placeholder="Judul catatan..." style="width: 100%; padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; color: #1e293b;">
            </div>

            <div class="form-group" style="margin-bottom: 12px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 6px;">Warna</label>
                <div class="color-picker" style="display: flex; gap: 8px;">
                    <div class="color-option" onclick="selectColorGlobal(this, '#3b82f6')" style="width: 32px; height: 32px; background: #3b82f6; border-radius: 6px; cursor: pointer; border: 2px solid #3b82f6; transition: transform 0.2s ease;" title="Biru"></div>
                    <div class="color-option" onclick="selectColorGlobal(this, '#ef4444')" style="width: 32px; height: 32px; background: #ef4444; border-radius: 6px; cursor: pointer; border: 2px solid transparent; transition: transform 0.2s ease;" title="Merah"></div>
                    <div class="color-option" onclick="selectColorGlobal(this, '#10b981')" style="width: 32px; height: 32px; background: #10b981; border-radius: 6px; cursor: pointer; border: 2px solid transparent; transition: transform 0.2s ease;" title="Hijau"></div>
                    <div class="color-option" onclick="selectColorGlobal(this, '#f59e0b')" style="width: 32px; height: 32px; background: #f59e0b; border-radius: 6px; cursor: pointer; border: 2px solid transparent; transition: transform 0.2s ease;" title="Kuning"></div>
                    <div class="color-option" onclick="selectColorGlobal(this, '#8b5cf6')" style="width: 32px; height: 32px; background: #8b5cf6; border-radius: 6px; cursor: pointer; border: 2px solid transparent; transition: transform 0.2s ease;" title="Ungu"></div>
                </div>
            </div>

            <button onclick="saveMarkGlobal()" style="width: 100%; padding: 10px; background: #3b82f6; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; transition: background 0.3s ease; font-size: 13px;" onmouseover="this.style.background='#2563eb'" onmouseout="this.style.background='#3b82f6'">
                <i class="fas fa-save mr-2"></i> Simpan Catatan
            </button>
        </div>
    </div>
</div>

<script>
// Global variables for calendar
let globalCurrentDate = new Date();
let globalSelectedColor = '#3b82f6';
let globalMarkedDates = [];

// Open Global Calendar Modal
function openGlobalCalendarModal() {
    console.log('🗓️ Opening global calendar modal');
    const modal = document.getElementById('globalCalendarModal');
    if (!modal) {
        console.error('❌ Global calendar modal not found in DOM');
        return false;
    }
    
    try {
        modal.style.display = 'flex';
        modal.style.visibility = 'visible';
        modal.style.opacity = '1';
        renderGlobalCalendar();
        loadGlobalMarkedDates();
        
        // Set today as default date
        const today = new Date();
        const markDateInput = document.getElementById('globalMarkDate');
        if (markDateInput) {
            markDateInput.valueAsDate = today;
        }
        
        console.log('✅ Global calendar modal opened successfully');
        return true;
    } catch (error) {
        console.error('❌ Error opening calendar:', error);
        return false;
    }
}

// Close Global Calendar Modal
function closeGlobalCalendarModal() {
    console.log('🗓️ Closing global calendar modal');
    const modal = document.getElementById('globalCalendarModal');
    if (modal) {
        modal.style.display = 'none';
        modal.style.visibility = 'hidden';
        modal.style.opacity = '0';
        console.log('✅ Global calendar modal closed');
    }
}

// Previous Month
function previousMonthGlobal() {
    globalCurrentDate.setMonth(globalCurrentDate.getMonth() - 1);
    renderGlobalCalendar();
}

// Next Month
function nextMonthGlobal() {
    globalCurrentDate.setMonth(globalCurrentDate.getMonth() + 1);
    renderGlobalCalendar();
}

// Render Calendar
function renderGlobalCalendar() {
    const year = globalCurrentDate.getFullYear();
    const month = globalCurrentDate.getMonth();
    
    // Update header
    const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'];
    document.getElementById('monthYearDisplay').textContent = monthNames[month] + ' ' + year;
    
    // Get first day of month and number of days
    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const daysInPrevMonth = new Date(year, month, 0).getDate();
    
    const grid = document.getElementById('globalCalendarGrid');
    grid.innerHTML = '';
    
    // Day headers
    const dayHeaders = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    dayHeaders.forEach(day => {
        const header = document.createElement('div');
        header.style.cssText = 'text-align: center; font-weight: 700; color: #64748b; font-size: 12px; padding: 8px;';
        header.textContent = day;
        grid.appendChild(header);
    });
    
    // Previous month days
    for (let i = firstDay - 1; i >= 0; i--) {
        const day = document.createElement('div');
        day.style.cssText = 'text-align: center; padding: 8px; color: #cbd5e1; font-size: 13px; font-weight: 600; border-radius: 6px; background: #f8fafc;';
        day.textContent = daysInPrevMonth - i;
        grid.appendChild(day);
    }
    
    // Current month days
    for (let date = 1; date <= daysInMonth; date++) {
        const day = document.createElement('div');
        const dateStr = year + '-' + String(month + 1).padStart(2, '0') + '-' + String(date).padStart(2, '0');
        const isToday = dateStr === new Date().toISOString().split('T')[0];
        const isMarked = globalMarkedDates.some(d => d.date === dateStr);
        
        day.style.cssText = `
            text-align: center; 
            padding: 8px; 
            border-radius: 6px; 
            cursor: pointer; 
            font-size: 13px; 
            font-weight: 600;
            color: #1e293b;
            background: white;
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        `;
        
        if (isToday) {
            day.style.background = '#3b82f6';
            day.style.color = 'white';
            day.style.border = '1px solid #3b82f6';
        }
        
        if (isMarked) {
            const marked = globalMarkedDates.find(d => d.date === dateStr);
            day.style.background = marked.color;
            day.style.color = 'white';
            day.style.border = `2px solid ${marked.color}`;
        }
        
        day.onmouseover = function() {
            if (!isToday && !isMarked) {
                this.style.background = '#f0f9ff';
                this.style.borderColor = '#3b82f6';
            }
        };
        day.onmouseout = function() {
            if (!isToday && !isMarked) {
                this.style.background = 'white';
                this.style.borderColor = '#e2e8f0';
            }
        };
        
        day.onclick = function() {
            document.getElementById('globalMarkDate').value = dateStr;
        };
        
        day.textContent = date;
        grid.appendChild(day);
    }
    
    // Next month days
    const totalCells = grid.children.length - 7; // Subtract day headers
    const remainingCells = 42 - totalCells;
    for (let date = 1; date <= remainingCells; date++) {
        const day = document.createElement('div');
        day.style.cssText = 'text-align: center; padding: 8px; color: #cbd5e1; font-size: 13px; font-weight: 600; border-radius: 6px; background: #f8fafc;';
        day.textContent = date;
        grid.appendChild(day);
    }
}

// Select Color
function selectColorGlobal(element, color) {
    document.querySelectorAll('.color-option').forEach(opt => {
        opt.style.border = '2px solid transparent';
    });
    element.style.border = '2px solid ' + color;
    globalSelectedColor = color;
}

// Save Mark
function saveMarkGlobal() {
    const date = document.getElementById('globalMarkDate').value;
    const title = document.getElementById('globalMarkTitle').value;
    
    if (!date || !title) {
        alert('Mohon isi tanggal dan judul catatan');
        return;
    }
    
    const eventData = {
        id: Date.now(),
        date: date,
        title: title,
        color: globalSelectedColor
    };
    
    saveEventToFirestoreGlobal(eventData);
}

// Save to Firestore
function saveEventToFirestoreGlobal(eventData) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    
    fetch('/api/marked-dates', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({
            date: eventData.date,
            title: eventData.title,
            color: eventData.color
        })
    })
    .then(res => res.json())
    .then(data => {
        console.log('✅ Catatan disimpan:', data);
        document.getElementById('globalMarkTitle').value = '';
        loadGlobalMarkedDates();
        renderGlobalCalendar();
    })
    .catch(err => {
        console.error('❌ Error:', err);
        alert('Gagal menyimpan catatan');
    });
}

// Load Marked Dates
function loadGlobalMarkedDates() {
    fetch('/api/marked-dates')
        .then(res => res.json())
        .then(data => {
            globalMarkedDates = Array.isArray(data) ? data : (data.data || []);
            renderGlobalMarkedDatesList();
            renderGlobalCalendar();
        })
        .catch(err => {
            console.error('Error loading marked dates:', err);
            globalMarkedDates = [];
        });
}

// Render Marked Dates List
function renderGlobalMarkedDatesList() {
    const list = document.getElementById('globalMarkedDatesList');
    if (!list) return;
    
    if (globalMarkedDates.length === 0) {
        list.innerHTML = '<p style="color: #64748b; font-size: 13px;">Belum ada catatan</p>';
        return;
    }
    
    list.innerHTML = globalMarkedDates.map(date => `
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px; background: #f8fafc; border-radius: 6px; margin-bottom: 8px; border-left: 4px solid ${date.color};">
            <div>
                <div style="font-weight: 600; color: #1e293b; font-size: 13px;">${date.title}</div>
                <div style="color: #64748b; font-size: 12px;">${date.date}</div>
            </div>
            <button onclick="deleteMarkGlobal(${date.id})" style="background: #ef4444; color: white; border: none; padding: 4px 8px; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: 600; transition: background 0.2s;" onmouseover="this.style.background='#dc2626'" onmouseout="this.style.background='#ef4444'">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `).join('');
}

// Delete Mark
function deleteMarkGlobal(id) {
    if (!confirm('Hapus catatan ini?')) return;
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    
    fetch(`/api/marked-dates/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(res => res.json())
    .then(data => {
        console.log('✅ Catatan dihapus');
        loadGlobalMarkedDates();
    })
    .catch(err => {
        console.error('❌ Error:', err);
        alert('Gagal menghapus catatan');
    });
}

// Close modal when clicking outside
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('globalCalendarModal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            // Only close if clicking on the overlay itself, not on modal content
            if (e.target === this) {
                console.log('📍 Clicked outside modal, closing');
                closeGlobalCalendarModal();
            }
        });
        
        // Prevent closing when clicking inside modal
        const modalContent = modal.querySelector('.modal-content');
        if (modalContent) {
            modalContent.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }
    }
});

// Export global functions
window.openGlobalCalendarModal = openGlobalCalendarModal;
window.closeGlobalCalendarModal = closeGlobalCalendarModal;
window.previousMonthGlobal = previousMonthGlobal;
window.nextMonthGlobal = nextMonthGlobal;
window.selectColorGlobal = selectColorGlobal;
window.saveMarkGlobal = saveMarkGlobal;
window.deleteMarkGlobal = deleteMarkGlobal;

</script>
