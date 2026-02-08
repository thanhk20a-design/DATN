<x-layout bodyClass="g-sidenav-show bg-gray-200">
    <x-navbars.sidebar activePage="profile"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="Hồ sơ cá nhân"></x-navbars.navs.auth>

        <div class="container-fluid py-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="material-icons align-middle me-2" style="font-size: 20px;">check_circle</i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-12">
                    <div class="card shadow-lg border-0 mb-4">
                        <div class="card-header bg-gradient-danger pb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 text-white font-weight-bold">
                                    <i class="material-icons align-middle me-2" style="font-size: 24px;">admin_panel_settings</i>
                                    Thông tin quản trị viên
                                </h5>
                                <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-light">
                                    <i class="material-icons align-middle me-1" style="font-size: 18px;">edit</i>
                                    Chỉnh sửa
                                </a>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted text-xs font-weight-bold">Tên đầy đủ</label>
                                        <p class="text-dark font-weight-bold">{{ $user->name ?? $user->ho_ten }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted text-xs font-weight-bold">Tên tài khoản</label>
                                        <p class="text-dark font-weight-bold">{{ $user->username }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted text-xs font-weight-bold">Email</label>
                                        <p class="text-dark font-weight-bold">{{ $user->email }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted text-xs font-weight-bold">Số điện thoại</label>
                                        <p class="text-dark font-weight-bold">{{ $user->sdt ?? 'Chưa cập nhật' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted text-xs font-weight-bold">Ngày sinh</label>
                                        <p class="text-dark font-weight-bold">
                                            {{ $user->ngay_sinh ? $user->ngay_sinh->format('d/m/Y') : 'Chưa cập nhật' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted text-xs font-weight-bold">Vai trò</label>
                                        <p class="text-dark font-weight-bold">
                                            <span class="badge bg-danger">Quản trị viên</span>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label text-muted text-xs font-weight-bold">Địa chỉ</label>
                                        <p class="text-dark font-weight-bold">{{ $user->dia_chi ?? 'Chưa cập nhật' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Thống kê hệ thống -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card shadow-lg border-0 h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="text-muted text-uppercase text-xs mb-2 font-weight-bolder">
                                                Tổng học viên
                                            </h6>
                                            <h3 class="mb-0 text-primary">
                                                {{ App\Models\Student::count() }}
                                            </h3>
                                        </div>
                                        <div class="text-end">
                                            <i class="material-icons text-primary" style="font-size: 40px; opacity: 0.3;">school</i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card shadow-lg border-0 h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="text-muted text-uppercase text-xs mb-2 font-weight-bolder">
                                                Tổng giáo viên
                                            </h6>
                                            <h3 class="mb-0 text-success">
                                                {{ App\Models\Teacher::count() }}
                                            </h3>
                                        </div>
                                        <div class="text-end">
                                            <i class="material-icons text-success" style="font-size: 40px; opacity: 0.3;">person</i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card shadow-lg border-0 h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="text-muted text-uppercase text-xs mb-2 font-weight-bolder">
                                                Tổng lớp học
                                            </h6>
                                            <h3 class="mb-0 text-warning">
                                                {{ App\Models\Classroom::count() }}
                                            </h3>
                                        </div>
                                        <div class="text-end">
                                            <i class="material-icons text-warning" style="font-size: 40px; opacity: 0.3;">class</i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card shadow-lg border-0 h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="text-muted text-uppercase text-xs mb-2 font-weight-bolder">
                                                Tổng môn học
                                            </h6>
                                            <h3 class="mb-0 text-info">
                                                {{ App\Models\Subject::count() }}
                                            </h3>
                                        </div>
                                        <div class="text-end">
                                            <i class="material-icons text-info" style="font-size: 40px; opacity: 0.3;">book</i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Menu quản lý -->
                    <div class="card shadow-lg border-0">
                        <div class="card-header bg-gradient-dark pb-3">
                            <h5 class="mb-0 text-white font-weight-bold">
                                <i class="material-icons align-middle me-2" style="font-size: 24px;">dashboard</i>
                                Quản lý hệ thống
                            </h5>
                        </div>

                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <a href="{{ route('admin') }}" class="btn btn-block btn-light w-100 text-start">
                                        <i class="material-icons align-middle me-2" style="font-size: 20px;">admin_panel_settings</i>
                                        <span>Quản lý Admin</span>
                                    </a>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <a href="{{ route('teacher') }}" class="btn btn-block btn-light w-100 text-start">
                                        <i class="material-icons align-middle me-2" style="font-size: 20px;">person_pin</i>
                                        <span>Quản lý Giáo viên</span>
                                    </a>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <a href="{{ route('student') }}" class="btn btn-block btn-light w-100 text-start">
                                        <i class="material-icons align-middle me-2" style="font-size: 20px;">school</i>
                                        <span>Quản lý Học viên</span>
                                    </a>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <a href="{{ route('class') }}" class="btn btn-block btn-light w-100 text-start">
                                        <i class="material-icons align-middle me-2" style="font-size: 20px;">class</i>
                                        <span>Quản lý Lớp học</span>
                                    </a>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <a href="{{ route('subject') }}" class="btn btn-block btn-light w-100 text-start">
                                        <i class="material-icons align-middle me-2" style="font-size: 20px;">book</i>
                                        <span>Quản lý Môn học</span>
                                    </a>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <a href="{{ route('schedule') }}" class="btn btn-block btn-light w-100 text-start">
                                        <i class="material-icons align-middle me-2" style="font-size: 20px;">calendar_today</i>
                                        <span>Quản lý Lịch học</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</x-layout>
