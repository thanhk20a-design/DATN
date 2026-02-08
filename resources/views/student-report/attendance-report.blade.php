<div class="row mb-4" id="attendanceContent" style="display: none;">
    <!-- Thống kê chuyên cần -->
    <div class="col-12 mb-4">
        <div class="row">
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="text-center">
                            <h6 class="text-secondary mb-2">Tổng số buổi học</h6>
                            <h4 id="totalSessions" class="font-weight-bolder">0</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="text-center">
                            <h6 class="text-success mb-2">Có mặt</h6>
                            <h4 id="presentCount" class="font-weight-bolder text-success">0</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="text-center">
                            <h6 class="text-danger mb-2">Vắng mặt</h6>
                            <h4 id="absentCount" class="font-weight-bolder text-danger">0</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="text-center">
                            <h6 class="text-warning mb-2">Tỉ lệ chuyên cần</h6>
                            <h4 id="attendanceRate" class="font-weight-bolder text-warning">0%</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Biểu đồ chuyên cần theo tháng -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header pb-0">
                <h6>Tỉ lệ chuyên cần theo tháng</h6>
            </div>
            <div class="card-body p-3">
                <canvas id="attendanceChart" style="height: 300px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Chi tiết chuyên cần -->
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <h6>Chi tiết điểm danh</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive">
                    <table class="table table-flush mb-0" id="attendanceTable">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Ngày</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Lớp</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Trạng thái</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Ghi chú</th>
                            </tr>
                        </thead>
                        <tbody id="attendanceTableBody">
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Vui lòng chọn học viên để xem thông tin</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row" id="attendancePlaceholder" style="display: block;">
    <div class="col-12">
        <div class="alert alert-info" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            Vui lòng chọn một học viên để xem báo cáo chuyên cần
        </div>
    </div>
</div>
