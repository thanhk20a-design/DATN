<x-layout bodyClass="g-sidenav-show bg-gray-200">

    <x-navbars.sidebar activePage="schedule"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="Lịch học"></x-navbars.navs.auth>

        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-12">
                    <div class="card my-4 shadow-lg border-0">
                        <div class="card-header bg-gradient-primary pb-3">
                            <h4 class="mb-0 text-white font-weight-bold">
                                <i class="material-icons me-2" style="font-size: 28px;">school</i>
                                Lịch học của bạn
                            </h4>
                        </div>
                        <div class="card-body px-4 py-4">
                            @if($schedules->isEmpty())
                                <div class="alert alert-info alert-dismissible fade show" role="alert">
                                    <i class="material-icons align-middle me-2" style="font-size: 20px;">info</i>
                                    <strong>Không có lịch học</strong> - Bạn chưa được đăng ký lớp nào.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover align-items-center mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Ngày</th>
                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Lớp học</th>
                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Giờ bắt đầu</th>
                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Giờ kết thúc</th>
                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Phòng</th>
                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Ghi chú</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($schedules as $sch)
                                                <tr>
                                                    <td class="ps-3"><span class="text-xs font-weight-bold">{{ $sch->schedule_date->format('d/m/Y') }}</span></td>
                                                    <td><span class="text-sm font-weight-bold">{{ $sch->classroom ? $sch->classroom->name : '-' }}</span></td>
                                                    <td><span class="text-sm font-weight-bold">{{ \Carbon\Carbon::parse($sch->start_time)->format('H:i') }}</span></td>
                                                    <td><span class="text-sm">{{ \Carbon\Carbon::parse($sch->end_time)->format('H:i') }}</span></td>
                                                    <td><span class="badge bg-info">{{ $sch->room ?? '-' }}</span></td>
                                                    <td class="pe-3"><span class="text-xs">{{ Str::limit($sch->notes ?? '-', 40) }}</span></td>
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
