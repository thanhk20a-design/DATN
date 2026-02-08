<x-layout bodyClass="g-sidenav-show bg-gray-200">
    <x-navbars.sidebar activePage="teaching-schedule"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="Điểm danh và nhập điểm"></x-navbars.navs.auth>

        <div class="container-fluid py-4">
            <!-- Thông tin buổi học -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-lg border-0">
                        <div class="card-header bg-gradient-info pb-3">
                            <h5 class="mb-0 text-white font-weight-bold">
                                <i class="material-icons align-middle me-2" style="font-size: 24px;">info</i>
                                Thông tin buổi học
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <p class="text-muted text-xs font-weight-bold mb-1">Lớp học</p>
                                    <h6 class="font-weight-bold">{{ $schedule->classroom->name }}</h6>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-muted text-xs font-weight-bold mb-1">Môn học</p>
                                    <h6 class="font-weight-bold">{{ $schedule->classroom->subject->name ?? 'N/A' }}</h6>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-muted text-xs font-weight-bold mb-1">Ngày dạy</p>
                                    <h6 class="font-weight-bold">{{ $schedule->schedule_date->format('d/m/Y') }}</h6>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-muted text-xs font-weight-bold mb-1">Thời gian</p>
                                    <h6 class="font-weight-bold">{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Điểm danh -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-lg border-0">
                        <div class="card-header bg-gradient-warning pb-3">
                            <h5 class="mb-0 text-white font-weight-bold">
                                <i class="material-icons align-middle me-2" style="font-size: 24px;">check_circle</i>
                                Điểm danh học viên
                            </h5>
                        </div>

                        <form id="attendanceForm">
                            @csrf

                            <div class="table-responsive">
                                <table class="table align-items-center mb-0 table-hover">
                                    <thead class="bg-gray-200">
                                        <tr>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-4">Học viên</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Có mặt</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Vắng</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Muộn</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Được phép</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Ghi chú</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($students as $student)
                                            @php
                                                $attendance = $attendances->get($student->id);
                                            @endphp
                                            <tr>
                                                <td>
                                                    <div class="d-flex px-2 py-1">
                                                        <div class="d-flex flex-column justify-content-center">
                                                            <h6 class="mb-0 text-xs font-weight-bold">{{ $student->full_name }}</h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <input type="radio" name="attendances[{{ $student->id }}][status]" 
                                                        value="present" class="form-check-input"
                                                        {{ $attendance && $attendance->status === 'present' ? 'checked' : '' }}>
                                                </td>
                                                <td>
                                                    <input type="radio" name="attendances[{{ $student->id }}][status]" 
                                                        value="absent" class="form-check-input"
                                                        {{ $attendance && $attendance->status === 'absent' ? 'checked' : '' }}>
                                                </td>
                                                <td>
                                                    <input type="radio" name="attendances[{{ $student->id }}][status]" 
                                                        value="late" class="form-check-input"
                                                        {{ $attendance && $attendance->status === 'late' ? 'checked' : '' }}>
                                                </td>
                                                <td>
                                                    <input type="radio" name="attendances[{{ $student->id }}][status]" 
                                                        value="excused" class="form-check-input"
                                                        {{ $attendance && $attendance->status === 'excused' ? 'checked' : '' }}>
                                                </td>
                                                <td>
                                                    <input type="text" name="attendances[{{ $student->id }}][notes]" 
                                                        class="form-control form-control-sm" 
                                                        value="{{ $attendance->notes ?? '' }}" 
                                                        placeholder="Ghi chú">
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-4">
                                                    <p class="text-muted mb-0">Không có học viên nào trong lớp</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-warning">
                                    <i class="material-icons align-middle me-1" style="font-size: 18px;">save</i>
                                    Lưu điểm danh
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Nhập điểm -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-lg border-0">
                        <div class="card-header bg-gradient-success pb-3">
                            <h5 class="mb-0 text-white font-weight-bold">
                                <i class="material-icons align-middle me-2" style="font-size: 24px;">assignment</i>
                                Nhập điểm
                            </h5>
                        </div>

                        <form id="gradesForm">
                            @csrf

                            <div class="table-responsive">
                                <table class="table align-items-center mb-0 table-hover">
                                    <thead class="bg-gray-200">
                                        <tr>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-4">Học viên</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Điểm (0-10)</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Ghi chú</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($students as $student)
                                            @php
                                                $grade = $grades->get($student->id);
                                            @endphp
                                            <tr>
                                                <td>
                                                    <div class="d-flex px-2 py-1">
                                                        <div class="d-flex flex-column justify-content-center">
                                                            <h6 class="mb-0 text-xs font-weight-bold">{{ $student->full_name }}</h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <input type="number" name="grades[{{ $student->id }}][score]" 
                                                        class="form-control form-control-sm" 
                                                        min="0" max="10" step="0.5"
                                                        value="{{ $grade->score ?? '' }}" 
                                                        placeholder="Nhập điểm">
                                                </td>
                                                <td>
                                                    <input type="text" name="grades[{{ $student->id }}][notes]" 
                                                        class="form-control form-control-sm" 
                                                        value="{{ $grade->notes ?? '' }}" 
                                                        placeholder="Ghi chú">
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center py-4">
                                                    <p class="text-muted mb-0">Không có học viên nào trong lớp</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-success">
                                    <i class="material-icons align-middle me-1" style="font-size: 18px;">save</i>
                                    Lưu điểm
                                </button>
                                <a href="{{ route('teaching-schedule') }}" class="btn btn-secondary">
                                    <i class="material-icons align-middle me-1" style="font-size: 18px;">arrow_back</i>
                                    Quay lại
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Kết quả điểm danh -->
            <div class="row mt-4 mb-4">
                <div class="col-12">
                    <div class="card shadow-lg border-0">
                        <div class="card-header bg-gradient-primary pb-3">
                            <h5 class="mb-0 text-white font-weight-bold">
                                <i class="material-icons align-middle me-2" style="font-size: 24px;">check_circle_outline</i>
                                Kết quả điểm danh
                            </h5>
                        </div>

                        <div class="table-responsive">
                            <table class="table align-items-center mb-0 table-hover">
                                <thead class="bg-gray-200">
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-4">Học viên</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Trạng thái</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Ghi chú</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($attendanceRecords as $record)
                                        <tr>
                                            <td>
                                                <div class="d-flex px-2 py-1">
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class="mb-0 text-xs font-weight-bold">{{ $record->student->full_name }}</h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @php
                                                    $statusLabel = [
                                                        'present' => 'Có mặt',
                                                        'absent' => 'Vắng',
                                                        'late' => 'Muộn',
                                                        'excused' => 'Được phép'
                                                    ];
                                                    $statusColor = [
                                                        'present' => 'success',
                                                        'absent' => 'danger',
                                                        'late' => 'warning',
                                                        'excused' => 'info'
                                                    ];
                                                @endphp
                                                <span class="badge bg-{{ $statusColor[$record->status] ?? 'secondary' }}">
                                                    {{ $statusLabel[$record->status] ?? $record->status }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-xs">{{ $record->notes ?? '-' }}</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center py-4">
                                                <p class="text-muted mb-0">Chưa có kết quả điểm danh</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kết quả nhập điểm -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-lg border-0">
                        <div class="card-header bg-gradient-dark pb-3">
                            <h5 class="mb-0 text-white font-weight-bold">
                                <i class="material-icons align-middle me-2" style="font-size: 24px;">grade</i>
                                Kết quả nhập điểm
                            </h5>
                        </div>

                        <div class="table-responsive">
                            <table class="table align-items-center mb-0 table-hover">
                                <thead class="bg-gray-200">
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-4">Học viên</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Điểm</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Ghi chú</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($gradeRecords as $record)
                                        <tr>
                                            <td>
                                                <div class="d-flex px-2 py-1">
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class="mb-0 text-xs font-weight-bold">{{ $record->student->full_name }}</h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @php
                                                    $score = $record->score;
                                                    if ($score >= 8) {
                                                        $color = 'success';
                                                    } elseif ($score >= 6) {
                                                        $color = 'warning';
                                                    } else {
                                                        $color = 'danger';
                                                    }
                                                @endphp
                                                <span class="badge bg-{{ $color }}">{{ $record->score }}/10</span>
                                            </td>
                                            <td>
                                                <span class="text-xs">{{ $record->notes ?? '-' }}</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center py-4">
                                                <p class="text-muted mb-0">Chưa có kết quả nhập điểm</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                console.log('DOMContentLoaded - Setting up form handlers');

                // Handle attendance form
                const attendanceForm = document.getElementById('attendanceForm');
                if (attendanceForm) {
                    console.log('Attendance form found');
                    attendanceForm.addEventListener('submit', function(e) {
                        e.preventDefault();
                        handleAttendanceSubmit();
                    });
                } else {
                    console.log('Attendance form NOT found');
                }

                // Handle grades form
                const gradesForm = document.getElementById('gradesForm');
                if (gradesForm) {
                    console.log('Grades form found');
                    gradesForm.addEventListener('submit', function(e) {
                        e.preventDefault();
                        handleGradesSubmit();
                    });
                } else {
                    console.log('Grades form NOT found');
                }
            });

            async function handleAttendanceSubmit() {
                console.log('handleAttendanceSubmit() called');
                const formData = new FormData(document.getElementById('attendanceForm'));
                const attendances = [];

                const studentIds = [
                    @foreach($students as $student)
                        {{ $student->id }},
                    @endforeach
                ];

                studentIds.forEach(id => {
                    const status = formData.get('attendances[' + id + '][status]');
                    const notes = formData.get('attendances[' + id + '][notes]');
                    if (status) {
                        attendances.push({ student_id: id, status: status, notes: notes });
                    }
                });

                console.log('Attendance data:', attendances);

                try {
                    const response = await fetch('{{ route("teaching-schedule.attendance", $schedule->id) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ attendances: attendances })
                    });

                    console.log('Response status:', response.status);
                    const data = await response.json();
                    console.log('Response:', data);

                    if (response.ok) {
                        alert(data.success);
                        location.reload();
                    } else {
                        alert('Lỗi: ' + data.error);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Lỗi: ' + error.message);
                }
            }

            async function handleGradesSubmit() {
                console.log('handleGradesSubmit() called');
                const formData = new FormData(document.getElementById('gradesForm'));
                const grades = [];

                const studentIds = [
                    @foreach($students as $student)
                        {{ $student->id }},
                    @endforeach
                ];

                studentIds.forEach(id => {
                    const score = formData.get('grades[' + id + '][score]');
                    const notes = formData.get('grades[' + id + '][notes]');
                    if (score) {
                        grades.push({ student_id: id, score: parseFloat(score), notes: notes });
                    }
                });

                console.log('Grades data:', grades);

                try {
                    const response = await fetch('{{ route("teaching-schedule.grades", $schedule->id) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ grades: grades })
                    });

                    console.log('Response status:', response.status);
                    const data = await response.json();
                    console.log('Response:', data);

                    if (response.ok) {
                        alert(data.success);
                        location.reload();
                    } else {
                        alert('Lỗi: ' + data.error);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Lỗi: ' + error.message);
                }
            }
        </script>
    @endpush
</x-layout>
