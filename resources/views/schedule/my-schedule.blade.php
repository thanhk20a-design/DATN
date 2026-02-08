<x-layout bodyClass="g-sidenav-show bg-gray-200">
    <x-navbars.sidebar activePage="schedule"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="Lịch học của lớp"></x-navbars.navs.auth>

        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-12">
                    <div class="card my-4 shadow-lg border-0">
                        <div class="card-header bg-gradient-info pb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="mb-0 text-white font-weight-bold">
                                        <i class="material-icons me-2" style="font-size: 28px;">schedule</i>
                                        Lịch học của lớp
                                    </h4>
                                    @if(auth()->user()->role === 'hoc_vien')
                                        <p class="text-white-50 mb-0 mt-2 small">
                                            <strong>Xem lịch học của lớp bạn</strong>
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="card-body px-4 py-4">
                            @if ($schedules->isEmpty())
                                <div class="alert alert-info alert-dismissible fade show" role="alert">
                                    <i class="material-icons align-middle me-2" style="font-size: 20px;">info</i>
                                    <strong>Chưa có lịch học</strong> - Lớp của bạn chưa có lịch học nào được tạo.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover align-items-center mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Ngày học</th>
                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Lớp</th>
                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Giờ bắt đầu</th>
                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Giờ kết thúc</th>
                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Phòng</th>
                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Ghi chú</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($schedules as $schedule)
                                                <tr>
                                                    <td>
                                                        <span class="text-sm font-weight-bold">{{ $schedule->schedule_date->format('d/m/Y') }}</span>
                                                    </td>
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
        </div>
    </main>

</x-layout>
