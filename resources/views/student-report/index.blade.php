<x-layout bodyClass="g-sidenav-show  bg-gray-200">
    <x-navbars.sidebar activePage='student-report'></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-navbars.navs.auth titlePage="Báo cáo học viên"></x-navbars.navs.auth>
        <div class="container-fluid py-4">
            <!-- Chọn lớp và học viên -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body p-3">
                            <div class="row align-items-end">
                                <div class="col-md-3">
                                    <label for="classSelect" class="form-label">Chọn lớp:</label>
                                    <select id="classSelect" class="form-control" onchange="onClassChange()">
                                        <option value="">-- Chọn lớp --</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="studentSelect" class="form-label">Chọn học viên:</label>
                                    <select id="studentSelect" class="form-control" onchange="onStudentChange()">
                                        <option value="">-- Chọn học viên --</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button class="btn btn-sm btn-info" id="viewClassSummaryBtn" style="display:none;" onclick="viewClassSummary()">
                                        <i class="fas fa-list me-1"></i>Xem tóm tắt lớp
                                    </button>
                                </div>
                                <div class="col-md-2">
                                    <button class="btn btn-sm btn-primary" id="exportReportBtn" style="display:none;" onclick="exportReport()">
                                        <i class="fas fa-download me-1"></i>Tải báo cáo
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hiển thị thông tin học viên -->
            <div class="row mb-4" id="studentInfoRow" style="display:none;">
                <div class="col-12">
                    <div class="card border-0 bg-light">
                        <div class="card-body p-3">
                            <h6 class="text-uppercase text-muted text-xs font-weight-bolder mb-3">Thông tin học viên</h6>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-2">
                                        <p class="text-muted text-xs mb-1">Tên học viên</p>
                                        <p class="text-dark font-weight-bold mb-0" id="studentNameDisplay">-</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-2">
                                        <p class="text-muted text-xs mb-1">Lớp</p>
                                        <p class="text-dark font-weight-bold mb-0" id="classNameDisplay">-</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-2">
                                        <p class="text-muted text-xs mb-1">Tên phụ huynh</p>
                                        <p class="text-dark font-weight-bold mb-0" id="parentNameDisplay">-</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-2">
                                        <p class="text-muted text-xs mb-1">SĐT phụ huynh</p>
                                        <p class="text-dark font-weight-bold mb-0" id="parentPhoneDisplay">-</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tóm tắt toàn diện học viên -->
            <div class="row mb-4" id="summaryRow" style="display:none;">
                <div class="col-12">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="card">
                                <div class="card-body p-3">
                                    <h6 class="text-secondary mb-2">Điểm trung bình</h6>
                                    <h4 id="summaryAvgGrade" class="font-weight-bolder text-primary">0</h4>
                                    <p class="text-xs text-muted mb-0" id="summaryGradeStatus">-</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card">
                                <div class="card-body p-3">
                                    <h6 class="text-secondary mb-2">Chuyên cần</h6>
                                    <h4 id="summaryAttendance" class="font-weight-bolder text-success">0%</h4>
                                    <p class="text-xs text-muted mb-0" id="summaryAttendanceStatus">-</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card">
                                <div class="card-body p-3">
                                    <h6 class="text-secondary mb-2">Xu hướng</h6>
                                    <h4 id="summaryTrend" class="font-weight-bolder">
                                        <i class="fas fa-arrows-alt-h text-muted"></i>
                                    </h4>
                                    <p class="text-xs text-muted mb-0" id="summaryTrendStatus">Ổn định</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card">
                                <div class="card-body p-3">
                                    <h6 class="text-secondary mb-2">Đánh giá chung</h6>
                                    <h6 id="summaryStatus" class="font-weight-bolder text-warning">
                                        Cân nhắc
                                    </h6>
                                    <p class="text-xs text-muted mb-0">Dựa trên dữ liệu gần đây</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab Navigation -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body p-2">
                            <ul class="nav nav-tabs" id="reportTabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="attendance-tab" data-bs-toggle="tab" href="#attendance-content" role="tab">
                                        <i class="fas fa-check-circle me-2"></i>Báo cáo chuyên cần
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="grades-tab" data-bs-toggle="tab" href="#grades-content" role="tab">
                                        <i class="fas fa-star me-2"></i>Báo cáo điểm số
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="progress-tab" data-bs-toggle="tab" href="#progress-content" role="tab">
                                        <i class="fas fa-chart-line me-2"></i>Tiến bộ học tập
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="recommendations-tab" data-bs-toggle="tab" href="#recommendations-content" role="tab">
                                        <i class="fas fa-lightbulb me-2"></i>Khuyến cáo
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab Content -->
            <div class="tab-content" id="reportTabsContent">
                <!-- Báo cáo chuyên cần -->
                <div class="tab-pane fade show active" id="attendance-content" role="tabpanel">
                    @include('student-report.attendance-report')
                </div>

                <!-- Báo cáo điểm số -->
                <div class="tab-pane fade" id="grades-content" role="tabpanel">
                    @include('student-report.grade-report')
                </div>

                <!-- Tiến bộ học tập -->
                <div class="tab-pane fade" id="progress-content" role="tabpanel">
                    @include('student-report.progress-report')
                </div>

                <!-- Khuyến cáo -->
                <div class="tab-pane fade" id="recommendations-content" role="tabpanel">
                    @include('student-report.recommendations')
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @include('student-report.report-scripts')
</x-layout>