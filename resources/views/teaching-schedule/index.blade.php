<x-layout bodyClass="g-sidenav-show bg-gray-200">
    <x-navbars.sidebar activePage="teaching-schedule"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="Lịch dạy"></x-navbars.navs.auth>

        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-12">
                    @if($schedules->count() > 0)
                        {{-- Accordion theo lớp --}}
                        <div class="accordion" id="schedulesAccordion">
                            @php
                                // Group schedules by classroom
                                $schedulesByClass = [];
                                foreach ($schedules as $schedule) {
                                    $classId = $schedule->classroom->id;
                                    if (!isset($schedulesByClass[$classId])) {
                                        $schedulesByClass[$classId] = [
                                            'classroom' => $schedule->classroom,
                                            'schedules' => []
                                        ];
                                    }
                                    $schedulesByClass[$classId]['schedules'][] = $schedule;
                                }
                            @endphp

                            @foreach($schedulesByClass as $classId => $classData)
                                <div class="card shadow-lg border-0 mb-3">
                                    <div class="card-header bg-gradient-primary cursor-pointer" id="heading{{ $classId }}" data-bs-toggle="collapse" data-bs-target="#collapse{{ $classId }}" aria-expanded="true" aria-controls="collapse{{ $classId }}" style="cursor: pointer;">
                                        <h6 class="mb-0 text-white font-weight-bold d-flex align-items-center justify-content-between">
                                            <span>
                                                <i class="material-icons align-middle me-2" style="font-size: 20px;">class</i>
                                                {{ $classData['classroom']->name }}
                                                <span class="badge bg-white text-primary ms-2">{{ count($classData['schedules']) }} buổi</span>
                                            </span>
                                            <i class="material-icons align-middle" style="font-size: 20px;">expand_more</i>
                                        </h6>
                                    </div>

                                    <div id="collapse{{ $classId }}" class="collapse show" aria-labelledby="heading{{ $classId }}" data-bs-parent="#schedulesAccordion">
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table align-items-center mb-0 table-hover">
                                                    <thead class="bg-gray-100">
                                                        <tr>
                                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-4">Môn học</th>
                                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Ngày dạy</th>
                                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Thời gian</th>
                                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Phòng</th>
                                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Hành động</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($classData['schedules'] as $schedule)
                                                            <tr>
                                                                <td>
                                                                    <p class="text-xs font-weight-bold mb-0">{{ $schedule->classroom->subject->name ?? 'N/A' }}</p>
                                                                </td>
                                                                <td class="text-center">
                                                                    <p class="text-xs font-weight-bold mb-0">
                                                                        {{ $schedule->schedule_date->format('d/m/Y') }}
                                                                    </p>
                                                                </td>
                                                                <td class="text-center">
                                                                    <p class="text-xs font-weight-bold mb-0">
                                                                        {{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}
                                                                    </p>
                                                                </td>
                                                                <td class="text-center">
                                                                    <p class="text-xs font-weight-bold mb-0">{{ $schedule->room ?? 'Chưa xác định' }}</p>
                                                                </td>
                                                                <td>
                                                                    <a href="{{ route('teaching-schedule.show', $schedule->id) }}" class="btn btn-sm btn-primary">
                                                                        <i class="material-icons align-middle" style="font-size: 16px;">edit_note</i>
                                                                        Điểm danh & Nhập điểm
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="card shadow-lg border-0">
                            <div class="card-header bg-gradient-warning pb-3">
                                <h5 class="mb-0 text-white font-weight-bold">
                                    <i class="material-icons align-middle me-2" style="font-size: 24px;">event_note</i>
                                    Lịch dạy của tôi
                                </h5>
                            </div>
                            <div class="card-body text-center py-5">
                                <p class="text-muted mb-0">
                                    <i class="material-icons align-middle" style="font-size: 48px; opacity: 0.5;">inbox</i>
                                </p>
                                <p class="text-muted mt-3">Bạn chưa có lịch dạy</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </main>
</x-layout>
