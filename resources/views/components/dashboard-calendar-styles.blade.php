<style>
/* Calendar Modal Styling */
#calendarModal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 99999;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
}

#calendarModal.active {
    opacity: 1;
    visibility: visible;
}

.calendar-modal-content {
    background: white;
    border-radius: 12px;
    width: 90%;
    max-width: 600px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
}

.calendar-navigation {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 24px;
    border-bottom: 1px solid #e2e8f0;
    position: relative;
}

.calendar-nav-btn {
    background: none;
    border: none;
    color: #1e293b;
    font-size: 18px;
    cursor: pointer;
    padding: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    border-radius: 6px;
}

.calendar-nav-btn:hover {
    background-color: #f1f5f9;
}

.calendar-navigation h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    color: #1e293b;
}

.modal-close {
    background: none;
    border: none;
    color: #64748b;
    font-size: 24px;
    cursor: pointer;
    padding: 0;
    transition: all 0.3s ease;
}

.modal-close:hover {
    color: #1e293b;
    transform: scale(1.1);
}

/* Calendar Grid */
#calendarGrid {
    padding: 24px;
}

.calendar-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 8px;
    margin-bottom: 24px;
}

.calendar-day-header {
    text-align: center;
    font-weight: 700;
    color: #64748b;
    font-size: 12px;
    padding: 12px 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.calendar-day {
    aspect-ratio: 1;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    background: white;
    color: #1e293b;
    font-size: 14px;
    position: relative;
    overflow: hidden;
}

.calendar-day:hover:not(.other-month) {
    border-color: #3b82f6;
    background-color: #eff6ff;
}

.calendar-day.other-month {
    color: #cbd5e1;
    background: #f8fafc;
    cursor: default;
}

.calendar-day.today {
    border: 2px solid #3b82f6;
    background: #eff6ff;
}

.calendar-day.marked {
    color: white;
    font-weight: 700;
}

/* Marked Dates Section */
.marked-dates-section {
    padding: 0 24px 24px 24px;
    border-top: 1px solid #e2e8f0;
    border-bottom: 1px solid #e2e8f0;
}

#markedDatesList {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.marked-date-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px;
    background: #f8fafc;
    border-left: 4px solid #3b82f6;
    border-radius: 6px;
    transition: all 0.3s ease;
}

.marked-date-item:hover {
    background: #e2e8f0;
}

.marked-date-item-text {
    flex: 1;
}

.marked-date-item-title {
    font-weight: 600;
    color: #1e293b;
    font-size: 14px;
}

.marked-date-item-date {
    font-size: 12px;
    color: #64748b;
    margin-top: 4px;
}

.marked-date-item-delete {
    background: none;
    border: none;
    color: #ef4444;
    cursor: pointer;
    padding: 6px;
    font-size: 14px;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.marked-date-item-delete:hover {
    color: #dc2626;
    transform: scale(1.1);
}

/* Add Mark Form */
.add-mark-form {
    padding: 24px;
    background: #f8fafc;
    border-radius: 8px;
    margin-top: 24px;
}

.form-group {
    margin-bottom: 16px;
}

.form-group:last-child {
    margin-bottom: 0;
}

.form-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 8px;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 10px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 14px;
    font-family: inherit;
    transition: all 0.3s ease;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    outline: none;
    border-color: #3b82f6;
    background-color: #eff6ff;
}

.form-group textarea {
    resize: vertical;
    min-height: 80px;
    max-height: 150px;
}

/* Color Picker */
.color-picker {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.color-option {
    width: 40px;
    height: 40px;
    border-radius: 6px;
    cursor: pointer;
    border: 3px solid transparent;
    transition: all 0.3s ease;
}

.color-option:hover {
    transform: scale(1.1);
}

.color-option.selected {
    border-color: #1e293b;
    box-shadow: 0 0 8px rgba(0, 0, 0, 0.2);
}

/* Submit Button */
.submit-mark-btn {
    width: 100%;
    padding: 12px;
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
    border: none;
    border-radius: 6px;
    font-weight: 700;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 8px;
}

.submit-mark-btn:hover {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
}

.submit-mark-btn:active {
    transform: translateY(0);
}

/* Event Detail Modal */
#eventDetailModal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1001;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
}

#eventDetailModal.active {
    opacity: 1;
    visibility: visible;
}

.event-detail-modal-content {
    background: white;
    border-radius: 12px;
    width: 90%;
    max-width: 500px;
    padding: 28px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    position: relative;
}

#eventDetailContent {
    color: #1e293b;
}

/* Dark Mode Support */
@media (prefers-color-scheme: dark) {
    .calendar-modal-content,
    .event-detail-modal-content {
        background: #1e293b;
        color: #f1f5f9;
    }

    .calendar-navigation {
        border-bottom-color: #334155;
    }

    .calendar-nav-btn,
    .modal-close {
        color: #f1f5f9;
    }

    .calendar-nav-btn:hover {
        background-color: #334155;
    }

    .modal-close:hover {
        color: #f1f5f9;
    }

    .calendar-navigation h3 {
        color: #f1f5f9;
    }

    .calendar-day-header {
        color: #94a3b8;
    }

    .calendar-day {
        border-color: #334155;
        background: #0f172a;
        color: #f1f5f9;
    }

    .calendar-day:hover:not(.other-month) {
        border-color: #60a5fa;
        background-color: #1e3a8a;
    }

    .calendar-day.other-month {
        color: #475569;
        background: #334155;
    }

    .calendar-day.today {
        border-color: #60a5fa;
        background: #1e3a8a;
    }

    .marked-dates-section {
        border-top-color: #334155;
        border-bottom-color: #334155;
    }

    .marked-date-item {
        background: #334155;
    }

    .marked-date-item:hover {
        background: #475569;
    }

    .marked-date-item-title {
        color: #f1f5f9;
    }

    .add-mark-form {
        background: #334155;
    }

    .form-group label {
        color: #f1f5f9;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        background: #1e293b;
        border-color: #475569;
        color: #f1f5f9;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        border-color: #60a5fa;
        background-color: #1e3a8a;
    }

    #eventDetailContent {
        color: #f1f5f9;
    }
}

/* Responsive Design */
@media (max-width: 640px) {
    .calendar-modal-content,
    .event-detail-modal-content {
        width: 95%;
        max-height: 95vh;
    }

    .calendar-grid {
        gap: 4px;
    }

    .calendar-day {
        font-size: 12px;
    }

    .add-mark-form {
        padding: 16px;
    }

    .color-picker {
        gap: 8px;
    }

    .color-option {
        width: 36px;
        height: 36px;
    }
}
</style>
