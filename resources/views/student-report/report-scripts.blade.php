<script>
let attendanceChart = null;
let gradeDistributionChart = null;
let gradeProgressChart = null;
let progressGradeChart = null;
let progressAttendanceChart = null;

/**
 * Xử lý thay đổi lớp
 */
async function onClassChange() {
    const classId = document.getElementById('classSelect').value;
    const studentSelect = document.getElementById('studentSelect');
    
    // Xóa tất cả các tùy chọn ngoài tùy chọn mặc định
    studentSelect.innerHTML = '<option value="">-- Chọn học viên --</option>';
    
    // Ẩn/Xóa báo cáo
    document.getElementById('attendanceContent').style.display = 'none';
    document.getElementById('gradeContent').style.display = 'none';
    document.getElementById('progressContent').style.display = 'none';
    document.getElementById('studentInfoRow').style.display = 'none';
    
    if (!classId) {
        return;
    }
    
    try {
        const response = await fetch(`/api/student-report/students-by-class?class_id=${classId}`);
        if (!response.ok) throw new Error('Failed to fetch students');
        
        const data = await response.json();
        
        // Thêm các học viên vào dropdown
        if (data.students && data.students.length > 0) {
            data.students.forEach(student => {
                const option = document.createElement('option');
                option.value = student.id;
                option.textContent = student.full_name;
                // Lưu thông tin phụ huynh vào data attributes
                option.dataset.parentName = student.parent_name || '';
                option.dataset.parentPhone = student.parent_phone || '';
                studentSelect.appendChild(option);
            });
        }
    } catch (error) {
        console.error('Error loading students:', error);
    }
}

/**
 * Xử lý thay đổi học viên
 */
function onStudentChange() {
    const studentId = document.getElementById('studentSelect').value;
    const studentSelect = document.getElementById('studentSelect');
    const classId = document.getElementById('classSelect').value;
    
    if (!studentId) {
        // Ẩn tất cả nội dung
        document.getElementById('attendanceContent').style.display = 'none';
        document.getElementById('gradeContent').style.display = 'none';
        document.getElementById('progressContent').style.display = 'none';
        document.getElementById('recommendationsContent').style.display = 'none';
        document.getElementById('studentInfoRow').style.display = 'none';
        document.getElementById('summaryRow').style.display = 'none';
        
        document.getElementById('attendancePlaceholder').style.display = 'block';
        document.getElementById('gradePlaceholder').style.display = 'block';
        document.getElementById('progressPlaceholder').style.display = 'block';
        document.getElementById('recommendationsPlaceholder').style.display = 'block';
        
        document.getElementById('exportReportBtn').style.display = 'none';
        
        return;
    }
    
    // Lấy thông tin từ option được chọn
    const selectedOption = studentSelect.options[studentSelect.selectedIndex];
    const parentName = selectedOption.dataset.parentName || '-';
    const parentPhone = selectedOption.dataset.parentPhone || '-';
    const studentName = selectedOption.textContent;
    const className = document.getElementById('classSelect').options[document.getElementById('classSelect').selectedIndex].text;
    
    // Hiển thị thông tin học viên
    document.getElementById('studentNameDisplay').textContent = studentName;
    document.getElementById('parentNameDisplay').textContent = parentName;
    document.getElementById('parentPhoneDisplay').textContent = parentPhone;
    document.getElementById('classNameDisplay').textContent = className;
    document.getElementById('studentInfoRow').style.display = 'block';
    
    // Hiển thị nút export
    document.getElementById('exportReportBtn').style.display = 'inline-block';
    
    // Hiển thị nút xem tóm tắt lớp
    if (classId) {
        document.getElementById('viewClassSummaryBtn').style.display = 'inline-block';
    }
    
    // Tải dữ liệu báo cáo
    loadAttendanceReport(studentId, classId);
    loadGradeReport(studentId, classId);
    loadProgressChart(studentId, classId);
    loadComprehensiveSummary(studentId, classId);
    loadRecommendations(studentId, classId);
}

/**
 * Tải báo cáo chuyên cần
 */
