<x-layout bodyClass="g-sidenav-show  bg-gray-200">
    <x-navbars.sidebar activePage='tuition-fee'></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-navbars.navs.auth titlePage="Quản lý học phí"></x-navbars.navs.auth>
        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header pb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6>Danh sách học phí</h6>
                            </div>
                        </div>
                        <div class="card-body px-0 pt-0 pb-2">
                            @if ($schedules->isEmpty())
                                <div class="alert alert-info m-4" role="alert">
                                    Không có lịch học nào với học phí.
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-flush mb-0">
                                        <thead class="thead-light">
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Lớp học</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Ngày bắt đầu</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Số buổi</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Học phí/buổi (VNĐ)</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tổng học phí (VNĐ)</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Thời gian</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Thao tác</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($schedules as $schedule)
                                                @if ($schedule->tuition_fee && $schedule->num_sessions)
                                                    <tr>
                                                        <td>
                                                            <p class="text-xs font-weight-bold mb-0">{{ $schedule->classroom->name ?? 'N/A' }}</p>
                                                        </td>
                                                        <td>
                                                            <p class="text-xs font-weight-bold mb-0">{{ $schedule->schedule_date->format('d/m/Y') }}</p>
                                                        </td>
                                                        <td>
                                                            <p class="text-xs font-weight-bold mb-0">{{ $schedule->num_sessions }} buổi</p>
                                                        </td>
                                                        <td>
                                                            <p class="text-xs font-weight-bold mb-0">{{ number_format($schedule->tuition_fee, 0, ',', '.') }}</p>
                                                        </td>
                                                        <td>
                                                            <p class="text-xs font-weight-bold mb-0">{{ number_format($schedule->tuition_fee * $schedule->num_sessions, 0, ',', '.') }}</p>
                                                        </td>
                                                        <td>
                                                            <p class="text-xs font-weight-bold mb-0">{{ $schedule->start_time }} - {{ $schedule->end_time }}</p>
                                                        </td>
                                                        <td class="align-middle">
                                                            <a href="{{ route('schedule.edit', $schedule) }}" class="btn btn-sm btn-info" title="Chỉnh sửa">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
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

            <!-- Tóm tắt tổng học phí -->
            @if ($schedules->isNotEmpty())
                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="mb-3">Tóm tắt tổng học phí</h6>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Số lịch học với học phí:</span>
                                    <strong>{{ $schedules->filter(fn($s) => $s->tuition_fee && $s->num_sessions)->count() }}</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Tổng học phí (VNĐ):</span>
                                    <strong>{{ number_format($schedules->filter(fn($s) => $s->tuition_fee && $s->num_sessions)->sum(fn($s) => $s->tuition_fee * $s->num_sessions), 0, ',', '.') }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </main>
</x-layout>