<x-layout bodyClass="g-sidenav-show bg-gray-200">
    <x-navbars.sidebar activePage='teacher-report'></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <div class="container-fluid py-4">
            <!-- Header -->
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="mb-0">📊 Báo Cáo Giáo Viên</h2>
                    <p class="text-muted small">Quản lý thông tin gán lớp và đánh giá hiệu suất giáo viên</p>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div>
                                    <h6 class="text-uppercase text-muted font-weight-bold mb-2">Tổng Giáo Viên</h6>
                                    <h3 class="mb-0">{{ $allTeachers->count() }}</h3>
                                </div>
                                <div class="ms-auto">
                                    <i class="material-icons text-lg text-info">people</i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div>
                                    <h6 class="text-uppercase text-muted font-weight-bold mb-2">Đã Gán Lớp</h6>
                                    <h3 class="mb-0 text-success">{{ $assignedTeachers->count() }}</h3>
                                </div>
                                <div class="ms-auto">
                                    <i class="material-icons text-lg text-success">check_circle</i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div>
                                    <h6 class="text-uppercase text-muted font-weight-bold mb-2">Chưa Gán Lớp</h6>
                                    <h3 class="mb-0 text-warning">{{ $unassignedTeachers->count() }}</h3>
                                </div>
                                <div class="ms-auto">
                                    <i class="material-icons text-lg text-warning">pending</i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PHẦN 1: Giáo viên đã được gán lớp -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header pb-3">
                            <h6 class="mb-0">✅ Giáo Viên Đã Được Gán Lớp ({{ $assignedTeachers->count() }})</h6>
                        </div>
                        <div class="card-body px-0 pt-0 pb-2">
                            @if($assignedTeachers->isEmpty())
                                <div class="alert alert-info mx-3 mt-3">
                                    <i class="material-icons me-2">info</i>
                                    Không có giáo viên nào được gán lớp.
                                </div>
                            @else
                                <div class="table-responsive p-0">
                                    <table class="table table-hover align-items-center mb-0">
                                        <thead class="bg-gray-100">
                                            <tr>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Tên Giáo Viên
                                                </th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Email
                                                </th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Số Lớp
                                                </th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Danh Sách Lớp
                                                </th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Điểm TB
                                                </th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Hành Động
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($assignedTeachers as $teacher)
                                                <tr>
                                                    <td class="ps-4">
                                                        <div class="d-flex align-items-center">
                                                            <div>
                                                                <h6 class="mb-0 text-sm font-weight-bold">{{ $teacher->full_name }}</h6>
                                                                <p class="text-secondary text-xs mb-0">ID: {{ $teacher->id }}</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="text-sm">{{ $teacher->email ?? 'N/A' }}</span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge badge-sm bg-gradient-info">
                                                            {{ $teacher->classCount }} lớp
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="d-flex flex-wrap justify-content-center gap-1">
                                                            @foreach($teacher->classes as $class)
                                                                <span class="badge badge-sm bg-gradient-secondary">
                                                                    {{ $class->name }}
                                                                </span>
                                                            @endforeach
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        @if($teacher->avgGrade !== null)
                                                            <span class="badge badge-sm {{ $teacher->avgGrade >= 7 ? 'bg-gradient-success' : ($teacher->avgGrade >= 5 ? 'bg-gradient-warning' : 'bg-gradient-danger') }}">
                                                                {{ number_format($teacher->avgGrade, 2) }}
                                                            </span>
                                                        @else
                                                            <span class="text-secondary text-xs">Chưa có điểm</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <button type="button" class="btn btn-sm btn-link px-3 mb-0" 
                                                                onclick="viewTeacherDetail({{ $teacher->id }})">
                                                            <i class="material-icons me-1">visibility</i>
                                                            Chi Tiết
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

            <!-- PHẦN 2: Giáo viên chưa được gán lớp -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header pb-3">
                            <h6 class="mb-0">⚠️ Giáo Viên Chưa Được Gán Lớp ({{ $unassignedTeachers->count() }})</h6>
                        </div>
                        <div class="card-body px-0 pt-0 pb-2">
                            @if($unassignedTeachers->isEmpty())
                                <div class="alert alert-success mx-3 mt-3">
                                    <i class="material-icons me-2">check</i>
                                    Tất cả giáo viên đã được gán lớp!
                                </div>
                            @else
                                <div class="table-responsive p-0">
                                    <table class="table table-hover align-items-center mb-0">
                                        <thead class="bg-gray-100">
                                            <tr>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Tên Giáo Viên
                                                </th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Email
                                                </th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Số Điện Thoại
                                                </th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Trình Độ
                                                </th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Kinh Nghiệm
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($unassignedTeachers as $teacher)
                                                <tr class="opacity-75">
                                                    <td class="ps-4">
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar avatar-sm me-3">
                                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($teacher->full_name) }}&background=random" alt="avatar" class="rounded-circle">
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-0 text-sm font-weight-bold">{{ $teacher->full_name }}</h6>
                                                                <p class="text-secondary text-xs mb-0">ID: {{ $teacher->id }}</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="text-sm">{{ $teacher->email ?? 'N/A' }}</span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="text-sm">{{ $teacher->phone ?? 'N/A' }}</span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge badge-sm bg-gradient-secondary">
                                                            {{ \App\Helpers\TranslationHelper::qualificationToVietnamese($teacher->qualification) ?? 'N/A' }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="text-sm">
                                                            @if($teacher->experience)
                                                                {{ $teacher->experience }} năm
                                                            @else
                                                                Chưa xác định
                                                            @endif
                                                        </span>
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

            <!-- PHẦN 3: Điểm trung bình của các lớp -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header pb-3">
                            <h6 class="mb-0">📈 Điểm Trung Bình Của Các Lớp Phụ Trách</h6>
                        </div>
                        <div class="card-body px-0 pt-0 pb-2">
                            @if($assignedTeachers->isEmpty() || $assignedTeachers->every(fn($t) => $t->avgGrade === null))
                                <div class="alert alert-warning mx-3 mt-3">
                                    <i class="material-icons me-2">warning</i>
                                    Chưa có dữ liệu điểm số để hiển thị.
                                </div>
                            @else
                                <div class="table-responsive p-0">
                                    <table class="table table-hover align-items-center mb-0">
                                        <thead class="bg-gray-100">
                                            <tr>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Tên Giáo Viên
                                                </th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Số Lớp Phụ Trách
                                                </th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Điểm Trung Bình Chung
                                                </th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Đánh Giá
                                                </th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Trạng Thái
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($assignedTeachers as $teacher)
                                                @if($teacher->avgGrade !== null)
                                                    <tr>
                                                        <td class="ps-4">
                                                            <h6 class="text-sm font-weight-bold mb-0">{{ $teacher->full_name }}</h6>
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="badge badge-sm bg-gradient-info">
                                                                {{ $teacher->classCount }} lớp
                                                            </span>
                                                        </td>
                                                        <td class="text-center">
                                                            <div>
                                                                <h6 class="text-sm font-weight-bold mb-1">
                                                                    {{ number_format($teacher->avgGrade, 2) }}/10
                                                                </h6>
                                                                <div class="progress progress-xs">
                                                                    <div class="progress-bar {{ $teacher->avgGrade >= 8 ? 'bg-success' : ($teacher->avgGrade >= 6 ? 'bg-info' : ($teacher->avgGrade >= 5 ? 'bg-warning' : 'bg-danger')) }}" 
                                                                         role="progressbar" 
                                                                         style="width: {{ ($teacher->avgGrade / 10) * 100 }}%;" 
                                                                         aria-valuenow="{{ $teacher->avgGrade }}" 
                                                                         aria-valuemin="0" 
                                                                         aria-valuemax="10">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            @if($teacher->avgGrade >= 8)
                                                                <span class="badge bg-gradient-success">Xuất sắc</span>
                                                            @elseif($teacher->avgGrade >= 7)
                                                                <span class="badge bg-gradient-info">Tốt</span>
                                                            @elseif($teacher->avgGrade >= 6)
                                                                <span class="badge bg-gradient-success">Khá</span>
                                                            @elseif($teacher->avgGrade >= 5)
                                                                <span class="badge bg-gradient-warning">Trung Bình</span>
                                                            @else
                                                                <span class="badge bg-gradient-danger">Cần Cải Thiện</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="badge badge-sm bg-gradient-secondary">
                                                                Hoạt Động
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <x-footers.auth />
    </main>

    <!-- Modal: Chi tiết giáo viên -->
    <div class="modal fade" id="teacherDetailModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Chi Tiết Giáo Viên</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="teacherDetailContent">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Đang tải...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Chi tiết lớp của giáo viên -->
    <div class="modal fade" id="classDetailModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Chi Tiết Lớp</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="classDetailContent">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Đang tải...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .progress-xs {
            height: 0.25rem;
            margin-top: 0.25rem;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .badge {
            font-weight: 500;
            padding: 0.35rem 0.65rem;
        }

        h2 {
            color: #344767;
            font-weight: 600;
        }

        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            background: linear-gradient(90deg, #f8f9fa 0%, #ffffff 100%);
            border-bottom: 1px solid #e3e3e3;
        }

        .btn-view-detail {
            cursor: pointer;
            color: #67b3cc;
            text-decoration: none;
            font-weight: 500;
        }

        .btn-view-detail:hover {
            color: #0d5e8a;
            text-decoration: underline;
        }

        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #67b3cc;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // View teacher detail
        window.viewTeacherDetail = function(teacherId) {
            const modal = new bootstrap.Modal(document.getElementById('teacherDetailModal'));
            const content = document.getElementById('teacherDetailContent');
            
            content.innerHTML = '<div class="spinner-border" role="status"><span class="visually-hidden">Đang tải...</span></div>';
            
            fetch(`/api/teacher-report/${teacherId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        const teacher = data.data;
                        content.innerHTML = `
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="font-weight-bold">Thông Tin Cơ Bản</h6>
                                    <table class="table table-sm">
                                        <tr>
                                            <td class="font-weight-bold">Tên:</td>
                                            <td>${teacher.full_name}</td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold">Email:</td>
                                            <td>${teacher.email || 'N/A'}</td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold">Điện thoại:</td>
                                            <td>${teacher.phone || 'N/A'}</td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold">Trình độ:</td>
                                            <td><span class="badge bg-gradient-info">${teacher.qualification || 'N/A'}</span></td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="font-weight-bold">Thống Kê</h6>
                                    <table class="table table-sm">
                                        <tr>
                                            <td class="font-weight-bold">Số Lớp:</td>
                                            <td><span class="badge bg-gradient-success">${teacher.classCount}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold">Tổng Học Viên:</td>
                                            <td><span class="badge bg-gradient-info">${teacher.totalStudents}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold">Điểm TB:</td>
                                            <td>
                                                ${typeof teacher.avgGrade === 'number' && teacher.avgGrade !== null ? 
                                                    `<span class="badge ${teacher.avgGrade >= 7 ? 'bg-gradient-success' : 'bg-gradient-warning'}">${teacher.avgGrade.toFixed(2)}</span>` 
                                                    : '<span class="text-muted">Chưa có</span>'
                                                }
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold">Kinh Nghiệm:</td>
                                            <td>${teacher.experience ? teacher.experience + ' năm' : 'Chưa xác định'}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <hr />
                            <h6 class="font-weight-bold">Danh Sách Lớp Phụ Trách</h6>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Lớp Học</th>
                                            <th>Môn Học</th>
                                            <th>Số Học Viên</th>
                                            <th>Hành Động</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${teacher.classes && teacher.classes.length > 0 ?
                                            teacher.classes.map(cls => `
                                                <tr>
                                                    <td>${cls.name}</td>
                                                    <td>${cls.subject ? cls.subject.name : 'N/A'}</td>
                                                    <td>${cls.studentCount || (cls.students ? cls.students.length : 0)}</td>
                                                    <td>
                                                        <button type="button" class="btn btn-sm btn-link" 
                                                                onclick="viewClassDetail(${teacher.id}, ${cls.id})">
                                                            <i class="material-icons me-1">visibility</i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            `).join('')
                                            : '<tr><td colspan="4" class="text-center text-muted">Không có lớp</td></tr>'
                                        }
                                    </tbody>
                                </table>
                            </div>
                        `;
                    } else {
                        content.innerHTML = `<div class="alert alert-danger">${data.message || 'Lỗi khi tải dữ liệu'}</div>`;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    content.innerHTML = `<div class="alert alert-danger">Lỗi khi tải dữ liệu: ${error.message}</div>`;
                });
            
            modal.show();
        }

        // View class detail
        window.viewClassDetail = function(teacherId, classId) {
            const modal = new bootstrap.Modal(document.getElementById('classDetailModal'));
            const content = document.getElementById('classDetailContent');
            
            content.innerHTML = '<div class="spinner-border" role="status"><span class="visually-hidden">Đang tải...</span></div>';
            
            fetch(`/api/teacher-report/${teacherId}/class/${classId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        const cls = data.data;
                        const distribution = cls.gradeDistribution;
                        content.innerHTML = `
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <h6 class="font-weight-bold">Thông Tin Lớp</h6>
                                    <table class="table table-sm">
                                        <tr>
                                            <td class="font-weight-bold">Tên Lớp:</td>
                                            <td>${cls.name}</td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold">Môn Học:</td>
                                            <td>${cls.subject ? cls.subject.name : 'N/A'}</td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold">Số Học Viên:</td>
                                            <td><span class="badge bg-gradient-info">${cls.studentCount}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold">Điểm TB:</td>
                                            <td>
                                                ${typeof cls.avgGrade === 'number' && cls.avgGrade !== null ? 
                                                    `<span class="badge ${cls.avgGrade >= 7 ? 'bg-gradient-success' : 'bg-gradient-warning'}">${cls.avgGrade.toFixed(2)}</span>` 
                                                    : '<span class="text-muted">Chưa có</span>'
                                                }
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="font-weight-bold">Phân Phối Điểm</h6>
                                    <table class="table table-sm">
                                        <tr>
                                            <td>Xuất Sắc (>9):</td>
                                            <td><span class="badge bg-gradient-success">${distribution.xuat_sac}</span></td>
                                        </tr>
                                        <tr>
                                            <td>Giỏi (8-9):</td>
                                            <td><span class="badge bg-gradient-info">${distribution.gioi}</span></td>
                                        </tr>
                                        <tr>
                                            <td>Khá (6.5-7.9):</td>
                                            <td><span class="badge bg-gradient-warning">${distribution.kha}</span></td>
                                        </tr>
                                        <tr>
                                            <td>Trung Bình (5-6.4):</td>
                                            <td><span class="badge bg-gradient-warning">${distribution.trung_binh}</span></td>
                                        </tr>
                                        <tr>
                                            <td>Yếu (&lt;5):</td>
                                            <td><span class="badge bg-gradient-danger">${distribution.yeu}</span></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <h6 class="font-weight-bold mb-3">📋 Chi Tiết Điểm Từng Học Viên</h6>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-striped">
                                            <thead>
                                                <tr>
                                                    <th>STT</th>
                                                    <th>Tên Học Viên</th>
                                                    <th>Email</th>
                                                    <th class="text-center">Điểm</th>
                                                    <th class="text-center">Xếp Loại</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                ${cls.grades && cls.grades.length > 0 ?
                                                    cls.grades.map((grade, index) => {
                                                        let xepLoai = 'Yếu';
                                                        let badgeClass = 'bg-gradient-danger';
                                                        const scoreValue = parseFloat(grade.score) || 0;
                                                        if (scoreValue > 9) {
                                                            xepLoai = 'Xuất Sắc';
                                                            badgeClass = 'bg-gradient-success';
                                                        } else if (scoreValue >= 8) {
                                                            xepLoai = 'Giỏi';
                                                            badgeClass = 'bg-gradient-info';
                                                        } else if (scoreValue >= 6.5) {
                                                            xepLoai = 'Khá';
                                                            badgeClass = 'bg-gradient-warning';
                                                        } else if (scoreValue >= 5) {
                                                            xepLoai = 'Trung Bình';
                                                            badgeClass = 'bg-gradient-warning';
                                                        }
                                                        return `
                                                            <tr>
                                                                <td>${index + 1}</td>
                                                                <td>${grade.student ? grade.student.name : 'N/A'}</td>
                                                                <td>${grade.student ? grade.student.email : 'N/A'}</td>
                                                                <td class="text-center font-weight-bold">${grade.score ? parseFloat(grade.score).toFixed(2) : 'N/A'}</td>
                                                                <td class="text-center"><span class="badge ${badgeClass}">${xepLoai}</span></td>
                                                            </tr>
                                                        `;
                                                    }).join('')
                                                    : '<tr><td colspan="5" class="text-center text-muted">Không có dữ liệu điểm</td></tr>'
                                                }
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        `;
                    } else {
                        content.innerHTML = `<div class="alert alert-danger">${data.message || 'Lỗi khi tải dữ liệu'}</div>`;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    content.innerHTML = `<div class="alert alert-danger">Lỗi khi tải dữ liệu: ${error.message}</div>`;
                });
            
            modal.show();
        }

        // Show notification
        function showNotification(message, type) {
            // You can implement toast notification here
            console.log(`[${type.toUpperCase()}] ${message}`);
        }
    });
    </script>
</x-layout>