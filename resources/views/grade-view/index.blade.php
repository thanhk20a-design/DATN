<x-layout bodyClass="g-sidenav-show bg-gray-200">
    <x-navbars.sidebar activePage='grade-view'></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <div class="container-fluid py-4">
            <!-- Header -->
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="mb-0">Xem Điểm</h2>
                    <p class="text-muted small">Theo dõi điểm số của bạn theo từng lớp học</p>
                </div>
            </div>

            <!-- LEVEL 1: Danh sách lớp học -->
            <div id="classListView" class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header pb-0">
                            <h6 class="mb-0">Các Lớp Đang Học</h6>
                        </div>
                        <div class="card-body px-0 pt-0 pb-2">
                            @if($classes->isEmpty())
                                <div class="alert alert-info mx-3 mt-3">
                                    <i class="material-icons me-2">info</i>
                                    Bạn chưa đăng ký lớp học nào.
                                </div>
                            @else
                                <div class="table-responsive p-0">
                                    <table class="table table-hover align-items-center mb-0">
                                        <thead class="bg-gray-100">
                                            <tr>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Lớp Học
                                                </th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Môn Học
                                                </th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Giáo Viên
                                                </th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Số Buổi Học
                                                </th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Hành Động
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($classes as $class)
                                                <tr class="classroom-row" data-class-id="{{ $class->id }}">
                                                    <td class="ps-4">
                                                        <p class="text-sm font-weight-bold mb-0">{{ $class->name }}</p>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge badge-sm bg-gradient-info">
                                                            {{ $class->subject ? $class->subject->name : 'N/A' }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <p class="text-sm text-secondary mb-0">
                                                            {{ $class->teacher ? $class->teacher->full_name : 'Chưa gán' }}
                                                        </p>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge badge-sm bg-gradient-success">
                                                            {{ $class->schedules->count() }} buổi
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <button type="button" 
                                                                class="btn btn-link btn-sm px-3 mb-0 btn-view-sessions"
                                                                data-class-id="{{ $class->id }}"
                                                                data-class-name="{{ $class->name }}">
                                                            <i class="material-icons me-2">visibility</i>
                                                            Xem Buổi Học
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- LEVEL 2: Danh sách buổi học của một lớp -->
            <div id="sessionListView" class="row" style="display: none;">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">Buổi Học - <span id="selectedClassName"></span></h6>
                            <button type="button" class="btn btn-sm btn-secondary btn-back-to-classes">
                                <i class="material-icons me-1">arrow_back</i>
                                Quay Lại
                            </button>
                        </div>
                        <div class="card-body px-0 pt-0 pb-2">
                            <div id="sessionListContent"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- LEVEL 3: Chi tiết điểm buổi học -->
            <div id="gradeDetailView" class="row" style="display: none;">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">Chi Tiết Điểm - Buổi: <span id="sessionDateDisplay"></span></h6>
                            <button type="button" class="btn btn-sm btn-secondary btn-back-to-sessions">
                                <i class="material-icons me-1">arrow_back</i>
                                Quay Lại
                            </button>
                        </div>
                        <div class="card-body">
                            <div id="gradeDetailContent"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <x-footers.auth />
    </main>

    <style>
        .classroom-row {
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        
        .classroom-row:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .btn-view-sessions {
            color: #67b3cc !important;
            padding: 0.5rem 1rem !important;
        }

        .btn-back-to-classes,
        .btn-back-to-sessions {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            color: #495057;
        }

        .btn-back-to-classes:hover,
        .btn-back-to-sessions:hover {
            background-color: #e9ecef;
        }

        .session-card {
            border-left: 4px solid #67b3cc;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border-radius: 0.5rem;
            background: #f8f9fa;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .session-card:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background: #fff;
        }

        .grade-badge {
            font-size: 1.5rem;
            font-weight: bold;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            display: inline-block;
            min-width: 80px;
            text-align: center;
        }

        .grade-badge.excellent {
            background-color: #28a745;
            color: white;
        }

        .grade-badge.good {
            background-color: #17a2b8;
            color: white;
        }

        .grade-badge.average {
            background-color: #ffc107;
            color: #333;
        }

        .grade-badge.poor {
            background-color: #dc3545;
            color: white;
        }

        .loading {
            text-align: center;
            padding: 2rem;
        }

        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #67b3cc;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .grade-detail-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            border-radius: 1rem;
            margin-bottom: 2rem;
        }

        .grade-detail-item {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .grade-detail-item:last-child {
            border-bottom: none;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #6c757d;
        }

        .empty-state-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
    </style>

    <script>
        let currentClassId = null;
        let currentScheduleId = null;
        const gradesMap = new Map();

        // Khởi tạo grades map từ dữ liệu PHP
        const allGrades = @json($grades);
        allGrades.forEach(grade => {
            gradesMap.set(grade.schedule_id, grade);
        });

        // EVENT: Xem buổi học của một lớp
        document.querySelectorAll('.btn-view-sessions').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const classId = this.getAttribute('data-class-id');
                const className = this.getAttribute('data-class-name');
                fetchClassSessions(classId, className);
            });
        });

        // EVENT: Quay lại danh sách lớp
        document.querySelector('.btn-back-to-classes').addEventListener('click', function() {
            document.getElementById('classListView').style.display = 'block';
            document.getElementById('sessionListView').style.display = 'none';
            document.getElementById('gradeDetailView').style.display = 'none';
        });

        // EVENT: Quay lại danh sách buổi
        document.querySelector('.btn-back-to-sessions').addEventListener('click', function() {
            document.getElementById('sessionListView').style.display = 'block';
            document.getElementById('gradeDetailView').style.display = 'none';
        });

        // Fetch danh sách buổi học
        function fetchClassSessions(classId, className) {
            currentClassId = classId;
            document.getElementById('selectedClassName').textContent = className;
            
            const sessionListContent = document.getElementById('sessionListContent');
            sessionListContent.innerHTML = '<div class="loading"><div class="spinner"></div><p>Đang tải...</p></div>';
            
            fetch(`/api/grade-view/class/${classId}/sessions`)
                .then(response => response.json())
                .then(sessions => {
                    if (sessions.length === 0) {
                        sessionListContent.innerHTML = `
                            <div class="empty-state">
                                <div class="empty-state-icon">📚</div>
                                <p>Lớp này chưa có buổi học nào.</p>
                            </div>
                        `;
                    } else {
                        let html = '<div class="table-responsive p-3">';
                        html += '<table class="table align-items-center">';
                        html += '<thead class="bg-gray-100"><tr>';
                        html += '<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Ngày Học</th>';
                        html += '<th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Giờ Học</th>';
                        html += '<th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Phòng</th>';
                        html += '<th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Điểm</th>';
                        html += '<th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Hành Động</th>';
                        html += '</tr></thead><tbody>';

                        sessions.forEach(session => {
                            const grade = gradesMap.get(session.id);
                            const gradeScore = grade ? grade.score : null;
                            const dateStr = new Date(session.schedule_date).toLocaleDateString('vi-VN');
                            
                            html += `<tr>
                                <td class="ps-4">
                                    <p class="text-sm font-weight-bold mb-0">${dateStr}</p>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-sm bg-gradient-info">${session.start_time} - ${session.end_time}</span>
                                </td>
                                <td class="text-center">
                                    <p class="text-sm text-secondary mb-0">${session.room || 'N/A'}</p>
                                </td>
                                <td class="text-center">
                                    ${gradeScore !== null ? `<span class="badge badge-sm bg-gradient-success">${gradeScore}</span>` : '<span class="text-muted">Chưa có</span>'}
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-link btn-sm px-3 mb-0 btn-view-grade" data-schedule-id="${session.id}">
                                        <i class="material-icons me-1">open_in_new</i>
                                        Xem Chi Tiết
                                    </button>
                                </td>
                            </tr>`;
                        });
                        
                        html += '</tbody></table></div>';
                        sessionListContent.innerHTML = html;

                        // Attach event listeners
                        document.querySelectorAll('.btn-view-grade').forEach(btn => {
                            btn.addEventListener('click', function() {
                                const scheduleId = this.getAttribute('data-schedule-id');
                                fetchGradeDetails(scheduleId);
                            });
                        });
                    }

                    document.getElementById('classListView').style.display = 'none';
                    document.getElementById('sessionListView').style.display = 'block';
                })
                .catch(error => {
                    console.error('Error:', error);
                    sessionListContent.innerHTML = '<div class="alert alert-danger">Lỗi khi tải dữ liệu. Vui lòng thử lại.</div>';
                });
        }

        // Fetch chi tiết điểm
        function fetchGradeDetails(scheduleId) {
            currentScheduleId = scheduleId;
            const gradeDetailContent = document.getElementById('gradeDetailContent');
            gradeDetailContent.innerHTML = '<div class="loading"><div class="spinner"></div><p>Đang tải...</p></div>';

            fetch(`/api/grade-view/schedule/${scheduleId}/grades`)
                .then(response => {
                    if (!response.ok) throw new Error('No grade found');
                    return response.json();
                })
                .then(grade => {
                    const dateStr = new Date(grade.schedule.schedule_date).toLocaleDateString('vi-VN');
                    const timeStr = `${grade.schedule.start_time} - ${grade.schedule.end_time}`;
                    const subject = grade.schedule.classroom.subject.name;
                    
                    const scoreValue = parseFloat(grade.score) || 0;
                    let scoreBadgeClass = 'poor';
                    if (scoreValue >= 8) scoreBadgeClass = 'excellent';
                    else if (scoreValue >= 7) scoreBadgeClass = 'good';
                    else if (scoreValue >= 5) scoreBadgeClass = 'average';

                    let html = `
                        <div class="grade-detail-card">
                            <div class="grade-detail-item">
                                <span>Ngày Học:</span>
                                <strong>${dateStr}</strong>
                            </div>
                            <div class="grade-detail-item">
                                <span>Giờ Học:</span>
                                <strong>${timeStr}</strong>
                            </div>
                            <div class="grade-detail-item">
                                <span>Môn Học:</span>
                                <strong>${subject}</strong>
                            </div>
                            <div class="grade-detail-item">
                                <span>Phòng Học:</span>
                                <strong>${grade.schedule.room || 'N/A'}</strong>
                            </div>
                        </div>

                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h6 class="mb-3">Điểm Số</h6>
                                <div class="grade-badge ${scoreBadgeClass}">
                                    ${grade.score}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="mb-3">Ghi Chú</h6>
                                <p class="text-secondary">${grade.notes || 'Không có ghi chú'}</p>
                            </div>
                        </div>
                    `;

                    gradeDetailContent.innerHTML = html;
                    document.getElementById('sessionListView').style.display = 'none';
                    document.getElementById('gradeDetailView').style.display = 'block';
                    document.getElementById('sessionDateDisplay').textContent = dateStr;
                })
                .catch(error => {
                    console.error('Error:', error);
                    gradeDetailContent.innerHTML = `
                        <div class="empty-state">
                            <div class="empty-state-icon">❌</div>
                            <p>Bạn chưa có điểm cho buổi học này.</p>
                        </div>
                    `;
                    document.getElementById('sessionListView').style.display = 'none';
                    document.getElementById('gradeDetailView').style.display = 'block';
                    document.getElementById('sessionDateDisplay').textContent = 'N/A';
                });
        }
    </script>
</x-layout>