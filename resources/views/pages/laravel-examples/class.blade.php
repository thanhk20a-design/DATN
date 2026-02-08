<x-layout bodyClass="g-sidenav-show bg-gray-200">

    @push('css')
        <link rel="stylesheet" href="{{ asset('css/design-system-buttons.css') }}">
    @endpush

    <x-navbars.sidebar activePage="class"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="Quản lý Lớp học"></x-navbars.navs.auth>

        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-12">
                    <div class="card my-4">
                        <div class="me-3 my-3 text-end">
                            <button type="button" class="btn bg-gradient-dark mb-0" data-bs-toggle="modal" data-bs-target="#lopHocModal" onclick="resetLopHocForm()">
                                <i class="material-icons text-sm">add</i>&nbsp;&nbsp;Thêm Lớp học
                            </button>
                        </div>

                        <div class="card-body px-0 pb-2">
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
                            @if (session('warning'))
                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    {!! str_replace('\n', '<br>', session('warning')) !!}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {!! str_replace('\n', '<br>', session('error')) !!}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
                            @if ($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <div class="table-responsive p-0">
                                <table class="table align-items-center mb-0">
                                    <thead>
                                        <tr>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ID</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">TÊN LỚP</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">MÔN HỌC</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">GIÁO VIÊN</th>
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">SĨ SỐ TỐI ĐA</th>
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">SĨ SỐ HIỆN TẠI</th>
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">NĂM HỌC</th>
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">GIỜ BẮT ĐẦU</th>
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">GIỜ KẾT THÚC</th>
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">NGÀY BẮT ĐẦU</th>
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">NGÀY KẾT THÚC</th>
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">SỐ BUỔI HỌC</th>
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">HỌC PHÍ</th>
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">TRẠNG THÁI</th>
                                            <th class="text-secondary opacity-7"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($lopHocs as $lop)
                                            <tr>
                                                <td class="ps-4">
                                                    <span class="text-xs font-weight-bold">{{ $lop->id }}</span>
                                                </td>
                                                <td class="ps-2">
                                                    <span class="text-xs font-weight-bold">{{ $lop->name }}</span>
                                                </td>
                                                <td class="ps-2">
                                                    <span class="text-xs font-weight-bold">{{ $lop->subject->name ?? '-' }}</span>
                                                </td>
                                                <td class="ps-2">
                                                    <span class="text-xs font-weight-bold">
                                                        {{ $lop->teacher ? $lop->teacher->full_name : ($lop->teachers->pluck('full_name')->join(', ') ?: '-') }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-xs font-weight-bold">{{ $lop->max_students ?? 0 }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-xs font-weight-bold">{{ $lop->current_students ?? 0 }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-xs">{{ $lop->academic_year ?? '-' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-xs font-weight-bold">{{ $lop->start_time ? \Carbon\Carbon::parse($lop->start_time)->format('H:i') : '-' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-xs font-weight-bold">{{ $lop->end_time ? \Carbon\Carbon::parse($lop->end_time)->format('H:i') : '-' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-xs">{{ $lop->start_date ? \Carbon\Carbon::parse($lop->start_date)->format('d/m/Y') : '-' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-xs">{{ $lop->end_date ? \Carbon\Carbon::parse($lop->end_date)->format('d/m/Y') : '-' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-xs font-weight-bold">{{ $lop->number_of_sessions ?? '-' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-xs">{{ $lop->tuition_fee ? number_format($lop->tuition_fee, 0, ',', '.') . ' ₫' : '-' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge badge-sm bg-{{ $lop->status === 'active' ? 'success' : ($lop->status === 'completed' ? 'secondary' : 'warning') }}">{{ $lop->status }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group-action">
                                                        <button type="button" class="btn btn-action btn-edit btn-icon" data-bs-toggle="modal" data-bs-target="#lopHocModal" onclick="editLopHoc({{ $lop->id }}, '{{ addslashes($lop->name) }}', '{{ $lop->subject_id }}', '{{ $lop->max_students ?? 0 }}', '{{ $lop->academic_year }}', '{{ addslashes($lop->name) }}')" title="Chỉnh sửa">
                                                            <i class="material-icons">edit</i>
                                                        </button>
                                                        <button type="button" class="btn btn-action btn-delete btn-icon" data-bs-toggle="modal" data-bs-target="#deleteLopHocModal" onclick="confirmDeleteLopHoc({{ $lop->id }})" title="Xóa">
                                                            <i class="material-icons">delete</i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="13" class="text-center py-4">Không có lớp học nào.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex justify-content-center mt-4">
                                {{ $lopHocs->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Lớp học -->
    <div class="modal fade" id="lopHocModal" tabindex="-1" aria-labelledby="lopHocModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-gradient-primary text-white border-0">
                    <div>
                        <h5 class="modal-title fw-bold" id="lopHocModalLabel">
                            <i class="material-icons align-middle me-2" style="font-size: 24px;">class</i>Tạo Lớp học
                        </h5>
                        <small class="text-white-50">Nhập thông tin chi tiết của lớp học mới</small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="lopHocForm" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="lopHocMethod" value="POST">
                    <input type="hidden" name="id" id="lopHocId">
                    <div class="modal-body p-4">
                        <!-- Section 1: Thông tin cơ bản -->
                        <div class="form-section mb-4">
                            <h6 class="text-muted fw-bold mb-3 d-flex align-items-center">
                                <i class="material-icons text-primary me-2" style="font-size: 20px;">info</i>
                                Thông tin Lớp học
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-dark">
                                            <i class="material-icons" style="font-size: 16px; vertical-align: middle;">label</i> Tên lớp
                                        </label>
                                        <input type="text" class="form-control form-control-sm" name="ten_lop" id="ten_lop" placeholder="VD: Lớp Toán 10A" required>
                                        <small class="text-muted">Nhập tên lớp học của bạn</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-dark">
                                            <i class="material-icons" style="font-size: 16px; vertical-align: middle;">tag</i> Mã lớp <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control form-control-sm" name="ma_lop" id="ma_lop" placeholder="VD: 10A1" required>
                                        <small class="text-muted">Mã định danh duy nhất</small>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-dark">
                                            <i class="material-icons" style="font-size: 16px; vertical-align: middle;">book</i> Môn học
                                        </label>
                                        <select class="form-control form-control-sm" name="subject_id" id="subject_id" required>
                                            <option value="">-- Chọn môn học --</option>
                                            @foreach ($subjects as $subject)
                                                <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-dark">
                                            <i class="material-icons" style="font-size: 16px; vertical-align: middle;">calendar_month</i> Năm học
                                        </label>
                                        <select class="form-control form-control-sm" name="academic_year" id="academic_year">
                                            <option value="">-- Chọn năm học --</option>
                                            @php
                                                $currentYear = \Carbon\Carbon::now()->year;
                                                for ($y = $currentYear - 5; $y <= $currentYear + 1; $y++) {
                                                    $label = $y . ' - ' . ($y + 1);
                                                    echo "<option value=\"{$y}\">{$label}</option>";
                                                }
                                            @endphp
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-3 border-light">

                        <!-- Section 2: Giáo viên và Học sinh -->
                        <div class="form-section mb-4">
                            <h6 class="text-muted fw-bold mb-3 d-flex align-items-center">
                                <i class="material-icons text-success me-2" style="font-size: 20px;">group</i>
                                Người tham gia
                            </h6>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark">
                                    <i class="material-icons" style="font-size: 16px; vertical-align: middle;">person</i> Giáo viên đứng lớp
                                </label>
                                <select class="form-control form-control-sm select-multiple" name="teacher_ids[]" id="teacher_ids" multiple="multiple">
                                    @foreach ($teachers as $teacher)
                                        <option value="{{ $teacher->id }}">{{ $teacher->full_name }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Chọn một hoặc nhiều giáo viên</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark">
                                    <i class="material-icons" style="font-size: 16px; vertical-align: middle;">people</i> Danh sách học viên
                                </label>
                                <div id="student-warning" class="alert alert-warning alert-dismissible d-none mb-2" role="alert">
                                    <i class="material-icons align-middle" style="font-size: 18px;">warning</i>
                                    <small>Lớp đã có học phí. Chỉ có thể thêm học sinh mới, học sinh cũ không thể xóa.</small>
                                </div>
                                
                                <!-- Two-column layout -->
                                <div class="row g-3">
                                    <!-- Cột trái: Học sinh đã đăng ký -->
                                    <div class="col-md-6">
                                        <div class="student-section-header">
                                            <i class="material-icons" style="font-size: 18px; color: #10b981;">check_circle</i>
                                            <span class="fw-bold">Đã đăng ký</span>
                                        </div>
                                        <div class="student-list student-list-enrolled p-3 bg-light" id="student_list_enrolled" style="max-height: 250px; overflow-y: auto; border: 2px solid #d1fae5; border-radius: 8px; min-height: 120px;">
                                            <!-- Populated by JavaScript -->
                                        </div>
                                        <small class="text-muted d-block mt-2">
                                            <i class="material-icons" style="font-size: 14px;">lock</i>
                                            Không thể thay đổi
                                        </small>
                                    </div>
                                    
                                    <!-- Cột phải: Học sinh chưa đăng ký -->
                                    <div class="col-md-6">
                                        <div class="student-section-header">
                                            <i class="material-icons" style="font-size: 18px; color: #f59e0b;">add_circle</i>
                                            <span class="fw-bold">Chưa đăng ký</span>
                                        </div>
                                        <div class="student-list student-list-available p-3 bg-light" id="student_list_available" style="max-height: 250px; overflow-y: auto; border: 2px solid #fef3c7; border-radius: 8px; min-height: 120px;">
                                            @foreach ($students as $student)
                                                <div class="form-check mb-2" data-student-id="{{ $student->id }}" data-student-name="{{ $student->full_name }}">
                                                    <input class="form-check-input student-checkbox" type="checkbox" name="student_ids[]" value="{{ $student->id }}" id="student_{{ $student->id }}" data-student-id="{{ $student->id }}">
                                                    <label class="form-check-label" for="student_{{ $student->id }}">
                                                        {{ $student->full_name }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                        <small class="text-muted d-block mt-2">
                                            <i class="material-icons" style="font-size: 14px;">info</i>
                                            Tick để thêm vào lớp
                                        </small>
                                    </div>
                                </div>
                                
                                <!-- Hidden container for enrolled students checkboxes -->
                                <div id="student_checkboxes_container" style="display: none;"></div>
                            </div>
                        </div>

                        <hr class="my-3 border-light">

                        <!-- Section 3: Thông tin Lớp -->
                        <div class="form-section mb-4">
                            <h6 class="text-muted fw-bold mb-3 d-flex align-items-center">
                                <i class="material-icons text-info me-2" style="font-size: 20px;">settings</i>
                                Cấu hình Lớp học
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-dark">
                                            <i class="material-icons" style="font-size: 16px; vertical-align: middle;">group</i> Sĩ số tối đa
                                        </label>
                                        <input type="number" class="form-control form-control-sm" name="si_so" id="si_so" min="0" placeholder="VD: 30">
                                        <small class="text-muted">Số lượng học sinh tối đa</small>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-dark">
                                            <i class="material-icons" style="font-size: 16px; vertical-align: middle;">schedule</i> Giờ bắt đầu
                                        </label>
                                        <input type="time" class="form-control form-control-sm" name="start_time" id="start_time">
                                        <small class="text-muted">Giờ bắt đầu buổi học (VD: 08:00)</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-dark">
                                            <i class="material-icons" style="font-size: 16px; vertical-align: middle;">schedule</i> Giờ kết thúc
                                        </label>
                                        <input type="time" class="form-control form-control-sm" name="end_time" id="end_time">
                                        <small class="text-muted">Giờ kết thúc buổi học (VD: 09:30)</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-3 border-light">

                        <!-- Section 4: Thông tin Khoá học -->
                        <div class="form-section mb-4">
                            <h6 class="text-muted fw-bold mb-3 d-flex align-items-center">
                                <i class="material-icons text-warning me-2" style="font-size: 20px;">event</i>
                                Lịch trình Khoá học
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-dark">
                                            <i class="material-icons" style="font-size: 16px; vertical-align: middle;">date_range</i> Ngày bắt đầu
                                        </label>
                                        <input type="date" class="form-control form-control-sm" name="ngay_bat_dau" id="ngay_bat_dau">
                                        <small class="text-muted">Chọn ngày bắt đầu khoá học</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-dark">
                                            <i class="material-icons" style="font-size: 16px; vertical-align: middle;">schedule</i> Số buổi học
                                        </label>
                                        <input type="number" class="form-control form-control-sm" name="so_buoi_hoc" id="so_buoi_hoc" min="1" placeholder="VD: 12">
                                        <small class="text-muted">1 tuần 1 buổi</small>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-dark">
                                            <i class="material-icons" style="font-size: 16px; vertical-align: middle;">event_available</i> Ngày kết thúc
                                        </label>
                                        <input type="date" class="form-control form-control-sm bg-light" name="ngay_ket_thuc" id="ngay_ket_thuc" disabled>
                                        <small class="text-muted">
                                            <i class="material-icons" style="font-size: 12px;">auto_awesome</i>
                                            Tự động tính toán
                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-dark">
                                            <i class="material-icons" style="font-size: 16px; vertical-align: middle;">attach_money</i> Học phí
                                        </label>
                                        <input type="number" class="form-control form-control-sm" name="hoc_phi" id="hoc_phi" min="0" step="0.01" placeholder="VD: 500000">
                                        <small class="text-muted">Nhập số tiền (₫)</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                            <i class="material-icons" style="font-size: 16px;">close</i> Đóng
                        </button>
                        <button type="submit" class="btn btn-gradient-primary btn-sm">
                            <i class="material-icons" style="font-size: 16px;">save</i> Lưu Lớp học
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Xóa Lớp học -->
    <div class="modal fade" id="deleteLopHocModal" tabindex="-1" aria-labelledby="deleteLopHocLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteLopHocLabel">Xác nhận xóa lớp học</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Bạn có chắc chắn muốn xóa lớp học này không? (Thao tác không thể hoàn tác)
                </div>
                <form id="deleteLopHocForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-danger">Xóa</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('js')
    <script>
        // Lưu danh sách students vào window object để dùng trong editLopHoc
        window.allStudents = @json($students->map(function($s) { return ['id' => $s->id, 'name' => $s->full_name]; })->toArray());

        function resetLopHocForm() {
            document.getElementById('lopHocForm').action = "{{ route('lop-hoc.store') }}";
            document.getElementById('lopHocMethod').value = 'POST';
            document.getElementById('lopHocId').value = '';
            document.getElementById('ten_lop').value = '';
            document.getElementById('ma_lop').value = '';
            document.getElementById('subject_id').value = '';
            document.getElementById('si_so').value = '';
            document.getElementById('academic_year').value = '';
            document.getElementById('start_time').value = '';
            document.getElementById('end_time').value = '';
            document.getElementById('ngay_bat_dau').value = '';
            document.getElementById('so_buoi_hoc').value = '';
            document.getElementById('ngay_ket_thuc').value = '';
            document.getElementById('hoc_phi').value = '';
            document.getElementById('lopHocModalLabel').innerHTML = '<i class="material-icons align-middle me-2" style="font-size: 24px;">class</i>Tạo Lớp học';
            document.querySelector('.modal-header small').textContent = 'Nhập thông tin chi tiết của lớp học mới';
            document.getElementById('student-warning').classList.add('d-none');
            
            // Clear teacher select
            const teacherSelect = document.getElementById('teacher_ids');
            if (teacherSelect) {
                Array.from(teacherSelect.options).forEach(opt => opt.selected = false);
            }
            
            // Bỏ chọn tất cả học sinh và enable để tạo mới
            document.querySelectorAll('.student-checkbox').forEach(checkbox => {
                checkbox.checked = false;
                checkbox.disabled = false;  // Enable checkboxes cho CREATE mode
            });
            
            // Clear student lists and rebuild for CREATE mode
            const enrolledList = document.getElementById('student_list_enrolled');
            const availableList = document.getElementById('student_list_available');
            
            if (enrolledList && availableList) {
                // Clear enrolled list (should be empty for create mode)
                enrolledList.innerHTML = '';
                
                // Rebuild available list with all students using JavaScript data
                availableList.innerHTML = '';
                if (window.allStudents && window.allStudents.length > 0) {
                    window.allStudents.forEach(student => {
                        const formCheck = document.createElement('div');
                        formCheck.className = 'form-check mb-2';
                        formCheck.setAttribute('data-student-id', student.id);
                        
                        const checkbox = document.createElement('input');
                        checkbox.className = 'form-check-input student-checkbox';
                        checkbox.type = 'checkbox';
                        checkbox.name = 'student_ids[]';
                        checkbox.value = student.id;
                        checkbox.id = 'student_' + student.id;
                        checkbox.setAttribute('data-student-id', student.id);
                        checkbox.disabled = false;
                        checkbox.checked = false;
                        
                        const label = document.createElement('label');
                        label.className = 'form-check-label';
                        label.htmlFor = 'student_' + student.id;
                        label.textContent = student.name;
                        
                        formCheck.appendChild(checkbox);
                        formCheck.appendChild(label);
                        availableList.appendChild(formCheck);
                    });
                }
            }
            
            // Enable/Disable fields for CREATE mode (GỌI CUỐI CÙNG)
            setFormMode('create');
        }

        function setFormMode(mode) {
            const isCreate = mode === 'create';
            
            // Các fields ngày bắt đầu và số buổi - disable chỉ khi EDIT
            const dateFields = [
                'ngay_bat_dau',
                'so_buoi_hoc'
            ];
            
            dateFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (field) {
                    if (isCreate) {
                        // CREATE mode: enable để nhập
                        field.disabled = false;
                        field.readOnly = false;
                        field.style.opacity = '1';
                        field.style.cursor = 'pointer';
                    } else {
                        // EDIT mode: disable không sửa
                        field.disabled = true;
                        field.readOnly = true;
                        field.style.opacity = '0.6';
                        field.style.cursor = 'not-allowed';
                    }
                }
            });

            // Xử lý student checkboxes
            if (isCreate) {
                // CREATE mode: tất cả enable
                document.querySelectorAll('.student-checkbox').forEach(checkbox => {
                    checkbox.disabled = false;
                });
            } else {
                // EDIT mode: chỉ disable học sinh đã đăng ký, học sinh mới vẫn enable
                const enrolledList = document.getElementById('student_list_enrolled');
                if (enrolledList) {
                    // Disable tất cả checkbox trong cột đã đăng ký
                    enrolledList.querySelectorAll('.student-checkbox').forEach(checkbox => {
                        checkbox.disabled = true;
                    });
                }
                
                const availableList = document.getElementById('student_list_available');
                if (availableList) {
                    // Enable tất cả checkbox trong cột chưa đăng ký
                    availableList.querySelectorAll('.student-checkbox').forEach(checkbox => {
                        checkbox.disabled = false;
                    });
                }
            }

            // Thêm/xóa hint cho mode CREATE
            if (isCreate) {
                // Xóa hint cũ nếu có
                const oldHint = document.querySelector('.create-mode-hint');
                if (oldHint) oldHint.remove();
                
                // Thêm hint mới
                document.querySelector('.modal-body').insertAdjacentHTML('beforeend', 
                    '<div class="alert alert-info mt-3 create-mode-hint"><i class="material-icons" style="font-size: 14px;">info</i> <small>Chế độ tạo mới: Có thể thêm học sinh. Ngày bắt đầu và số buổi không thể thay đổi.</small></div>'
                );
            } else {
                const hint = document.querySelector('.create-mode-hint');
                if (hint) hint.remove();
                
                // Thêm hint cho EDIT mode
                const oldEditHint = document.querySelector('.edit-mode-hint');
                if (oldEditHint) oldEditHint.remove();
            }
        }

        // Xử lý di chuyển học sinh khi tick/untick checkbox
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('student-checkbox')) {
                const checkbox = e.target;
                const studentId = checkbox.getAttribute('data-student-id');
                const enrolledList = document.getElementById('student_list_enrolled');
                const availableList = document.getElementById('student_list_available');
                
                if (!enrolledList || !availableList) return;
                
                // Kiểm tra checkbox thuộc cột nào
                const inEnrolled = enrolledList.contains(checkbox);
                const inAvailable = availableList.contains(checkbox);
                
                // Nếu tick checkbox ở cột "chưa đăng ký"
                if (inAvailable && checkbox.checked) {
                    // KIỂM TRA XUNG ĐỘT GIỜ HỌC
                    const classroomId = document.getElementById('lopHocId').value;
                    
                    // Nếu là mode tạo mới (không có classroomId), bỏ qua kiểm tra
                    if (!classroomId) {
                        proceedWithStudentSelection(studentId, checkbox, enrolledList, availableList);
                        return;
                    }
                    
                    // Kiểm tra xung đột với server
                    fetch(`/api/class/check-student-conflict?student_id=${studentId}&class_id=${classroomId}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.has_conflict) {
                                // Có xung đột
                                let conflictMsg = 'Học sinh này có xung đột giờ học:\n\n';
                                data.conflicts.forEach(conflict => {
                                    conflictMsg += `Lớp: ${conflict.class_name}\n`;
                                    conflictMsg += `Ngày: ${conflict.conflict_date}\n`;
                                    conflictMsg += `Giờ hiện tại: ${conflict.conflict_time}\n`;
                                    conflictMsg += `Xung đột với: ${conflict.existing_time}\n\n`;
                                });
                                
                                alert('⚠️ CẢNH BÁO: ' + conflictMsg + 'Vui lòng chọn học sinh khác hoặc thay đổi lịch học.');
                                
                                // Uncheck checkbox
                                checkbox.checked = false;
                            } else {
                                // Không có xung đột, tiến hành thêm
                                proceedWithStudentSelection(studentId, checkbox, enrolledList, availableList);
                            }
                        })
                        .catch(error => {
                            console.error('Error checking conflict:', error);
                            // Nếu lỗi, cho phép tiếp tục (fallback)
                            proceedWithStudentSelection(studentId, checkbox, enrolledList, availableList);
                        });
                } else if (inEnrolled && checkbox.checked === false) {
                    // Nếu untick checkbox ở bảng "đã đăng ký" (nhưng checkbox bị disabled nên không thể untick trực tiếp)
                    // Logic này sẽ không chạy vì checkbox bị disabled
                }
            }
        }, true);

        // Helper function để thực hiện di chuyển học sinh
        function proceedWithStudentSelection(studentId, checkbox, enrolledList, availableList) {
            // Tạo clone ở bảng "đã đăng ký" (disabled)
            const cloned = checkbox.closest('.form-check').cloneNode(true);
            const clonedCheckbox = cloned.querySelector('.student-checkbox');
            clonedCheckbox.disabled = true;
            clonedCheckbox.checked = true;
            
            // Remove nếu đã có
            const existingClone = enrolledList.querySelector(`[data-cloned-student="${studentId}"]`);
            if (existingClone) existingClone.remove();
            
            cloned.setAttribute('data-cloned-student', studentId);
            enrolledList.appendChild(cloned);
            
            // Unchecked checkbox ở bảng "chưa đăng ký" sau khi di chuyển
            checkbox.checked = false;
            
            console.log(`Moved student ${studentId} to enrolled list`);
        }

        // Xử lý tính ngày kết thúc
        document.getElementById('ngay_bat_dau').addEventListener('change', calculateEndDate);
        document.getElementById('so_buoi_hoc').addEventListener('change', calculateEndDate);

        function calculateEndDate() {
            const startDate = document.getElementById('ngay_bat_dau').value;
            const sessions = parseInt(document.getElementById('so_buoi_hoc').value) || 0;
            
            if (startDate && sessions > 0) {
                // Tính ngày kết thúc (1 tuần 1 buổi)
                const start = new Date(startDate);
                const end = new Date(start);
                end.setDate(end.getDate() + (sessions - 1) * 7);
                
                const year = end.getFullYear();
                const month = String(end.getMonth() + 1).padStart(2, '0');
                const day = String(end.getDate()).padStart(2, '0');
                
                document.getElementById('ngay_ket_thuc').value = `${year}-${month}-${day}`;
            } else {
                document.getElementById('ngay_ket_thuc').value = '';
            }
        }

        // Store original values to track changes
        let originalValues = {};

        function editLopHoc(id, ten_lop, subject_id, si_so, nam_hoc, ma_lop) {
            document.getElementById('lopHocForm').action = "{{ url('lop-hoc') }}/" + id;
            document.getElementById('lopHocMethod').value = 'PUT';
            document.getElementById('lopHocId').value = id;
            document.getElementById('ten_lop').value = ten_lop;
            document.getElementById('ma_lop').value = ma_lop || '';  // Điền mã lớp
            document.getElementById('subject_id').value = subject_id;
            document.getElementById('si_so').value = si_so;
            // nam_hoc contains academic_year (integer year). Set select value.
            document.getElementById('academic_year').value = nam_hoc || '';
            document.getElementById('lopHocModalLabel').innerHTML = '<i class="material-icons align-middle me-2" style="font-size: 24px;">edit</i>Sửa Lớp học';
            document.querySelector('.modal-header small').textContent = 'Cập nhật thông tin của lớp học';
            
            // Save original values to track which fields changed
            originalValues = {
                ten_lop: ten_lop,
                ma_lop: ma_lop || '',
                subject_id: subject_id,
                si_so: si_so || '',
                academic_year: nam_hoc || '',
                ngay_bat_dau: document.getElementById('ngay_bat_dau').value,
                ngay_ket_thuc: document.getElementById('ngay_ket_thuc').value,
                start_time: document.getElementById('start_time').value,
                end_time: document.getElementById('end_time').value,
                so_buoi_hoc: document.getElementById('so_buoi_hoc').value,
                hoc_phi: document.getElementById('hoc_phi').value,
            };
            
            // Disable/Keep disabled fields for EDIT mode
            setFormMode('edit');
            
            // Lấy dữ liệu lớp học để kiểm tra học phí
            Promise.all([
                fetch(`/api/students`).then(r => r.json()),
                fetch(`/api/class/${id}`).then(r => r.json()),
                fetch(`/api/class/${id}/teachers`).then(r => r.json())
            ])
                .then(([allStudents, classroom, classTeachers]) => {
                    console.log('allStudents:', allStudents);
                    console.log('classroom:', classroom);
                    
                    const hasPrice = classroom.tuition_fee !== null && classroom.tuition_fee > 0;
                    const warning = document.getElementById('student-warning');
                    
                    if (hasPrice) {
                        warning.classList.remove('d-none');
                    } else {
                        warning.classList.add('d-none');
                    }
                    
                    // Xóa sạch 2 cột
                    const enrolledList = document.getElementById('student_list_enrolled');
                    const availableList = document.getElementById('student_list_available');
                    enrolledList.innerHTML = '';
                    availableList.innerHTML = '';
                    
                    let enrolledCount = 0;
                    let availableCount = 0;
                    
                    // Rebuild từ allStudents - dựa vào class_id
                    if (Array.isArray(allStudents)) {
                        allStudents.forEach(student => {
                            const formCheck = document.createElement('div');
                            formCheck.className = 'form-check mb-2';
                            formCheck.setAttribute('data-student-id', student.id);
                            
                            const checkbox = document.createElement('input');
                            checkbox.className = 'form-check-input student-checkbox';
                            checkbox.type = 'checkbox';
                            checkbox.name = 'student_ids[]';
                            checkbox.value = student.id;
                            checkbox.id = `student_${student.id}`;
                            checkbox.setAttribute('data-student-id', student.id);
                            
                            const label = document.createElement('label');
                            label.className = 'form-check-label';
                            label.htmlFor = `student_${student.id}`;
                            label.textContent = student.full_name;
                            
                            formCheck.appendChild(checkbox);
                            formCheck.appendChild(label);
                            
                            // Kiểm tra dựa vào:
                            // 1. class_id: nếu class_id = lớp hiện tại => đã đăng ký (lớp chính)
                            // 2. classroom_ids: nếu lớp hiện tại trong danh sách lớp phụ => đã đăng ký
                            const isEnrolled = student.class_id == id || 
                                             (Array.isArray(student.classroom_ids) && student.classroom_ids.includes(parseInt(id)));
                            
                            console.log(`Student ${student.id} (${student.full_name}): class_id=${student.class_id}, classroom_ids=${JSON.stringify(student.classroom_ids)}, current_class_id=${id}, enrolled=${isEnrolled}`);
                            
                            if (isEnrolled) {
                                // Đã được xếp vào lớp này: hiển thị ở enrolled + check + disable
                                checkbox.checked = true;
                                checkbox.disabled = true;
                                enrolledList.appendChild(formCheck);
                                enrolledCount++;
                            } else {
                                // Chưa được xếp vào lớp này: hiển thị ở available + uncheck + ENABLE (để có thể tích hoặc di chuyển)
                                checkbox.checked = false;
                                checkbox.disabled = false; // ENABLE để người dùng có thể tích (thêm hoặc di chuyển từ lớp khác)
                                availableList.appendChild(formCheck);
                                availableCount++;
                            }
                        });
                    }
                    
                    console.log(`Enrolled: ${enrolledCount}, Available: ${availableCount}`);

                    // Set selected teachers in select box
                    const teacherSelect = document.getElementById('teacher_ids');
                    if (teacherSelect && Array.isArray(classTeachers)) {
                        const teacherIds = classTeachers.map(t => String(t.id));
                        Array.from(teacherSelect.options).forEach(opt => {
                            opt.selected = teacherIds.includes(opt.value);
                        });
                        // If using a plugin (select2), trigger change event
                        try { teacherSelect.dispatchEvent(new Event('change')); } catch(e){}
                    }

                    // Hiển thị thông tin khoá học
                    if (classroom.start_date) {
                        // Parse date to yyyy-MM-dd format
                        const startDate = new Date(classroom.start_date);
                        const startDateStr = startDate.toISOString().split('T')[0];
                        document.getElementById('ngay_bat_dau').value = startDateStr;
                    }
                    if (classroom.end_date) {
                        // Parse date to yyyy-MM-dd format
                        const endDate = new Date(classroom.end_date);
                        const endDateStr = endDate.toISOString().split('T')[0];
                        document.getElementById('ngay_ket_thuc').value = endDateStr;
                    }
                    if (classroom.start_time) {
                        document.getElementById('start_time').value = classroom.start_time.substring(0, 5); // HH:mm format
                    }
                    if (classroom.end_time) {
                        document.getElementById('end_time').value = classroom.end_time.substring(0, 5); // HH:mm format
                    }
                    if (classroom.number_of_sessions) {
                        document.getElementById('so_buoi_hoc').value = classroom.number_of_sessions;
                    }
                    if (classroom.tuition_fee) {
                        document.getElementById('hoc_phi').value = classroom.tuition_fee;
                    }
                    // Update originalValues after loading data from API
                    originalValues = {
                        ten_lop: ten_lop,
                        ma_lop: ma_lop || '',
                        subject_id: subject_id,
                        si_so: si_so || '',
                        academic_year: nam_hoc || '',
                        ngay_bat_dau: document.getElementById('ngay_bat_dau').value,
                        ngay_ket_thuc: document.getElementById('ngay_ket_thuc').value,
                        start_time: document.getElementById('start_time').value,
                        end_time: document.getElementById('end_time').value,
                        so_buoi_hoc: document.getElementById('so_buoi_hoc').value,
                        hoc_phi: document.getElementById('hoc_phi').value,
                    };
                })
                .catch(err => console.error('Error loading class data:', err));
        }

        function confirmDeleteLopHoc(id) {
            document.getElementById('deleteLopHocForm').action = "{{ url('lop-hoc') }}/" + id;
        }

        // Re-enable hidden fields before form submission so they get sent
        document.getElementById('lopHocForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Nếu là mode EDIT, chỉ gửi các trường thay đổi
            const isEditMode = document.getElementById('lopHocMethod').value === 'PUT';
            
            if (isEditMode && Object.keys(originalValues).length > 0) {
                // Collect only changed fields
                const formData = new FormData();
                formData.append('_method', 'PUT');
                formData.append('_token', document.querySelector('[name="_token"]').value);
                
                let hasChanges = false;
                
                // Check each field for changes
                const fieldsToCheck = [
                    'ten_lop', 'ma_lop', 'subject_id', 'si_so', 'academic_year',
                    'ngay_bat_dau', 'ngay_ket_thuc', 'start_time', 'end_time',
                    'so_buoi_hoc', 'hoc_phi'
                ];
                
                fieldsToCheck.forEach(field => {
                    const element = document.getElementById(field);
                    if (element) {
                        const currentValue = element.value || '';
                        const originalValue = originalValues[field] || '';
                        
                        if (currentValue !== originalValue) {
                            // Field changed - send it
                            formData.append(field, currentValue);
                            console.log(`Changed: ${field} from "${originalValue}" to "${currentValue}"`);
                            hasChanges = true;
                        }
                    }
                });
                
                // Always send student selections and teacher selections
                // Lấy danh sách student_ids từ bảng "đã đăng ký" (enrolled list)
                const enrolledList = document.getElementById('student_list_enrolled');
                let hasStudentChanges = false;
                if (enrolledList) {
                    const enrolledCheckboxes = enrolledList.querySelectorAll('.student-checkbox:checked');
                    console.log('Enrolled checkboxes found:', enrolledCheckboxes.length);
                    enrolledCheckboxes.forEach(checkbox => {
                        formData.append('student_ids[]', checkbox.value);
                        hasStudentChanges = true;
                        console.log('Added student:', checkbox.value);
                    });
                } else {
                    console.log('Enrolled list not found!');
                }
                
                const teacherSelect = document.getElementById('teacher_ids');
                let hasTeacherChanges = false;
                if (teacherSelect) {
                    const selectedOptions = Array.from(teacherSelect.selectedOptions);
                    console.log('Teachers found:', selectedOptions.length);
                    selectedOptions.forEach(option => {
                        formData.append('teacher_ids[]', option.value);
                        hasTeacherChanges = true;
                    });
                }
                
                // Luôn gửi dù không có thay đổi trường (vì có thể chỉ thêm/sửa học sinh)
                hasChanges = hasChanges || hasStudentChanges || hasTeacherChanges;
                
                console.log('Submitting with changes:', hasChanges);
                console.log('FormData contents:');
                for (let [key, value] of formData.entries()) {
                    console.log(`${key}: ${value}`);
                }
                
                // Submit using fetch
                const formAction = this.action;
                console.log('Form action:', formAction);
                console.log('Is edit mode:', isEditMode);
                
                fetch(formAction, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    console.log('Response headers:', response.headers);
                    if (response.status === 422) {
                        // Validation errors
                        return response.json().then(data => {
                            console.log('Validation errors:', data);
                            let errorMsg = 'Lỗi xác thực:\n';
                            for (let field in data.errors) {
                                errorMsg += data.errors[field].join('\n') + '\n';
                            }
                            throw new Error(errorMsg);
                        });
                    }
                    if (!response.ok) {
                        return response.text().then(text => {
                            console.log('Server error response:', text);
                            throw new Error(text || 'Lỗi máy chủ');
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Response data:', data);
                    if (data.success) {
                        // Close modal and reload page
                        const modal = bootstrap.Modal.getInstance(document.getElementById('lopHocModal'));
                        if (modal) modal.hide();
                        
                        // Show success message
                        setTimeout(() => {
                            location.reload();
                        }, 500);
                    } else {
                        alert('Lỗi: ' + (data.message || 'Không thể cập nhật lớp học'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Lỗi khi cập nhật: ' + error.message);
                });
            } else {
                // CREATE mode - submit normally
                this.submit();
            }
        });

        // Reset form state when modal is closed (hidden)
        const lopHocModal = document.getElementById('lopHocModal');
        if (lopHocModal) {
            lopHocModal.addEventListener('hidden.bs.modal', function () {
                console.log('Modal hidden - resetting form');
                resetLopHocForm();
            });
        }
    </script>
    <style>
        /* Modal Styling */
        .modal-content {
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px 12px 0 0;
            padding: 1.5rem;
        }

        .modal-header h5 {
            font-size: 1.4rem;
            letter-spacing: 0.5px;
        }

        .modal-header small {
            display: block;
            font-size: 0.85rem;
            margin-top: 0.3rem;
        }

        /* Form Control Styling */
        .form-control-sm,
        .form-control {
            border: 1px solid #e0e7ff;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .form-control-sm:focus,
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
        }

        /* Disabled/ReadOnly Fields */
        .form-control:disabled,
        .form-control-sm:disabled {
            background-color: #f3f4f6;
            border-color: #e5e7eb;
            color: #9ca3af;
            cursor: not-allowed !important;
            opacity: 0.6;
        }

        .form-control[readonly],
        .form-control-sm[readonly] {
            background-color: #f9fafb;
            border-color: #e5e7eb;
            color: #6b7280;
            cursor: not-allowed !important;
        }

        /* Label Styling */
        .form-label {
            font-size: 0.95rem;
            margin-bottom: 0.5rem;
            color: #2d3748;
            display: flex;
            align-items: center;
        }

        .form-label .material-icons {
            color: #667eea;
            margin-right: 0.4rem;
        }

        /* Section Headers */
        .form-section h6 {
            color: #1a202c;
            font-size: 1.05rem;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            border-bottom: 2px solid #f0f4ff;
            padding-bottom: 0.8rem;
        }

        .form-section h6 .material-icons {
            font-size: 20px !important;
        }

        /* Student List Styling */
        .student-list {
            background: #f9fafb;
        }

        /* Section headers for two columns */
        .student-section-header {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.8rem;
            padding-bottom: 0.6rem;
            border-bottom: 2px solid #f0f4ff;
            font-size: 0.95rem;
        }

        .student-list-enrolled {
            background-color: #f0fdf4 !important;
            border-color: #d1fae5 !important;
        }

        .student-list-available {
            background-color: #fffbeb !important;
            border-color: #fef3c7 !important;
        }

        .student-list .form-check {
            padding: 0.4rem 0.2rem;
            border-radius: 6px;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .student-list .form-check:hover {
            background: rgba(102, 126, 234, 0.08);
        }

        .student-list .form-check-input {
            border-radius: 4px;
            cursor: pointer;
            margin-top: 0;
            flex-shrink: 0;
        }

        .student-list .form-check-input:checked {
            background-color: #667eea;
            border-color: #667eea;
        }

        .student-list .form-check-input:disabled {
            cursor: not-allowed !important;
            opacity: 0.6;
            background-color: #e5e7eb;
            border-color: #d1d5db;
        }

        .student-list .form-check-input:checked:disabled {
            background-color: #9ca3af;
            border-color: #6b7280;
        }

        .student-list .form-check-label {
            cursor: pointer;
            user-select: none;
            color: #2d3748;
            margin-bottom: 0;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .student-list .form-check-label:has(+ .form-check-input:disabled) {
            color: #6b7280;
            cursor: not-allowed;
        }

        /* Alert Styling */
        .alert {
            border-radius: 8px;
            border: none;
        }

        .alert-warning {
            background-color: #fef3c7;
            color: #92400e;
        }

        .create-mode-hint {
            background-color: #dbeafe;
            color: #1e40af;
            border-left: 4px solid #3b82f6;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .alert-info {
            background-color: #e0e7ff;
            color: #3730a3;
            border-left: 4px solid #667eea;
        }

        .alert-light {
            background-color: #f8f9ff !important;
        }

        /* Modal Footer */
        .modal-footer {
            padding: 1.2rem;
            border-top: 1px solid #e5e7eb;
            gap: 0.5rem;
        }

        .modal-footer .btn {
            border-radius: 6px;
            font-weight: 500;
            padding: 0.5rem 1rem;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .modal-footer .btn-outline-secondary {
            border-color: #d1d5db;
            color: #6b7280;
        }

        .modal-footer .btn-outline-secondary:hover {
            background-color: #f3f4f6;
            border-color: #9ca3af;
        }

        .btn-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
        }

        .btn-gradient-primary:hover {
            background: linear-gradient(135deg, #5568d3 0%, #6a4290 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        /* Row Spacing */
        .row > .col-md-6 {
            margin-bottom: 0.5rem;
        }

        /* Small Text */
        small {
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        small .material-icons {
            font-size: 14px;
        }

        /* Disabled Input */
        .form-control:disabled,
        .form-control-sm:disabled {
            background-color: #f3f4f6;
            border-color: #e5e7eb;
            color: #9ca3af;
        }

        /* Multi-select Styling */
        .select-multiple {
            height: auto;
            min-height: 120px;
        }

        .select-multiple option {
            padding: 0.4rem;
            margin-bottom: 0.2rem;
        }

        /* Select Styling */
        select.form-control,
        select.form-control-sm {
            cursor: pointer;
        }

        select.form-control option,
        select.form-control-sm option {
            padding: 0.5rem;
        }

        /* Icon Alignment */
        .material-icons {
            vertical-align: middle;
            user-select: none;
        }

        /* Border Separator */
        hr {
            border: 0;
            height: 1px;
            background: linear-gradient(to right, #e5e7eb, #e5e7eb 50%, transparent 50%);
            margin: 1.5rem 0;
        }

        /* Hover Effects */
        .form-control:hover,
        .form-control-sm:hover {
            border-color: #cbd5e1;
        }

        /* Animation */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-body {
            animation: slideDown 0.3s ease;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .modal-dialog {
                margin: 0.5rem;
            }

            .modal-header {
                padding: 1rem;
            }

            .modal-header h5 {
                font-size: 1.2rem;
            }

            .form-label {
                font-size: 0.9rem;
            }

            .row > .col-md-6 {
                margin-bottom: 1rem;
            }
        }
    </style>
    @endpush

</x-layout>