async function loadAttendanceReport(studentId, classId = null) {
    try {
        let url = `/api/student-report/attendance?student_id=${studentId}`;
        if (classId) {
            url += `&class_id=${classId}`;
        }
        const response = await fetch(url);
        if (!response.ok) throw new Error('Failed to fetch attendance data');
        
        const data = await response.json();
        
        // Cập nhật thống kê
        document.getElementById('totalSessions').textContent = data.summary.total_sessions;
        document.getElementById('presentCount').textContent = data.summary.present;
        document.getElementById('absentCount').textContent = data.summary.absent;
        document.getElementById('attendanceRate').textContent = data.summary.attendance_rate + '%';
        
        // Cập nhật bảng chi tiết
        updateAttendanceTable(data.records);
        
        // Hiển thị biểu đồ
        drawAttendanceChart(data.by_month);
        
        // Hiển thị nội dung
        document.getElementById('attendanceContent').style.display = 'block';
        document.getElementById('attendancePlaceholder').style.display = 'none';
        
    } catch (error) {
        console.error('Error loading attendance report:', error);
        showErrorMessage('attendance', 'Không thể tải dữ liệu chuyên cần');
    }
}

/**
 * Cập nhật bảng chi tiết chuyên cần
 */
function updateAttendanceTable(records) {
    const tbody = document.getElementById('attendanceTableBody');
    
    if (records.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4">Không có dữ liệu điểm danh</td></tr>';
        return;
    }
    
    tbody.innerHTML = records.map(record => `
        <tr>
            <td><p class="text-sm text-secondary mb-0">${record.created_at}</p></td>
            <td><p class="text-sm text-secondary mb-0">${record.classroom_name}</p></td>
            <td>
                <span class="badge ${getAttendanceStatusBadge(record.status)}">
                    ${getAttendanceStatusText(record.status)}
                </span>
            </td>
            <td><p class="text-sm text-secondary mb-0">${record.notes || '-'}</p></td>
        </tr>
    `).join('');
}

/**
 * Vẽ biểu đồ chuyên cần
 */
function drawAttendanceChart(byMonth) {
    const ctx = document.getElementById('attendanceChart');
    if (!ctx) return;
    
    // Chuẩn bị dữ liệu
    const labels = Object.keys(byMonth).sort();
    const presentData = labels.map(month => byMonth[month].present || 0);
    const absentData = labels.map(month => byMonth[month].absent || 0);
    const lateData = labels.map(month => byMonth[month].late || 0);
    
    // Destroy previous chart if exists
    if (attendanceChart) {
        attendanceChart.destroy();
    }
    
    attendanceChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels.map(m => 'Tháng ' + m.split('-')[1]),
            datasets: [
                {
                    label: 'Có mặt',
                    data: presentData,
                    backgroundColor: 'rgba(76, 175, 80, 0.8)',
                    borderColor: 'rgba(76, 175, 80, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Vắng mặt',
                    data: absentData,
                    backgroundColor: 'rgba(244, 67, 54, 0.8)',
                    borderColor: 'rgba(244, 67, 54, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Đi muộn',
                    data: lateData,
                    backgroundColor: 'rgba(255, 193, 7, 0.8)',
                    borderColor: 'rgba(255, 193, 7, 1)',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
}

/**
 * Tải báo cáo điểm
 */
async function loadGradeReport(studentId, classId = null) {
    try {
        let url = `/api/student-report/grades?student_id=${studentId}`;
        if (classId) {
            url += `&class_id=${classId}`;
        }
        const response = await fetch(url);
        if (!response.ok) throw new Error('Failed to fetch grade data');
        
        const data = await response.json();
        
        // Cập nhật thống kê
        document.getElementById('totalGrades').textContent = data.summary.total_grades;
        document.getElementById('averageScore').textContent = data.summary.average_score;
        document.getElementById('highestScore').textContent = data.summary.highest_score;
        document.getElementById('lowestScore').textContent = data.summary.lowest_score;
        
        // Cập nhật bảng chi tiết
        updateGradeTable(data.records);
        
        // Hiển thị biểu đồ
        drawGradeDistributionChart(data.distribution);
        drawGradeProgressChart(data.progress);
        
        // Hiển thị nội dung
        document.getElementById('gradeContent').style.display = 'block';
        document.getElementById('gradePlaceholder').style.display = 'none';
        
    } catch (error) {
        console.error('Error loading grade report:', error);
        showErrorMessage('grade', 'Không thể tải dữ liệu điểm số');
    }
}

/**
 * Cập nhật bảng chi tiết điểm
 */
function updateGradeTable(records) {
    const tbody = document.getElementById('gradeTableBody');
    
    if (records.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Không có dữ liệu điểm số</td></tr>';
        return;
    }
    
    tbody.innerHTML = records.map(record => {
        const scoreClass = getScoreClass(record.score);
        return `
        <tr>
            <td><p class="text-sm text-secondary mb-0">${record.created_at}</p></td>
            <td><p class="text-sm text-secondary mb-0">${record.classroom_name}</p></td>
            <td><p class="text-sm text-secondary mb-0">${record.teacher_name}</p></td>
            <td><p class="text-sm font-weight-bold mb-0"><span class="badge ${scoreClass}">${record.score}</span></p></td>
            <td><p class="text-sm text-secondary mb-0">${record.notes || '-'}</p></td>
        </tr>
    `;
    }).join('');
}

/**
 * Vẽ biểu đồ phân bố điểm
 */
function drawGradeDistributionChart(distribution) {
    const ctx = document.getElementById('gradeDistributionChart');
    if (!ctx) return;
    
    if (gradeDistributionChart) {
        gradeDistributionChart.destroy();
    }
    
    gradeDistributionChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Xuất sắc (>9)', 'Giỏi (8-9)', 'Khá (6.5-7.9)', 'Trung bình (5-6.4)', 'Yếu (<5)'],
            datasets: [{
                data: [
                    distribution.xuat_sac,
                    distribution.gioi,
                    distribution.kha,
                    distribution.trung_binh,
                    distribution.yeu
                ],
                backgroundColor: [
                    'rgba(76, 175, 80, 0.8)',  // green - xuất sắc
                    'rgba(33, 150, 243, 0.8)',  // blue - giỏi
                    'rgba(255, 193, 7, 0.8)',   // yellow - khá
                    'rgba(255, 152, 0, 0.8)',   // orange - trung bình
                    'rgba(244, 67, 54, 0.8)'    // red - yếu
                ],
                borderColor: [
                    'rgba(76, 175, 80, 1)',
                    'rgba(33, 150, 243, 1)',
                    'rgba(255, 193, 7, 1)',
                    'rgba(255, 152, 0, 1)',
                    'rgba(244, 67, 54, 1)'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom'
                }
            }
        }
    });
}

