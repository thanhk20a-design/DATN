<x-layout bodyClass="g-sidenav-show bg-gray-200">
    <x-navbars.sidebar activePage='dashboard'></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="Dashboard - Giáo viên"></x-navbars.navs.auth>

        <div class="container-fluid py-4">
            <!-- Thống kê -->
            <div class="row mb-4">
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card shadow-lg">
                        <div class="card-header pb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">Lớp dạy</h6>
                                <i class="material-icons text-lg text-primary">school</i>
                            </div>
                        </div>
                        <div class="card-body">
                            <h3 class="text-primary font-weight-bold">{{ $totalClasses }}</h3>
                            <p class="text-xs text-secondary">Tổng số lớp</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card shadow-lg">
                        <div class="card-header pb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">Lịch dạy</h6>
                                <i class="material-icons text-lg text-info">schedule</i>
                            </div>
                        </div>
                        <div class="card-body">
                            <h3 class="text-info font-weight-bold">{{ $totalSchedules }}</h3>
                            <p class="text-xs text-secondary">Tổng số lịch</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card shadow-lg">
                        <div class="card-header pb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">Hôm nay</h6>
                                <i class="material-icons text-lg text-success">today</i>
                            </div>
                        </div>
                        <div class="card-body">
                            <h3 class="text-success font-weight-bold">{{ $todaySchedules->count() }}</h3>
                            <p class="text-xs text-secondary">{{ $today->format('d/m/Y') }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card shadow-lg">
                        <div class="card-header pb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">Giáo viên</h6>
                                <i class="material-icons text-lg text-warning">person</i>
                            </div>
                        </div>
                        <div class="card-body">
                            <h3 class="text-warning font-weight-bold">{{ $teacher->full_name }}</h3>
                            <p class="text-xs text-secondary">Thông tin giáo viên</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lịch dạy hôm nay -->
            <div class="row">
                <div class="col-12">
                    <div class="card my-4 shadow-lg border-0">
                        <div class="card-header bg-gradient-info pb-3">
                            <div class="d-flex align-items-center">
                                <i class="material-icons me-2" style="font-size: 28px;">event_note</i>
                                <h4 class="mb-0 text-white font-weight-bold">Lịch dạy hôm nay</h4>
                            </div>
                        </div>
                        <div class="card-body px-4 py-4">
                            @if($todaySchedules->isEmpty())
                                <div class="alert alert-info alert-dismissible fade show" role="alert">
                                    <i class="material-icons align-middle me-2" style="font-size: 20px;">info</i>
                                    <strong>Không có lịch dạy hôm nay</strong> - Bạn có ngày nghỉ hôm nay.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover align-items-center mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Lớp học</th>
                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Giờ bắt đầu</th>
                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Giờ kết thúc</th>
                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Phòng</th>
                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Ghi chú</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($todaySchedules as $schedule)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex px-2">
                                                            <div class="my-auto">
                                                                <h6 class="mb-0 text-sm font-weight-bold">{{ $schedule->classroom->name ?? '-' }}</h6>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="text-sm font-weight-bold">{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-sm">{{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-info">{{ $schedule->room ?? '-' }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-xs">{{ Str::limit($schedule->notes ?? '-', 40) }}</span>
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

            <!-- Thông tin thêm -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card shadow-lg">
                        <div class="card-header bg-gradient-primary pb-3">
                            <h6 class="text-white mb-0">
                                <i class="material-icons me-2">person</i>Thông tin giáo viên
                            </h6>
                        </div>
                        <div class="card-body">
                            <p class="text-sm mb-2">
                                <strong>Tên:</strong> {{ $teacher->full_name }}
                            </p>
                            <p class="text-sm mb-2">
                                <strong>Email:</strong> {{ $teacher->user->email ?? '-' }}
                            </p>
                            <p class="text-sm mb-2">
                                <strong>Điện thoại:</strong> {{ $teacher->phone ?? 'Chưa cập nhật' }}
                            </p>
                            <p class="text-sm mb-0">
                                <strong>Địa chỉ:</strong> {{ $teacher->address ?? 'Chưa cập nhật' }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-lg">
                        <div class="card-header bg-gradient-success pb-3">
                            <h6 class="text-white mb-0">
                                <i class="material-icons me-2">menu</i>Menu nhanh
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('teaching-schedule') }}" class="btn btn-gradient-info btn-sm">
                                    <i class="material-icons me-2">schedule</i>Xem lịch dạy
                                </a>
                                <a href="{{ route('attendance') }}" class="btn btn-gradient-warning btn-sm">
                                    <i class="material-icons me-2">done_all</i>Điểm danh
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

</x-layout>
