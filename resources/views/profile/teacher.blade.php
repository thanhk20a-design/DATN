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
                        <div class="card-header bg-gradient-warning pb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 text-white font-weight-bold">
                                    <i class="material-icons align-middle me-2" style="font-size: 24px;">account_circle</i>
                                    Thông tin cá nhân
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
                                        <p class="text-dark font-weight-bold">{{ $user->name ?? $teacher->full_name }}</p>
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
                                        <p class="text-dark font-weight-bold">{{ $teacher->email ?? $user->email }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted text-xs font-weight-bold">Số điện thoại</label>
                                        <p class="text-dark font-weight-bold">{{ $teacher->phone ?? $user->sdt ?? 'Chưa cập nhật' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted text-xs font-weight-bold">Ngày sinh</label>
                                        <p class="text-dark font-weight-bold">
                                            {{ $teacher->date_of_birth ? $teacher->date_of_birth->format('d/m/Y') : 'Chưa cập nhật' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted text-xs font-weight-bold">Giới tính</label>
                                        <p class="text-dark font-weight-bold">
                                            @if($teacher->gender)
                                                @if($teacher->gender === 'male')
                                                    <span class="badge bg-info">Nam</span>
                                                @elseif($teacher->gender === 'female')
                                                    <span class="badge bg-danger">Nữ</span>
                                                @else
                                                    {{ $teacher->gender }}
                                                @endif
                                            @else
                                                <span class="text-muted">Chưa cập nhật</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label text-muted text-xs font-weight-bold">Địa chỉ</label>
                                        <p class="text-dark font-weight-bold">{{ $teacher->address ?? 'Chưa cập nhật' }}</p>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <h6 class="text-muted text-uppercase text-xs font-weight-bolder mb-3">Thông tin chuyên môn</h6>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted text-xs font-weight-bold">Bằng cấp</label>
                                        <p class="text-dark font-weight-bold">{{ $teacher->qualification ?? 'Chưa cập nhật' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted text-xs font-weight-bold">Kinh nghiệm</label>
                                        <p class="text-dark font-weight-bold">{{ $teacher->experience ?? 'Chưa cập nhật' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted text-xs font-weight-bold">Trạng thái</label>
                                <p class="text-dark font-weight-bold">
                                    @if($teacher->status === 'active')
                                        <span class="badge bg-success">Hoạt động</span>
                                    @else
                                        <span class="badge bg-secondary">Không hoạt động</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Môn dạy -->
                    @if($teacher->subjects->count() > 0)
                        <div class="card shadow-lg border-0 mb-4">
                            <div class="card-header bg-gradient-success pb-3">
                                <h5 class="mb-0 text-white font-weight-bold">
                                    <i class="material-icons align-middle me-2" style="font-size: 24px;">book</i>
                                    Môn học dạy
                                </h5>
                            </div>

                            <div class="card-body">
                                <div class="row">
                                    @foreach($teacher->subjects as $subject)
                                        <div class="col-md-4 mb-3">
                                            <div class="card h-100 border-left border-3 border-success">
                                                <div class="card-body">
                                                    <h6 class="font-weight-bold">{{ $subject->name }}</h6>
                                                    <p class="text-muted text-xs mb-0">{{ $subject->description ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Lớp dạy -->
                    <div class="card shadow-lg border-0">
                        <div class="card-header bg-gradient-info pb-3">
                            <h5 class="mb-0 text-white font-weight-bold">
                                <i class="material-icons align-middle me-2" style="font-size: 24px;">class</i>
                                Lớp dạy
                            </h5>
                        </div>

                        <div class="card-body">
                            @if($teacher->classes->count() > 0)
                                <div class="row">
                                    @foreach($teacher->classes as $class)
                                        <div class="col-md-6 mb-3">
                                            <div class="card h-100 border-left border-3 border-info">
                                                <div class="card-body">
                                                    <h6 class="font-weight-bold mb-2">{{ $class->name }}</h6>
                                                    <p class="text-muted text-xs mb-2">
                                                        <i class="material-icons align-middle" style="font-size: 14px;">book</i>
                                                        {{ $class->subject->name ?? 'N/A' }}
                                                    </p>
                                                    <p class="text-muted text-xs">
                                                        <i class="material-icons align-middle" style="font-size: 14px;">group</i>
                                                        {{ $class->students()->count() }} học viên
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="alert alert-info mb-0">
                                    <i class="material-icons align-middle me-2" style="font-size: 20px;">info</i>
                                    Bạn chưa được phân công dạy lớp nào
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</x-layout>