/**
 * Vẽ biểu đồ tiến bộ điểm (30 ngày)
 */
function drawGradeProgressChart(progressData) {
    const ctx = document.getElementById('gradeProgressChart');
    if (!ctx) return;
    
    if (gradeProgressChart) {
        gradeProgressChart.destroy();
    }
    
    const labels = progressData.map(p => p.date);
    const scores = progressData.map(p => p.score);
    
    gradeProgressChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Điểm số',
                data: scores,
                borderColor: 'rgba(33, 150, 243, 1)',
                backgroundColor: 'rgba(33, 150, 243, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointBackgroundColor: 'rgba(33, 150, 243, 1)',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    min: 0,
                    max: 10
                }
            }
        }
    });
}

/**
 * Tải biểu đồ tiến bộ
 */
async function loadProgressChart(studentId, classId = null) {
    try {
        let url = `/api/student-report/progress?student_id=${studentId}`;
        if (classId) {
            url += `&class_id=${classId}`;
        }
        const response = await fetch(url);
        if (!response.ok) throw new Error('Failed to fetch progress data');
        
        const data = await response.json();
        
        // Cập nhật tóm tắt
        updateProgressSummary(data);
        
        // Vẽ biểu đồ
        drawProgressGradeChart(data.grade_progress);
        drawProgressAttendanceChart(data.attendance_progress);
        
        // Cập nhật phân tích
        updateProgressAnalysis(data);
        
        // Hiển thị nội dung
        document.getElementById('progressContent').style.display = 'block';
        document.getElementById('progressPlaceholder').style.display = 'none';
        
    } catch (error) {
        console.error('Error loading progress chart:', error);
        showErrorMessage('progress', 'Không thể tải dữ liệu tiến bộ');
    }
}

/**
 * Cập nhật tóm tắt tiến bộ
 */
