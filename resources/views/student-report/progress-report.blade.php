<div class="row mb-4" id="progressContent" style="display: none;">
    <!-- Tóm tắt tiến bộ -->
    <div class="col-12 mb-4">
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="text-center">
                            <h6 class="text-secondary mb-2">Xu hướng chung</h6>
                            <h4 id="overallTrend" class="font-weight-bolder">
                                <i class="fas fa-arrows-alt-h text-muted"></i>
                            </h4>
                            <p id="trendDescription" class="text-muted text-sm mt-2">Đang phân tích...</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="text-center">
                            <h6 class="text-secondary mb-2">Điểm trung bình (60 ngày)</h6>
                            <h4 id="progressAverage" class="font-weight-bolder text-info">0</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="text-center">
                            <h6 class="text-secondary mb-2">Chuyên cần (60 ngày)</h6>
                            <h4 id="progressAttendance" class="font-weight-bolder text-success">0%</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Biểu đồ tiến bộ học tập -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header pb-0">
                <h6>Biểu đồ tiến bộ - Điểm số theo tuần (Thang 0-10, 60 ngày gần đây)</h6>
            </div>
            <div class="card-body p-3">
                <canvas id="progressGradeChart" style="height: 350px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Biểu đồ chuyên cần -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header pb-0">
                <h6>Biểu đồ chuyên cần - Tỉ lệ có mặt theo tuần (60 ngày gần đây)</h6>
            </div>
            <div class="card-body p-3">
                <canvas id="progressAttendanceChart" style="height: 300px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Phân tích xu hướng -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header pb-0">
                <h6>Phân tích chi tiết</h6>
            </div>
            <div class="card-body p-3" id="progressAnalysis">
                <p class="text-muted">Đang tải...</p>
            </div>
        </div>
    </div>

    <!-- Hướng dẫn đánh giá -->
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <h6>Hướng dẫn đọc biểu đồ</h6>
            </div>
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-secondary mb-3"><i class="fas fa-arrow-up text-success me-2"></i>Tiến bộ</h6>
                        <p class="text-sm text-muted">
                            Học viên đang từng bước cải thiện điểm số hoặc chuyên cần. 
                            Điểm (theo thang 0-10) / chuyên cần tăng so với các tuần trước đó.
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-secondary mb-3"><i class="fas fa-arrow-down text-danger me-2"></i>Tụt lùi</h6>
                        <p class="text-sm text-muted">
                            Học viên cần chú ý, điểm số hoặc chuyên cần đang giảm. 
                            Cần can thiệp và hỗ trợ sớm.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row" id="progressPlaceholder" style="display: block;">
    <div class="col-12">
        <div class="alert alert-info" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            Vui lòng chọn một học viên để xem biểu đồ tiến bộ
        </div>
    </div>
</div>
