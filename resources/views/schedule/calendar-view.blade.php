<x-layout bodyClass="g-sidenav-show bg-gray-200">
    <x-navbars.sidebar activePage="schedule"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="Lịch học"></x-navbars.navs.auth>

        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-12">
                    <div class="card my-4 shadow-lg border-0">
                        <div class="card-header bg-gradient-primary pb-3 d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-0 text-white font-weight-bold">
                                    <i class="material-icons me-2" style="font-size: 28px;">calendar_today</i>
                                    Lịch học của tôi
                                </h4>
                            </div>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-light btn-sm" id="viewDay" onclick="switchView('day')">
                                    <i class="material-icons" style="font-size: 18px;">today</i> Ngày
                                </button>
                                <button type="button" class="btn btn-light btn-sm" id="viewWeek" onclick="switchView('week')">
                                    <i class="material-icons" style="font-size: 18px;">view_week</i> Tuần
                                </button>
                                <button type="button" class="btn btn-light btn-sm active" id="viewMonth" onclick="switchView('month')">
                                    <i class="material-icons" style="font-size: 18px;">calendar_month</i> Tháng
                                </button>
                            </div>
                        </div>

                        <div class="card-body px-4 py-4">
                            <!-- Phần lọc lớp học -->
                            <div class="mb-4 pb-3 border-bottom">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <label class="form-label mb-0"><strong>Lọc theo lớp học:</strong></label>
                                        <select id="classFilter" class="form-control form-control-sm" onchange="filterSchedules()" style="max-width: 300px;">
                                            <option value="">-- Tất cả lớp --</option>
                                            @foreach($schedules->pluck('classroom')->unique('id') as $classroom)
                                                <option value="{{ $classroom->id }}">{{ $classroom->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <small class="text-muted">Chọn lớp để hiển thị riêng, hoặc để trống để xem tất cả</small>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <button class="btn btn-sm btn-outline-secondary" onclick="previousPeriod()">
                                    <i class="material-icons" style="font-size: 20px;">chevron_left</i>
                                </button>
                                <h5 class="mb-0" id="calendarTitle">Tháng 2, 2026</h5>
                                <button class="btn btn-sm btn-outline-secondary" onclick="nextPeriod()">
                                    <i class="material-icons" style="font-size: 20px;">chevron_right</i>
                                </button>
                            </div>

                            <div id="monthView" class="calendar-view" style="display: block;">
                                <div class="calendar-grid">
                                    <div class="calendar-header">
                                        <div class="calendar-day-header">Thứ 2</div>
                                        <div class="calendar-day-header">Thứ 3</div>
                                        <div class="calendar-day-header">Thứ 4</div>
                                        <div class="calendar-day-header">Thứ 5</div>
                                        <div class="calendar-day-header">Thứ 6</div>
                                        <div class="calendar-day-header">Thứ 7</div>
                                        <div class="calendar-day-header">Chủ nhật</div>
                                    </div>
                                    <div class="calendar-body" id="calendarBody"></div>
                                </div>
                            </div>

                            <div id="weekView" class="calendar-view" style="display: none;">
                                <div class="week-grid" id="weekGrid"></div>
                            </div>

                            <div id="dayView" class="calendar-view" style="display: none;">
                                <div class="day-details" id="dayDetails"></div>
                            </div>

                            @if($schedules->isEmpty())
                            <div class="alert alert-info alert-dismissible fade show" role="alert">
                                <i class="material-icons align-middle me-2" style="font-size: 20px;">info</i>
                                <strong>Không có lịch học</strong> - Bạn chưa được đăng ký lớp nào.
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</x-layout>

<style>
    .calendar-grid {
        width: 100%;
        border: 1px solid #ddd;
        border-radius: 8px;
        overflow: hidden;
        background: white;
    }

    .calendar-header {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        background: #f8f9fa;
        border-bottom: 2px solid #ddd;
    }

    .calendar-day-header {
        padding: 15px;
        text-align: center;
        font-weight: bold;
        color: #333;
        border-right: 1px solid #ddd;
    }

    .calendar-day-header:last-child {
        border-right: none;
    }

    .calendar-body {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        grid-auto-rows: 120px;
        gap: 0;
    }

    .calendar-day {
        border: 1px solid #ddd;
        padding: 10px;
        min-height: 120px;
        background: white;
        position: relative;
        overflow-y: auto;
        transition: background-color 0.2s;
    }

    .calendar-day:hover {
        background-color: #f0f7ff;
    }

    .calendar-day.other-month {
        background-color: #f8f9fa;
        color: #999;
    }

    .calendar-day.today {
        background-color: #e3f2fd;
        border-left: 4px solid #2196F3;
    }

    .calendar-day-number {
        font-weight: bold;
        font-size: 14px;
        margin-bottom: 5px;
        color: #333;
    }

    .calendar-day.other-month .calendar-day-number {
        color: #999;
    }

    .schedule-item {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 4px 6px;
        border-radius: 4px;
        font-size: 11px;
        margin-bottom: 3px;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .schedule-item:hover {
        transform: scale(1.05);
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.4);
    }

    .schedule-item.more {
        background: #999;
        font-size: 10px;
        padding: 2px 4px;
    }

    .week-grid {
        display: grid;
        grid-template-columns: 100px 1fr;
        gap: 0;
        border: 1px solid #ddd;
        border-radius: 8px;
        overflow: hidden;
    }

    .week-time-column {
        background: #f8f9fa;
        border-right: 2px solid #ddd;
        display: flex;
        flex-direction: column;
    }

    .week-time-header {
        padding: 15px;
        font-weight: bold;
        text-align: center;
        border-bottom: 1px solid #ddd;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .week-time-slot {
        padding: 10px;
        text-align: center;
        border-bottom: 1px solid #ddd;
        font-size: 12px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .week-days-container {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        border-left: 1px solid #ddd;
    }

    .week-day-column {
        border-right: 1px solid #ddd;
        display: flex;
        flex-direction: column;
    }

    .week-day-column:last-child {
        border-right: none;
    }

    .week-day-header {
        padding: 15px;
        font-weight: bold;
        text-align: center;
        background: #f8f9fa;
        border-bottom: 2px solid #ddd;
        font-size: 14px;
    }

    .week-day-time-slot {
        height: 60px;
        border-bottom: 1px solid #ddd;
        padding: 5px;
        position: relative;
        overflow-y: auto;
    }

    .week-day-time-slot::-webkit-scrollbar {
        width: 4px;
    }

    .week-day-time-slot::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 2px;
    }

    .day-details {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }

    .day-schedule-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .day-schedule-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }

    .day-schedule-card h5 {
        margin-bottom: 10px;
        font-weight: bold;
    }

    .day-schedule-card p {
        margin: 5px 0;
        font-size: 14px;
    }

    .day-schedule-card .subject {
        background: rgba(255, 255, 255, 0.2);
        padding: 8px 12px;
        border-radius: 4px;
        margin: 10px 0;
    }

    .day-empty {
        text-align: center;
        padding: 40px;
        color: #999;
    }

    .day-empty i {
        font-size: 48px;
        margin-bottom: 20px;
        display: block;
        opacity: 0.5;
    }

    /* Tooltip styles */
    .schedule-item-tooltip {
        position: relative;
    }

    .schedule-item-tooltip::before,
    .schedule-item-tooltip::after {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease;
        z-index: 1000;
    }

    .schedule-item-tooltip::before {
        content: attr(data-tooltip);
        bottom: 110%;
        background: #333;
        color: white;
        padding: 8px 12px;
        border-radius: 4px;
        font-size: 12px;
        white-space: nowrap;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        margin-bottom: 5px;
    }

    .schedule-item-tooltip::after {
        content: '';
        bottom: 104%;
        border: 5px solid transparent;
        border-top-color: #333;
    }

    .schedule-item-tooltip:hover::before,
    .schedule-item-tooltip:hover::after {
        opacity: 1;
    }

    /* Responsive improvements */
    @media (max-width: 768px) {
        .calendar-body {
            grid-auto-rows: 100px;
        }

        .schedule-item {
            font-size: 10px;
            padding: 3px 4px;
        }

        .week-day-header {
            font-size: 12px;
            padding: 10px;
        }

        .day-details {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
    const scheduleData = {!! json_encode($schedules->map(function($s) {
        return [
            'id' => $s->id,
            'classroom_id' => $s->class_id,
            'classroom_name' => $s->classroom->name ?? 'N/A',
            'subject' => $s->classroom->subject->name ?? 'N/A',
            'teachers' => $s->classroom->teachers->pluck('full_name')->join(', ') ?? 'N/A',
            'date' => $s->schedule_date->format('Y-m-d'),
            'start_time' => $s->start_time,
            'end_time' => $s->end_time,
            'room' => $s->room ?? 'N/A',
            'notes' => $s->notes ?? ''
        ];
    })->toArray()) !!};

    let currentDate = new Date(2026, 1, 2);
    let currentView = 'month';
    let classifierFilter = ''; // Lọc theo lớp học
    let filteredScheduleData = [...scheduleData]; // Dữ liệu đã lọc

    function filterSchedules() {
        const classId = document.getElementById('classFilter').value;
        classifierFilter = classId;
        
        if (classId === '') {
            filteredScheduleData = [...scheduleData];
        } else {
            filteredScheduleData = scheduleData.filter(s => s.classroom_id == classId);
        }
        
        // Render lại view hiện tại
        if (currentView === 'month') renderMonthView();
        else if (currentView === 'week') renderWeekView();
        else if (currentView === 'day') renderDayView();
    }

    function switchView(view) {
        currentView = view;
        document.getElementById('monthView').style.display = view === 'month' ? 'block' : 'none';
        document.getElementById('weekView').style.display = view === 'week' ? 'block' : 'none';
        document.getElementById('dayView').style.display = view === 'day' ? 'block' : 'none';

        document.getElementById('viewMonth').classList.toggle('active', view === 'month');
        document.getElementById('viewWeek').classList.toggle('active', view === 'week');
        document.getElementById('viewDay').classList.toggle('active', view === 'day');

        if (view === 'month') renderMonthView();
        else if (view === 'week') renderWeekView();
        else if (view === 'day') renderDayView();
    }

    function previousPeriod() {
        if (currentView === 'month') {
            currentDate.setMonth(currentDate.getMonth() - 1);
        } else if (currentView === 'week') {
            currentDate.setDate(currentDate.getDate() - 7);
        } else {
            currentDate.setDate(currentDate.getDate() - 1);
        }
        switchView(currentView);
    }

    function nextPeriod() {
        if (currentView === 'month') {
            currentDate.setMonth(currentDate.getMonth() + 1);
        } else if (currentView === 'week') {
            currentDate.setDate(currentDate.getDate() + 7);
        } else {
            currentDate.setDate(currentDate.getDate() + 1);
        }
        switchView(currentView);
    }

    function renderMonthView() {
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();
        
        const monthNames = ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6',
                           'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'];
        document.getElementById('calendarTitle').textContent = monthNames[month] + ', ' + year;

        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const daysInPrevMonth = new Date(year, month, 0).getDate();

        let html = '';
        
        for (let i = (firstDay === 0 ? 6 : firstDay - 1); i > 0; i--) {
            const day = daysInPrevMonth - i + 1;
            html += `<div class="calendar-day other-month"><div class="calendar-day-number">${day}</div></div>`;
        }

        const today = new Date();
        for (let day = 1; day <= daysInMonth; day++) {
            const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
            const isToday = today.getFullYear() === year && today.getMonth() === month && today.getDate() === day;
            
            const daySchedules = filteredScheduleData.filter(s => s.date === dateStr);
            
            html += `<div class="calendar-day ${isToday ? 'today' : ''}">
                        <div class="calendar-day-number">${day}</div>`;
            
            daySchedules.slice(0, 2).forEach(schedule => {
                const tooltip = `${schedule.classroom_name} (${schedule.start_time}-${schedule.end_time})`;
                html += `<div class="schedule-item schedule-item-tooltip" data-tooltip="${tooltip}" title="${tooltip}">${schedule.classroom_name}</div>`;
            });
            
            if (daySchedules.length > 2) {
                html += `<div class="schedule-item more">+${daySchedules.length - 2} khác</div>`;
            }
            
            html += '</div>';
        }

        const totalCells = firstDay === 0 ? 42 : Math.ceil((daysInMonth + (firstDay === 0 ? 6 : firstDay - 1)) / 7) * 7;
        for (let i = 1; i <= totalCells - (firstDay === 0 ? 6 : firstDay - 1) - daysInMonth; i++) {
            html += `<div class="calendar-day other-month"><div class="calendar-day-number">${i}</div></div>`;
        }

        document.getElementById('calendarBody').innerHTML = html;
    }

    function renderWeekView() {
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();
        const day = currentDate.getDate();
        
        const currentDay = new Date(year, month, day);
        const first = currentDay.getDate() - (currentDay.getDay() === 0 ? 6 : currentDay.getDay() - 1);
        const monday = new Date(year, month, first);

        const monthNames = ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6',
                           'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'];
        document.getElementById('calendarTitle').textContent = 
            `Tuần ${monday.getDate()}-${new Date(monday.getTime() + 6 * 24 * 60 * 60 * 1000).getDate()} ${monthNames[monday.getMonth()]}, ${monday.getFullYear()}`;

        let html = '<div class="week-time-column"><div class="week-time-header">Giờ</div>';
        
        const times = [];
        for (let h = 7; h <= 20; h++) {
            times.push(`${h}:00`);
            html += `<div class="week-time-slot">${h}:00</div>`;
        }
        html += '</div><div class="week-days-container">';
        
        for (let d = 0; d < 7; d++) {
            const dayDate = new Date(monday.getTime() + d * 24 * 60 * 60 * 1000);
            const dateStr = `${dayDate.getFullYear()}-${String(dayDate.getMonth() + 1).padStart(2, '0')}-${String(dayDate.getDate()).padStart(2, '0')}`;
            const dayNames = ['Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7', 'Chủ nhật'];
            const daySchedules = filteredScheduleData.filter(s => s.date === dateStr);
            
            html += `<div class="week-day-column"><div class="week-day-header">${dayNames[d]}<br>${dayDate.getDate()}</div>`;
            
            times.forEach((time, timeIndex) => {
                html += '<div class="week-day-time-slot" style="position: relative;">';
                
                // Tìm lịch học trong khung giờ này
                daySchedules.forEach(schedule => {
                    const startHour = parseInt(schedule.start_time.split(':')[0]);
                    const startMin = parseInt(schedule.start_time.split(':')[1]);
                    const hour = parseInt(time.split(':')[0]);
                    
                    // Kiểm tra nếu lịch bắt đầu trong khung giờ này
                    if (startHour === hour) {
                        const tooltip = `${schedule.classroom_name} - ${schedule.subject}`;
                        html += `<div class="schedule-item-tooltip" data-tooltip="${tooltip}" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 3px 4px; border-radius: 3px; font-size: 10px; margin: 1px; white-space: normal; word-break: break-word; line-height: 1.2; cursor: pointer;">
                                    <strong>${schedule.classroom_name}</strong><br>
                                    ${schedule.start_time}-${schedule.end_time}<br>
                                    Phòng: ${schedule.room}
                                </div>`;
                    }
                });
                
                html += '</div>';
            });
            
            html += '</div>';
        }
        
        html += '</div>';
        document.getElementById('weekGrid').innerHTML = html;
    }

    function renderDayView() {
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();
        const day = currentDate.getDate();
        const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;

        const dayNames = ['Chủ nhật', 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7'];
        const monthNames = ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6',
                           'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'];
        
        const daySchedules = filteredScheduleData.filter(s => s.date === dateStr).sort((a, b) => a.start_time.localeCompare(b.start_time));

        const dayDate = new Date(year, month, day);
        document.getElementById('calendarTitle').textContent = 
            `${dayNames[dayDate.getDay()]} ${day} ${monthNames[month]}, ${year}`;

        let html = '';
        if (daySchedules.length === 0) {
            html = '<div class="day-empty"><i class="material-icons">event_busy</i><p>Không có lớp học trong ngày hôm nay</p></div>';
        } else {
            daySchedules.forEach(schedule => {
                html += `<div class="day-schedule-card">
                            <h5>${schedule.classroom_name}</h5>
                            <div class="subject">📚 ${schedule.subject}</div>
                            <p><strong>⏰ Giờ học:</strong> ${schedule.start_time} - ${schedule.end_time}</p>
                            <p><strong>📍 Phòng:</strong> ${schedule.room}</p>
                            <p><strong>👨‍🏫 Giáo viên:</strong> ${schedule.teachers}</p>
                            ${schedule.notes ? `<p><strong>📝 Ghi chú:</strong> ${schedule.notes}</p>` : ''}
                        </div>`;
            });
        }

        document.getElementById('dayDetails').innerHTML = html;
    }

    renderMonthView();
</script>