function updateProgressSummary(data) {
    const prediction = data.overall_prediction;
    const trendElement = document.getElementById('overallTrend');
    const descriptionElement = document.getElementById('trendDescription');
    
    let icon = '';
    let description = '';
    let color = '';
    
    if (prediction === 'up') {
        icon = '<i class="fas fa-arrow-up text-success" style="font-size: 32px;"></i>';
        description = 'Học viên đang tiến bộ từng bước';
        color = 'text-success';
    } else if (prediction === 'down') {
        icon = '<i class="fas fa-arrow-down text-danger" style="font-size: 32px;"></i>';
        description = 'Học viên cần được hỗ trợ thêm';
        color = 'text-danger';
    } else {
        icon = '<i class="fas fa-arrows-alt-h text-muted" style="font-size: 32px;"></i>';
        description = 'Tình trạng học viên ổn định';
        color = 'text-muted';
    }
    
    trendElement.innerHTML = icon;
    descriptionElement.innerHTML = `<strong class="${color}">${description}</strong>`;
    
    // Cập nhật thêm dữ liệu
    if (data.grade_progress && data.grade_progress.length > 0) {
        const lastWeekGrade = data.grade_progress[data.grade_progress.length - 1];
        document.getElementById('progressAverage').textContent = lastWeekGrade.average || 0;
    }
    
    if (data.attendance_progress && data.attendance_progress.length > 0) {
        const lastWeekAttendance = data.attendance_progress[data.attendance_progress.length - 1];
        document.getElementById('progressAttendance').textContent = lastWeekAttendance.attendance_rate + '%';
    }
}

/**
 * Vẽ biểu đồ tiến bộ điểm theo tuần
 */
function drawProgressGradeChart(gradeProgress) {
    const ctx = document.getElementById('progressGradeChart');
    if (!ctx) return;
    
    if (progressGradeChart) {
        progressGradeChart.destroy();
    }
    
    const labels = gradeProgress.map(g => g.week);
    const averages = gradeProgress.map(g => g.average);
    const trends = gradeProgress.map(g => g.trend);
    
    // Tạo màu dựa trên xu hướng
    const colors = trends.map(trend => {
        if (trend === 'up') return 'rgba(76, 175, 80, 1)';
        if (trend === 'down') return 'rgba(244, 67, 54, 1)';
        return 'rgba(158, 158, 158, 1)';
    });
    
    progressGradeChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Điểm trung bình',
                data: averages,
                borderColor: 'rgba(33, 150, 243, 1)',
                backgroundColor: 'rgba(33, 150, 243, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 6,
                pointBackgroundColor: colors,
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    min: 0,
                    max: 10,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
}

/**
 * Vẽ biểu đồ chuyên cần theo tuần
 */
function drawProgressAttendanceChart(attendanceProgress) {
    const ctx = document.getElementById('progressAttendanceChart');
    if (!ctx) return;
    
    if (progressAttendanceChart) {
        progressAttendanceChart.destroy();
    }
    
    const labels = attendanceProgress.map(a => a.week);
    const rates = attendanceProgress.map(a => a.attendance_rate);
    const presents = attendanceProgress.map(a => a.present);
    const absents = attendanceProgress.map(a => a.absent);
    
    progressAttendanceChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Tỉ lệ chuyên cần (%)',
                    data: rates,
                    type: 'line',
                    borderColor: 'rgba(33, 150, 243, 1)',
                    backgroundColor: 'rgba(33, 150, 243, 0.1)',
                    borderWidth: 2,
                    yAxisID: 'y1',
                    tension: 0.4,
                    pointRadius: 5
                },
                {
                    label: 'Có mặt',
                    data: presents,
                    backgroundColor: 'rgba(76, 175, 80, 0.8)',
                    borderColor: 'rgba(76, 175, 80, 1)',
                    borderWidth: 1,
                    yAxisID: 'y'
                },
                {
                    label: 'Vắng mặt',
                    data: absents,
                    backgroundColor: 'rgba(244, 67, 54, 0.8)',
                    borderColor: 'rgba(244, 67, 54, 1)',
                    borderWidth: 1,
                    yAxisID: 'y'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    beginAtZero: true,
                    min: 0,
                    max: 10,
                    grid: {
                        drawOnChartArea: false
                    }
                }
            }
        }
    });
}

/**
 * Cập nhật phân tích tiến bộ
 */
