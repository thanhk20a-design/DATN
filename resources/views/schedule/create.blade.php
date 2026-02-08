<x-layout bodyClass="g-sidenav-show bg-gray-200">

    <x-navbars.sidebar activePage="schedule"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="Tạo khoá học / Lịch dạy mới"></x-navbars.navs.auth>

        <div class="container-fluid py-4">
            <!-- Breadcrumb -->
            <div class="row mb-3">
                <div class="col-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb bg-light px-3 py-2 rounded">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Trang chủ</a></li>
                            <li class="breadcrumb-item active">Tạo khoá học / Lịch dạy</li>
                        </ol>
                    </nav>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card my-4 shadow-lg border-0">
                        <div class="card-header bg-gradient-primary pb-3">
                            <h4 class="mb-0 text-white font-weight-bold">
                                <i class="material-icons me-2" style="font-size: 28px;">add_circle</i>
                                Tạo khoá học / Lịch dạy mới
                            </h4>
                            <p class="text-white-50 mb-0 mt-2 small">Thêm một khoá học mới vào hệ thống và cấu hình lịch dạy</p>
                        </div>
                        <div class="card-body px-4 pt-4">

                            @if ($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <h5 class="alert-heading">
                                        <i class="material-icons align-middle me-2" style="font-size: 20px;">error</i>
                                        Lỗi xác thực!
                                    </h5>
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <form action="{{ route('schedule.store') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="class_id" class="form-label fw-bold">Lớp học <span class="text-danger">*</span></label>
                                    <select class="form-select @error('class_id') is-invalid @enderror" id="class_id" name="class_id" required>
                                        <option value="">-- Chọn lớp học --</option>
                                        @foreach ($classrooms as $classroom)
                                            <option value="{{ $classroom->id }}" {{ old('class_id') == $classroom->id ? 'selected' : '' }}>
                                                {{ $classroom->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('class_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Teacher's schedule for selected class -->
                                <div class="mb-3" id="teacherSchedulePanel" style="display: none;">
                                    <label class="form-label fw-bold">Lịch dạy của giáo viên được gán</label>
                                    <div class="alert alert-light border">
                                        <div id="teacherScheduleContent"></div>
                                    </div>
                                </div>
                                </div>

                                <div class="mb-3">
                                    <label for="schedule_date" class="form-label">Ngày bắt đầu <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('schedule_date') is-invalid @enderror" id="schedule_date" name="schedule_date" value="{{ old('schedule_date') }}" required>
                                    @error('schedule_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="start_time" class="form-label">Giờ bắt đầu <span class="text-danger">*</span></label>
                                            <input type="time" class="form-control @error('start_time') is-invalid @enderror" id="start_time" name="start_time" value="{{ old('start_time') }}" required>
                                            @error('start_time')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="end_time" class="form-label">Giờ kết thúc <span class="text-danger">*</span></label>
                                            <input type="time" class="form-control @error('end_time') is-invalid @enderror" id="end_time" name="end_time" value="{{ old('end_time') }}" required>
                                            @error('end_time')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="tuition_fee" class="form-label">Học phí (VNĐ)</label>
                                            <input type="number" step="0.01" class="form-control @error('tuition_fee') is-invalid @enderror" id="tuition_fee" name="tuition_fee" value="{{ old('tuition_fee') }}" min="0">
                                            @error('tuition_fee')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="num_sessions" class="form-label">Số buổi <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('num_sessions') is-invalid @enderror" id="num_sessions" name="num_sessions" value="{{ old('num_sessions') }}" min="1">
                                            @error('num_sessions')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="room" class="form-label">Phòng</label>
                                    <input type="text" class="form-control @error('room') is-invalid @enderror" id="room" name="room" value="{{ old('room') }}" maxlength="50">
                                    @error('room')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="notes" class="form-label">Ghi chú</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Schedule Preview -->
                                <div class="mb-4" id="schedulePreview" style="display: none;">
                                    <label class="form-label">Lịch học dự kiến</label>
                                    <div class="alert alert-info">
                                        <table class="table table-sm mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Buổi</th>
                                                    <th>Ngày</th>
                                                </tr>
                                            </thead>
                                            <tbody id="scheduleList">
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Lưu lịch học
                                    </button>
                                    <a href="{{ route('schedule') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Hủy
                                    </a>
                                </div>
                            </form>

                            <script>
                                document.getElementById('schedule_date').addEventListener('change', generateSchedule);
                                document.getElementById('num_sessions').addEventListener('change', generateSchedule);

                                function generateSchedule() {
                                    const startDate = document.getElementById('schedule_date').value;
                                    const numSessions = parseInt(document.getElementById('num_sessions').value) || 0;
                                    const schedulePreview = document.getElementById('schedulePreview');
                                    const scheduleList = document.getElementById('scheduleList');

                                    if (!startDate || !numSessions || numSessions < 1) {
                                        schedulePreview.style.display = 'none';
                                        return;
                                    }

                                    scheduleList.innerHTML = '';
                                    const start = new Date(startDate);

                                    for (let i = 1; i <= numSessions; i++) {
                                        const sessionDate = new Date(start);
                                        sessionDate.setDate(sessionDate.getDate() + (i - 1) * 7);
                                        
                                        const row = document.createElement('tr');
                                        row.innerHTML = `
                                            <td>Buổi ${i}</td>
                                            <td>${sessionDate.toLocaleDateString('vi-VN')}</td>
                                        `;
                                        scheduleList.appendChild(row);
                                    }

                                    schedulePreview.style.display = 'block';
                                }

                                // Mapping provided from server: class_id => [ { teacher_id, teacher_name, schedules: [...] }, ... ]
                                const classTeacherSchedules = @json($classTeacherSchedules ?? []);

                                function renderTeacherSchedulesForClass(classId) {
                                    const panel = document.getElementById('teacherSchedulePanel');
                                    const content = document.getElementById('teacherScheduleContent');

                                    if (!classId || !classTeacherSchedules[classId]) {
                                        panel.style.display = 'none';
                                        content.innerHTML = '';
                                        return;
                                    }

                                    const teachers = classTeacherSchedules[classId];
                                    let html = '';

                                    teachers.forEach(t => {
                                        html += `<h6 class="mt-2">${t.teacher_name}</h6>`;
                                        if (!t.schedules || t.schedules.length === 0) {
                                            html += '<div class="text-muted">Chưa có lịch dạy</div>';
                                        } else {
                                            html += '<div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>Ngày</th><th>Giờ</th><th>Lớp</th><th>Phòng</th></tr></thead><tbody>';
                                            t.schedules.forEach(s => {
                                                html += `<tr><td>${s.schedule_date}</td><td>${s.start_time} - ${s.end_time}</td><td>${s.class_name || ''}</td><td>${s.room || ''}</td></tr>`;
                                            });
                                            html += '</tbody></table></div>';
                                        }
                                    });

                                    content.innerHTML = html;
                                    panel.style.display = 'block';
                                }

                                document.getElementById('class_id').addEventListener('change', function (e) {
                                    renderTeacherSchedulesForClass(e.target.value);
                                });

                                // On page load, if class preselected, render its teacher schedule
                                document.addEventListener('DOMContentLoaded', function() {
                                    const sel = document.getElementById('class_id');
                                    if (sel && sel.value) {
                                        renderTeacherSchedulesForClass(sel.value);
                                    }
                                });
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

</x-layout>
