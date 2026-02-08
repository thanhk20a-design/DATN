<x-layout bodyClass="g-sidenav-show bg-gray-200">
    <x-navbars.sidebar activePage='dashboard'></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="Lớp học của tôi"></x-navbars.navs.auth>

        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-12">
                    <div class="card my-4">
                        <div class="card-header pb-0">
                            <h6>Danh sách lớp học</h6>
                        </div>
                        <div class="card-body">
                            @if ($classrooms->isEmpty())
                                <div class="alert alert-info" role="alert">
                                    Bạn chưa được gán vào lớp học nào. Vui lòng liên hệ với quản lý viên.
                                </div>
                            @else
                                <div class="row">
                                    @foreach ($classrooms as $classroom)
                                        <div class="col-md-6 col-lg-4 mb-4">
                                            <div class="card h-100 shadow-sm">
                                                <div class="card-header bg-gradient-primary">
                                                    <h6 class="text-white mb-0">{{ $classroom->name }}</h6>
                                                </div>
                                                <div class="card-body">
                                                    <p class="text-sm">
                                                        <strong>Môn học:</strong> {{ $classroom->subject->name ?? '-' }}
                                                    </p>
                                                    <p class="text-sm">
                                                        <strong>Số buổi học:</strong> 
                                                        <span class="badge bg-gradient-info">
                                                            {{ $classroom->number_of_sessions ?? 'Chưa xác định' }}
                                                        </span>
                                                    </p>
                                                    <p class="text-sm">
                                                        <strong>Giáo viên:</strong><br>
                                                        @if ($classroom->teachers->isNotEmpty())
                                                            @foreach ($classroom->teachers as $teacher)
                                                                <span class="badge bg-gradient-secondary">{{ $teacher->full_name }}</span>
                                                            @endforeach
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </p>
                                                    @if ($classroom->tuition_fee)
                                                        <p class="text-sm">
                                                            <strong>Học phí:</strong> 
                                                            <span class="text-danger font-weight-bold">
                                                                @php
                                                                    $tuitionPerSession = $classroom->tuition_fee;
                                                                    $totalSessions = $classroom->number_of_sessions ?? 1;
                                                                    $totalTuition = $tuitionPerSession * $totalSessions;
                                                                @endphp
                                                                {{ number_format($tuitionPerSession, 0, ',', '.') }} VNĐ/buổi
                                                            </span>
                                                        </p>
                                                        <p class="text-sm">
                                                            <strong>Tổng học phí:</strong> 
                                                            <span class="badge bg-gradient-danger">
                                                                {{ number_format($totalTuition, 0, ',', '.') }} VNĐ
                                                            </span>
                                                            ({{ $totalSessions }} buổi)
                                                        </p>
                                                        <p class="text-sm">
                                                            <strong>Trạng thái:</strong>
                                                            @php
                                                                $studentTuition = null;
                                                                if (auth()->user()) {
                                                                    // Load lại student từ database để lấy bản ghi thanh toán mới nhất
                                                                    $currentStudent = \App\Models\Student::where('user_id', auth()->user()->id)->first();
                                                                    if ($currentStudent) {
                                                                        $studentTuition = $currentStudent->tuitions()
                                                                            ->where('class_id', $classroom->id)
                                                                            ->where('status', 'paid')
                                                                            ->first();
                                                                    }
                                                                }
                                                            @endphp
                                                            @if ($studentTuition)
                                                                <span class="badge bg-gradient-success">Đã thanh toán</span>
                                                                <small class="d-block text-muted mt-1">Ngày thanh toán: {{ $studentTuition->paid_at->format('d/m/Y') }}</small>
                                                            @else
                                                                <span class="badge bg-gradient-danger">Chưa thanh toán</span>
                                                            @endif
                                                        </p>
                                                    @else
                                                        <p class="text-sm">
                                                            <strong>Học phí:</strong>
                                                            <span class="badge bg-gradient-secondary">Chưa có</span>
                                                        </p>
                                                    @endif
                                                </div>
                                                <div class="card-footer">
                                                    @if ($classroom->tuition_fee)
                                                        @php
                                                            // Load lại student từ database để lấy bản ghi thanh toán mới nhất
                                                            $studentTuition = null;
                                                            if (auth()->user()) {
                                                                $currentStudent = \App\Models\Student::where('user_id', auth()->user()->id)->first();
                                                                if ($currentStudent) {
                                                                    $studentTuition = $currentStudent->tuitions()
                                                                        ->where('class_id', $classroom->id)
                                                                        ->where('status', 'paid')
                                                                        ->first();
                                                                }
                                                            }
                                                        @endphp
                                                        @if ($studentTuition)
                                                            <!-- Đã thanh toán -->
                                                            <button type="button" class="btn btn-sm btn-gradient-success w-100" disabled>
                                                                <i class="material-icons text-sm">check_circle</i> Đã thanh toán
                                                            </button>
                                                        @else
                                                            <!-- Chưa thanh toán - hiển thị nút thanh toán -->
                                                            <button type="button" class="btn btn-sm btn-gradient-danger w-100" data-bs-toggle="modal" data-bs-target="#paymentModal" onclick="openPaymentModal({{ $classroom->id }}, '{{ $classroom->name }}', {{ $classroom->tuition_fee * ($classroom->number_of_sessions ?? 1) }})">
                                                                <i class="material-icons text-sm">payment</i> Thanh toán học phí
                                                            </button>
                                                        @endif
                                                    @else
                                                        <button type="button" class="btn btn-sm btn-gradient-secondary w-100" disabled>
                                                            Chưa có học phí
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Thanh toán học phí (Hình thức) -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-gradient-danger text-white">
                    <h5 class="modal-title" id="paymentModalLabel">
                        <i class="material-icons align-middle me-2" style="font-size: 20px;">payment</i>
                        Xác nhận thanh toán học phí
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="paymentForm" method="POST" action="{{ route('tuition.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-info" role="alert">
                            <i class="material-icons align-middle" style="font-size: 18px;">info</i>
                            <strong>Xác nhận thanh toán:</strong> Nhấp nút "Thanh toán" bên dưới để hoàn tất thanh toán học phí
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Lớp học</label>
                            <input type="text" class="form-control" id="classNameDisplay" readonly>
                            <input type="hidden" name="class_id" id="classId">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tổng học phí</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="amountDisplay" readonly>
                                <span class="input-group-text">VNĐ</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-gradient-danger">
                            <i class="material-icons text-sm align-middle me-1">check_circle</i>
                            Thanh toán
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('js')
    <script>
        function openPaymentModal(classId, className, amount) {
            document.getElementById('classId').value = classId;
            document.getElementById('classNameDisplay').value = className;
            document.getElementById('amountDisplay').value = new Intl.NumberFormat('vi-VN').format(amount);
        }
    </script>
    @endpush
</x-layout>