function updateProgressAnalysis(data) {
    const analysisElement = document.getElementById('progressAnalysis');
    
    const gradeProgress = data.grade_progress || [];
    const attendanceProgress = data.attendance_progress || [];
    
    let html = '';
    
    if (gradeProgress.length > 0) {
        const lastGrade = gradeProgress[gradeProgress.length - 1];
        const trend = lastGrade.trend;
        
        html += `
        <div class="mb-3">
            <h6 class="text-secondary mb-2">
                Xu hướng Điểm số:
                ${trend === 'up' ? '<i class="fas fa-arrow-up text-success ms-2"></i>' : 
                  trend === 'down' ? '<i class="fas fa-arrow-down text-danger ms-2"></i>' : 
                  '<i class="fas fa-arrows-alt-h text-muted ms-2"></i>'}
            </h6>
            <p class="text-sm text-muted">
                Điểm trung bình tuần này: <strong>${lastGrade.average}</strong>
            </p>
        </div>
        `;
    }
    
    if (attendanceProgress.length > 0) {
        const lastAttendance = attendanceProgress[attendanceProgress.length - 1];
        
        html += `
        <div>
            <h6 class="text-secondary mb-2">Tình trạng Chuyên cần:</h6>
            <p class="text-sm text-muted">
                Tỉ lệ có mặt tuần này: <strong>${lastAttendance.attendance_rate}%</strong>
                (${lastAttendance.present} buổi có mặt, ${lastAttendance.absent} buổi vắng)
            </p>
        </div>
        `;
    }
    
    analysisElement.innerHTML = html || '<p class="text-muted">Không có dữ liệu phân tích</p>';
}

/**
 * Hàm hỗ trợ - Lấy class cho badge trạng thái chuyên cần
 */
function getAttendanceStatusBadge(status) {
    const badges = {
        'present': 'bg-success',
        'absent': 'bg-danger',
        'late': 'bg-warning',
        'excused': 'bg-info'
    };
    return badges[status] || 'bg-secondary';
}

/**
 * Hàm hỗ trợ - Lấy text cho trạng thái chuyên cần
 */
function getAttendanceStatusText(status) {
    const texts = {
        'present': 'Có mặt',
        'absent': 'Vắng mặt',
        'late': 'Đi muộn',
        'excused': 'Được phép'
    };
    return texts[status] || status;
}

/**
 * Hàm hỗ trợ - Lấy class cho badge điểm
 */
function getScoreClass(score) {
    if (score >= 9) return 'bg-success';    // 9-10: Xuất sắc
    if (score >= 8) return 'bg-info';       // 8-8.9: Tốt
    if (score >= 7) return 'bg-warning';    // 7-7.9: Trung bình
    if (score >= 6) return 'bg-warning';    // 6-6.9: Khá
    return 'bg-danger';                     // <6: Yếu
}

/**
 * Hàm hỗ trợ - Hiển thị lỗi
 */
function showErrorMessage(section, message) {
    const placeholder = document.getElementById(section + 'Placeholder');
    if (placeholder) {
        placeholder.innerHTML = `
            <div class="col-12">
                <div class="alert alert-warning" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    ${message}
                </div>
            </div>
        `;
        placeholder.style.display = 'block';
    }
}

// Bootstrap tab events
document.addEventListener('shown.bs.tab', function(event) {
    // Cập nhật lại chart khi chuyển tab
    setTimeout(function() {
        if (attendanceChart) attendanceChart.resize();
        if (gradeDistributionChart) gradeDistributionChart.resize();
        if (gradeProgressChart) gradeProgressChart.resize();
        if (progressGradeChart) progressGradeChart.resize();
        if (progressAttendanceChart) progressAttendanceChart.resize();
    }, 100);
});

/**
 * Tải tóm tắt toàn diện học viên
 */
async function loadComprehensiveSummary(studentId, classId = null) {
    try {
        let url = `/api/student-report/comprehensive-summary?student_id=${studentId}`;
        if (classId) {
            url += `&class_id=${classId}`;
        }
        const response = await fetch(url);
        if (!response.ok) throw new Error('Failed to fetch comprehensive summary');
        
        const data = await response.json();
        
        // Cập nhật tóm tắt
        document.getElementById('summaryAvgGrade').textContent = data.grades.average;
        document.getElementById('summaryGradeStatus').textContent = `${data.grades.count} điểm - ${data.grades.percentage_good_grades}% đạt 8+`;
        
        document.getElementById('summaryAttendance').textContent = data.attendance.rate + '%';
        document.getElementById('summaryAttendanceStatus').textContent = `${data.attendance.present}/${data.attendance.count} buổi`;
        
        // Cập nhật xu hướng
        updateTrendDisplay(data.trend);
        
        // Cập nhật đánh giá chung
        document.getElementById('summaryStatus').textContent = getStatusBadgeText(data);
        document.getElementById('summaryStatus').className = 'font-weight-bolder ' + getStatusBadgeClass(data);
        
        // Hiển thị hàng tóm tắt
        document.getElementById('summaryRow').style.display = 'block';
        
    } catch (error) {
        console.error('Error loading comprehensive summary:', error);
    }
}

/**
 * Cập nhật hiển thị xu hướng
 */
