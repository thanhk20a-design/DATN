<div class="row mb-4" id="gradeContent" style="display: none;">
    <!-- Thống kê điểm -->
    <div class="col-12 mb-4">
        <div class="row">
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="text-center">
                            <h6 class="text-secondary mb-2">Tổng số điểm</h6>
                            <h4 id="totalGrades" class="font-weight-bolder">0</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="text-center">
                            <h6 class="text-info mb-2">Điểm trung bình</h6>
                            <h4 id="averageScore" class="font-weight-bolder text-info">0</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="text-center">
                            <h6 class="text-success mb-2">Điểm cao nhất</h6>
                            <h4 id="highestScore" class="font-weight-bolder text-success">0</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="text-center">
                            <h6 class="text-danger mb-2">Điểm thấp nhất</h6>
                            <h4 id="lowestScore" class="font-weight-bolder text-danger">0</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Biểu đồ phân bố điểm -->
    <div class="col-12 col-lg-6 mb-4">
        <div class="card">
            <div class="card-header pb-0">
                <h6>Phân bố điểm - Thang 0-10 (30 ngày gần đây)</h6>
            </div>
            <div class="card-body p-3">
                <canvas id="gradeDistributionChart" style="height: 300px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Biểu đồ tiến bộ điểm -->
    <div class="col-12 col-lg-6 mb-4">
        <div class="card">
            <div class="card-header pb-0">
                <h6>Tiến bộ điểm (30 ngày gần đây)</h6>
            </div>
            <div class="card-body p-3">
                <canvas id="gradeProgressChart" style="height: 300px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Chi tiết điểm số -->
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <h6>Chi tiết điểm số</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive">
                    <table class="table table-flush mb-0" id="gradeTable">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Ngày</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Lớp</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Giáo viên</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Điểm</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Ghi chú</th>
                            </tr>
                        </thead>
                        <tbody id="gradeTableBody">
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Vui lòng chọn học viên để xem thông tin</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row" id="gradePlaceholder" style="display: block;">
    <div class="col-12">
        <div class="alert alert-info" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            Vui lòng chọn một học viên để xem báo cáo điểm số
        </div>
    </div>
</div>
