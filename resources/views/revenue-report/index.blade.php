<x-layout bodyClass="g-sidenav-show  bg-gray-200">
    <x-navbars.sidebar activePage='revenue-report'></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-navbars.navs.auth titlePage="Báo cáo doanh thu"></x-navbars.navs.auth>
        <div class="container-fluid py-4">
            <!-- Tóm tắt doanh thu chính -->
            <div class="row mb-4">
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card revenue-card clickable-card" data-card-type="expected" style="cursor: pointer; transition: transform 0.2s;">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-sm text-secondary mb-0">Tổng doanh thu cần thu</p>
                                    <h5 class="font-weight-bolder">{{ number_format($totalExpectedRevenue, 0, ',', '.') }} VNĐ</h5>
                                </div>
                                <span class="badge bg-warning"><i class="fas fa-calculator"></i> Kỳ vọng</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card revenue-card clickable-card" data-card-type="collected" style="cursor: pointer; transition: transform 0.2s;">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-sm text-secondary mb-0">Học phí đã thu</p>
                                    <h5 class="font-weight-bolder text-success">{{ number_format($collectedRevenue, 0, ',', '.') }} VNĐ</h5>
                                </div>
                                <span class="badge bg-success"><i class="fas fa-check-circle"></i> Đã thu</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card revenue-card clickable-card" data-card-type="unpaid" style="cursor: pointer; transition: transform 0.2s;">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-sm text-secondary mb-0">Học phí chưa thu</p>
                                    <h5 class="font-weight-bolder text-danger">{{ number_format($unpaidRevenue, 0, ',', '.') }} VNĐ</h5>
                                </div>
                                <span class="badge bg-danger"><i class="fas fa-exclamation-circle"></i> Chưa thu</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Biểu đồ doanh thu theo tháng -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header pb-0">
                            <h6>Doanh thu theo tháng (Đã thu vs Chưa thu)</h6>
                        </div>
                        <div class="card-body p-3">
                            <canvas id="revenueChart" style="height: 300px; max-height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Danh sách lịch học chi tiết -->
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header pb-0">
                            <h6>Chi tiết học phí của học viên</h6>
                        </div>
                        <div class="card-body px-0 pt-0 pb-2">
                            @if ($schedules->isEmpty())
                                <div class="alert alert-info m-4" role="alert">
                                    Không có dữ liệu học phí nào.
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-flush mb-0">
                                        <thead class="thead-light">
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Học viên</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Lớp học</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Học phí (VNĐ)</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Trạng thái</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Ngày tạo</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($schedules as $tuition)
                                                <tr>
                                                    <td>
                                                        <p class="text-xs font-weight-bold mb-0">{{ $tuition->student->user->name ?? $tuition->student->full_name ?? 'N/A' }}</p>
                                                    </td>
                                                    <td>
                                                        <p class="text-xs font-weight-bold mb-0">{{ $tuition->classroom->name ?? 'N/A' }}</p>
                                                    </td>
                                                    <td>
                                                        <p class="text-xs font-weight-bold mb-0">{{ number_format($tuition->amount, 0, ',', '.') }}</p>
                                                    </td>
                                                    <td>
                                                        @switch($tuition->status)
                                                            @case('paid')
                                                                <span class="badge bg-success">Đã thu</span>
                                                                @break
                                                            @case('unpaid')
                                                                <span class="badge bg-warning">Chưa thu</span>
                                                                @break
                                                            @case('overdue')
                                                                <span class="badge bg-danger">Quá hạn</span>
                                                                @break
                                                            @case('pending')
                                                                <span class="badge bg-secondary">Chờ xử lý</span>
                                                                @break
                                                            @default
                                                                <span class="badge bg-light text-dark">{{ $tuition->status }}</span>
                                                        @endswitch
                                                    </td>
                                                    <td>
                                                        <p class="text-xs font-weight-bold mb-0">{{ $tuition->created_at ? $tuition->created_at->format('d/m/Y') : 'N/A' }}</p>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <!-- Phân trang -->
                                <div class="d-flex justify-content-center mt-3">
                                    {{ $schedules->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Tổng doanh thu cần thu -->
    <div class="modal fade" id="detailExpectedModal" tabindex="-1" role="dialog" aria-labelledby="detailExpectedLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailExpectedLabel">Chi tiết Tổng doanh thu cần thu</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>Lớp học</th>
                                    <th>Học phí/khóa</th>
                                    <th>Số buổi</th>
                                    <th>Số học viên</th>
                                    <th>Tổng kỳ vọng</th>
                                </tr>
                            </thead>
                            <tbody id="expectedTableBody">
                                @forelse ($revenueByClass as $item)
                                    <tr>
                                        <td><strong>{{ $item->classroom_name }}</strong></td>
                                        <td>{{ number_format($item->tuition_fee ?? 0, 0, ',', '.') }} VNĐ</td>
                                        <td>{{ $item->number_of_sessions ?? 0 }}</td>
                                        <td>{{ $item->student_count ?? 0 }}</td>
                                        <td><strong class="text-primary">{{ number_format(($item->tuition_fee ?? 0) * ($item->number_of_sessions ?? 0) * ($item->student_count ?? 0), 0, ',', '.') }} VNĐ</strong></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">Không có dữ liệu</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Học phí đã thu -->
    <div class="modal fade" id="detailCollectedModal" tabindex="-1" role="dialog" aria-labelledby="detailCollectedLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailCollectedLabel">Chi tiết Học phí đã thu</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>Học viên</th>
                                    <th>Lớp học</th>
                                    <th>Số tiền</th>
                                    <th>Ngày thanh toán</th>
                                </tr>
                            </thead>
                            <tbody id="collectedTableBody">
                                @forelse ($schedules->where('status', 'paid') as $tuition)
                                    <tr>
                                        <td><strong>{{ $tuition->student->user->name ?? $tuition->student->full_name ?? 'N/A' }}</strong></td>
                                        <td>{{ $tuition->classroom->name ?? 'N/A' }}</td>
                                        <td><span class="badge bg-success">{{ number_format($tuition->amount, 0, ',', '.') }} VNĐ</span></td>
                                        <td>{{ $tuition->created_at ? $tuition->created_at->format('d/m/Y H:i') : 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Không có dữ liệu</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Học phí chưa thu -->
    <div class="modal fade" id="detailUnpaidModal" tabindex="-1" role="dialog" aria-labelledby="detailUnpaidLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailUnpaidLabel">Chi tiết Học phí chưa thu</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>Học viên</th>
                                    <th>Lớp học</th>
                                    <th>Số tiền</th>
                                    <th>Trạng thái</th>
                                    <th>Ngày tạo</th>
                                </tr>
                            </thead>
                            <tbody id="unpaidTableBody">
                                @forelse ($schedules->whereIn('status', ['unpaid', 'overdue', 'pending']) as $tuition)
                                    <tr>
                                        <td><strong>{{ $tuition->student->user->name ?? $tuition->student->full_name ?? 'N/A' }}</strong></td>
                                        <td>{{ $tuition->classroom->name ?? 'N/A' }}</td>
                                        <td><span class="badge bg-warning">{{ number_format($tuition->amount, 0, ',', '.') }} VNĐ</span></td>
                                        <td>
                                            @switch($tuition->status)
                                                @case('unpaid')
                                                    <span class="badge bg-warning">Chưa thu</span>
                                                    @break
                                                @case('overdue')
                                                    <span class="badge bg-danger">Quá hạn</span>
                                                    @break
                                                @case('pending')
                                                    <span class="badge bg-secondary">Chờ xử lý</span>
                                                    @break
                                            @endswitch
                                        </td>
                                        <td>{{ $tuition->created_at ? $tuition->created_at->format('d/m/Y') : 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">Không có dữ liệu</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Handle clickable revenue cards
        $(document).ready(function() {
            // Add hover effect
            $('.clickable-card').on('mouseenter', function() {
                $(this).css('transform', 'translateY(-5px)').css('box-shadow', '0 8px 16px rgba(0, 0, 0, 0.15)');
            }).on('mouseleave', function() {
                $(this).css('transform', 'translateY(0)').css('box-shadow', 'none');
            });

            // Handle card clicks
            $('.clickable-card').on('click', function() {
                const cardType = $(this).data('card-type');
                
                if (cardType === 'expected') {
                    $('#detailExpectedModal').modal('show');
                } else if (cardType === 'collected') {
                    $('#detailCollectedModal').modal('show');
                } else if (cardType === 'unpaid') {
                    $('#detailUnpaidModal').modal('show');
                }
            });
        });

        // Revenue chart
        if (document.getElementById('revenueChart')) {
            const ctx = document.getElementById('revenueChart').getContext('2d');
            let revenueChart = null;

            console.log('Initializing chart...');
            console.log('URL: {{ route("api.revenue-report.chart-data") }}');

            // Default fallback data
            const fallbackData = {
                collected: Array(12).fill(0),
                unpaid: Array(12).fill(0)
            };

            const monthLabels = [
                'Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6',
                'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'
            ];

            function initChart(data) {
                console.log('Initializing chart with data:', data);
                
                const collectedData = data.collected || fallbackData.collected;
                const unpaidData = data.unpaid || fallbackData.unpaid;

                try {
                    revenueChart = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: monthLabels,
                            datasets: [
                                {
                                    label: 'Học phí đã thu (VNĐ)',
                                    data: collectedData,
                                    backgroundColor: '#28A745',
                                    borderColor: '#28A745',
                                    borderWidth: 2
                                },
                                {
                                    label: 'Học phí chưa thu (VNĐ)',
                                    data: unpaidData,
                                    backgroundColor: '#DC3545',
                                    borderColor: '#DC3545',
                                    borderWidth: 2
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'top'
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    stacked: false,
                                    ticks: {
                                        callback: function(value) {
                                            return value.toLocaleString('vi-VN') + ' VNĐ';
                                        }
                                    }
                                },
                                x: {
                                    stacked: false
                                }
                            }
                        }
                    });
                    console.log('✓ Chart initialized successfully');
                } catch (e) {
                    console.error('Error initializing chart:', e);
                }
            }

            // Fetch chart data from API
            fetch("{{ route('api.revenue-report.chart-data') }}", {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin'
            })
                .then(response => {
                    console.log('Response status:', response.status, response.statusText);
                    
                    if (response.status === 403) {
                        console.warn('403 Forbidden - using fallback data');
                        return fallbackData;
                    }
                    
                    if (!response.ok) {
                        throw new Error(`API Error: ${response.status} ${response.statusText}`);
                    }
                    
                    return response.json();
                })
                .then(data => {
                    console.log('Data received:', data);
                    initChart(data);
                })
                .catch(error => {
                    console.error('Error fetching chart data:', error);
                    console.log('Using fallback data...');
                    initChart(fallbackData);
                });
        } else {
            console.warn('Chart container element not found');
        }
    </script>
</x-layout>