function updateTrendDisplay(trend) {
    const trendElement = document.getElementById('summaryTrend');
    const statusElement = document.getElementById('summaryTrendStatus');
    
    if (trend === 'up') {
        trendElement.innerHTML = '<i class="fas fa-arrow-up text-success"></i>';
        statusElement.textContent = 'Đang tiến bộ';
    } else if (trend === 'down') {
        trendElement.innerHTML = '<i class="fas fa-arrow-down text-danger"></i>';
        statusElement.textContent = 'Đang tụt lùi';
    } else {
        trendElement.innerHTML = '<i class="fas fa-arrows-alt-h text-muted"></i>';
        statusElement.textContent = 'Ổn định';
    }
}

/**
 * Lấy class cho badge đánh giá
 */
function getStatusBadgeClass(data) {
    const avgGrade = data.grades.average;
    const attendanceRate = data.attendance.rate;
    
    if (avgGrade >= 8 && attendanceRate >= 90) {
        return 'text-success';
    } else if (avgGrade >= 7 && attendanceRate >= 80) {
        return 'text-info';
    } else if (avgGrade >= 5 && attendanceRate >= 70) {
        return 'text-warning';
    } else {
        return 'text-danger';
    }
}

/**
 * Lấy text cho đánh giá
 */
function getStatusBadgeText(data) {
    const avgGrade = data.grades.average;
    const attendanceRate = data.attendance.rate;
    
    if (avgGrade >= 8 && attendanceRate >= 90) {
        return 'Xuất sắc';
    } else if (avgGrade >= 7 && attendanceRate >= 80) {
        return 'Tốt';
    } else if (avgGrade >= 5 && attendanceRate >= 70) {
        return 'Bình thường';
    } else {
        return 'Cần hỗ trợ';
    }
}

/**
 * Tải khuyến cáo cho học viên
 */
async function loadRecommendations(studentId, classId = null) {
    try {
        let url = `/api/student-report/comprehensive-summary?student_id=${studentId}`;
        if (classId) {
            url += `&class_id=${classId}`;
        }
        const response = await fetch(url);
        if (!response.ok) throw new Error('Failed to fetch recommendations');
        
        const data = await response.json();
        
        // Hiển thị khuyến cáo cơ bản
        const recommendationsHTML = data.recommendation.map(rec => 
            `<div class="alert alert-warning mb-2">
                <i class="fas fa-lightbulb me-2"></i>
                ${rec}
            </div>`
        ).join('');
        
        document.getElementById('recommendationsBasic').innerHTML = recommendationsHTML || '<p class="text-muted">Không có khuyến cáo đặc biệt</p>';
        
        // Hiển thị phân tích
        updateAnalysis(data.grades.average, data.attendance.rate);
        
        // Hiển thị nội dung
        document.getElementById('recommendationsContent').style.display = 'block';
        document.getElementById('recommendationsPlaceholder').style.display = 'none';
        
    } catch (error) {
        console.error('Error loading recommendations:', error);
    }
}

/**
 * Cập nhật phân tích từng lĩnh vực
 */
function updateAnalysis(avgGrade, attendanceRate) {
    // Phân tích điểm số
    let gradeAnalysisHTML = '<ul class="text-sm text-muted mb-0">';
    
    if (avgGrade >= 9) {
        gradeAnalysisHTML += '<li><i class="fas fa-check text-success me-2"></i>Điểm số xuất sắc</li>';
        gradeAnalysisHTML += '<li><i class="fas fa-check text-success me-2"></i>Nên tiếp tục duy trì</li>';
    } else if (avgGrade >= 8) {
        gradeAnalysisHTML += '<li><i class="fas fa-check text-success me-2"></i>Điểm số tốt</li>';
        gradeAnalysisHTML += '<li><i class="fas fa-check text-success me-2"></i>Cố gắng thêm chút nữa</li>';
    } else if (avgGrade >= 6.5) {
        gradeAnalysisHTML += '<li><i class="fas fa-exclamation text-warning me-2"></i>Điểm số khá</li>';
        gradeAnalysisHTML += '<li><i class="fas fa-lightbulb text-warning me-2"></i>Cần tăng cường ôn tập</li>';
    } else if (avgGrade >= 5) {
        gradeAnalysisHTML += '<li><i class="fas fa-exclamation text-warning me-2"></i>Điểm số trung bình</li>';
        gradeAnalysisHTML += '<li><i class="fas fa-lightbulb text-warning me-2"></i>Cần chú ý và hỗ trợ thêm</li>';
    } else {
        gradeAnalysisHTML += '<li><i class="fas fa-times text-danger me-2"></i>Điểm số yếu</li>';
        gradeAnalysisHTML += '<li><i class="fas fa-exclamation-triangle text-danger me-2"></i>Cần can thiệp tức thì</li>';
    }
    
    gradeAnalysisHTML += '</ul>';
    document.getElementById('gradeAnalysis').innerHTML = gradeAnalysisHTML;
    
    // Phân tích chuyên cần
    let attendanceAnalysisHTML = '<ul class="text-sm text-muted mb-0">';
    
    if (attendanceRate >= 95) {
        attendanceAnalysisHTML += '<li><i class="fas fa-check text-success me-2"></i>Chuyên cần xuất sắc (≥95%)</li>';
        attendanceAnalysisHTML += '<li><i class="fas fa-check text-success me-2"></i>Hãy duy trì điều này</li>';
    } else if (attendanceRate >= 90) {
        attendanceAnalysisHTML += '<li><i class="fas fa-check text-success me-2"></i>Chuyên cần rất tốt (≥90%)</li>';
        attendanceAnalysisHTML += '<li><i class="fas fa-check text-success me-2"></i>Tiếp tục tham gia đầy đủ</li>';
    } else if (attendanceRate >= 80) {
        attendanceAnalysisHTML += '<li><i class="fas fa-exclamation text-warning me-2"></i>Chuyên cần tốt (≥80%)</li>';
        attendanceAnalysisHTML += '<li><i class="fas fa-lightbulb text-warning me-2"></i>Hạn chế vắng bỏ buổi học</li>';
    } else if (attendanceRate >= 70) {
        attendanceAnalysisHTML += '<li><i class="fas fa-exclamation text-warning me-2"></i>Chuyên cần cần cải thiện (≥70%)</li>';
        attendanceAnalysisHTML += '<li><i class="fas fa-lightbulb text-warning me-2"></i>Tham gia đầy đủ các buổi học</li>';
    } else {
        attendanceAnalysisHTML += '<li><i class="fas fa-times text-danger me-2"></i>Chuyên cần thấp (<70%)</li>';
        attendanceAnalysisHTML += '<li><i class="fas fa-exclamation-triangle text-danger me-2"></i>Vắng bỏ quá nhiều buổi</li>';
    }
    
    attendanceAnalysisHTML += '</ul>';
    document.getElementById('attendanceAnalysis').innerHTML = attendanceAnalysisHTML;
}

/**
 * Xem tóm tắt lớp học
 */
async function viewClassSummary() {
    const classId = document.getElementById('classSelect').value;
    
    if (!classId) {
        alert('Vui lòng chọn lớp');
        return;
    }
    
    try {
        const response = await fetch(`/api/student-report/class-summary?class_id=${classId}`);
        if (!response.ok) throw new Error('Failed to fetch class summary');
        
        const data = await response.json();
        
        // Hiển thị modal với thông tin lớp
        showClassSummaryModal(data);
        
    } catch (error) {
        console.error('Error loading class summary:', error);
        alert('Không thể tải tóm tắt lớp. Vui lòng thử lại.');
    }
}

/**
 * Hiển thị modal tóm tắt lớp
 */
function showClassSummaryModal(data) {
    let tableHTML = `
        <div class="modal fade" id="classSummaryModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tóm tắt lớp: ${data.class_name}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="text-center">
                                    <h6 class="text-secondary">Tổng học viên</h6>
                                    <h3>${data.total_students}</h3>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <h6 class="text-secondary">Điểm TB</h6>
                                    <h3>${data.class_statistics.average_grade}</h3>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <h6 class="text-secondary">Chuyên cần TB</h6>
                                    <h3>${data.class_statistics.average_attendance_rate}%</h3>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Học viên</th>
                                        <th>Điểm TB</th>
                                        <th>Chuyên cần</th>
                                        <th>Đánh giá</th>
                                    </tr>
                                </thead>
                                <tbody>
    `;
    
    data.students.forEach(student => {
        const statusColor = student.status === 'Xuất sắc' ? 'success' : 
                           student.status === 'Tốt' ? 'info' :
                           student.status === 'Bình thường' ? 'warning' : 'danger';
        
        tableHTML += `
                                    <tr>
                                        <td>${student.name}</td>
                                        <td>${student.average_grade}</td>
                                        <td>${student.attendance_rate}%</td>
                                        <td><span class="badge bg-${statusColor}">${student.status}</span></td>
                                    </tr>
        `;
    });
    
    tableHTML += `
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Xóa modal cũ nếu có
    const oldModal = document.getElementById('classSummaryModal');
    if (oldModal) oldModal.remove();
    
    // Thêm modal mới
    document.body.insertAdjacentHTML('beforeend', tableHTML);
    
    // Hiển thị modal
    const modal = new bootstrap.Modal(document.getElementById('classSummaryModal'));
    modal.show();
}

/**
 * Xuất báo cáo
 */
function exportReport() {
    const studentId = document.getElementById('studentSelect').value;
    
    if (!studentId) {
        alert('Vui lòng chọn học viên');
        return;
    }
    
    // Tạo một form để gửi dữ liệu
    const form = document.createElement('form');
    form.method = 'GET';
    form.action = '/api/student-report/detailed-report';
    
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'student_id';
    input.value = studentId;
    
    form.appendChild(input);
    document.body.appendChild(form);
    
    // Tải dữ liệu JSON
    fetch(form.action + '?student_id=' + studentId)
        .then(response => response.json())
        .then(data => {
            // Tạo file CSV
            const csv = generateCSVReport(data);
            downloadFile(csv, `bao_cao_${data.student.full_name}_${new Date().getTime()}.csv`, 'text/csv');
            
            // Xóa form
            document.body.removeChild(form);
        })
        .catch(error => {
            console.error('Error exporting report:', error);
            alert('Không thể xuất báo cáo. Vui lòng thử lại.');
            document.body.removeChild(form);
        });
}

/**
 * Tạo báo cáo CSV
 */
function generateCSVReport(data) {
    let csv = 'BÁO CÁO HỌC VIÊN\n';
    csv += `Ngày lập báo cáo: ${data.report_date}\n\n`;
    
    csv += 'THÔNG TIN HỌC VIÊN\n';
    csv += `Họ tên: ${data.student.full_name}\n`;
    csv += `Lớp: ${data.student.class_name}\n`;
    csv += `Phụ huynh: ${data.student.parent_name}\n`;
    csv += `SĐT: ${data.student.parent_phone}\n\n`;
    
    csv += 'THỐNG KÊ CHUYÊN CẦN\n';
    csv += `Tổng buổi học: ${data.attendance_summary.total_sessions}\n`;
    csv += `Có mặt: ${data.attendance_summary.present}\n`;
    csv += `Vắng mặt: ${data.attendance_summary.absent}\n`;
    csv += `Đi muộn: ${data.attendance_summary.late}\n`;
    csv += `Tỉ lệ chuyên cần: ${data.attendance_summary.attendance_rate}%\n\n`;
    
    csv += 'THỐNG KÊ ĐIỂM SỐ\n';
    csv += `Tổng số điểm: ${data.grade_summary.total_grades}\n`;
    csv += `Điểm trung bình: ${data.grade_summary.average_score}\n`;
    csv += `Điểm cao nhất: ${data.grade_summary.highest_score}\n`;
    csv += `Điểm thấp nhất: ${data.grade_summary.lowest_score}\n`;
    csv += `Xuất sắc (>9): ${data.grade_summary.excellent}\n`;
    csv += `Giỏi (8-9): ${data.grade_summary.good}\n`;
    csv += `Khá (6.5-7.9): ${data.grade_summary.fair}\n`;
    csv += `Trung bình (5-6.4): ${data.grade_summary.average}\n`;
    csv += `Yếu (<5): ${data.grade_summary.poor}\n\n`;
    
    csv += 'CHI TIẾT ĐIỂM SỐ\n';
    csv += 'Ngày,Điểm,Giáo viên,Lớp,Ghi chú\n';
    data.grade_details.forEach(grade => {
        csv += `${grade.date},${grade.score},"${grade.teacher}","${grade.classroom}","${grade.notes}"\n`;
    });
    
    csv += '\nCHI TIẾT CHUYÊN CẦN\n';
    csv += 'Ngày,Trạng thái,Lớp,Ghi chú\n';
    data.attendance_details.forEach(att => {
        csv += `${att.date},${att.status},"${att.classroom}","${att.notes}"\n`;
    });
    
    return csv;
}

/**
 * Tải file
 */
function downloadFile(content, filename, contentType) {
    const blob = new Blob([content], { type: contentType });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    window.URL.revokeObjectURL(url);
    document.body.removeChild(a);
}</script>