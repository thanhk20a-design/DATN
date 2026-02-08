<x-layout bodyClass="g-sidenav-show bg-gray-200">
    <x-navbars.sidebar activePage="payment-history"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="Lịch sử thanh toán"></x-navbars.navs.auth>

        <div class="container-fluid py-4">
            <!-- Thống kê thanh toán -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card h-100 shadow-lg border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="text-muted text-uppercase text-xs mb-2 font-weight-bolder">
                                        <i class="material-icons align-middle" style="font-size: 16px;">check_circle</i>
                                        Đã thanh toán
                                    </h6>
                                    <h3 class="mb-0 text-success">{{ number_format($stats['total_paid'] ?? 0, 0, ',', '.') }}₫</h3>
                                    <p class="text-muted text-xs mt-2">Tổng số tiền</p>
                                </div>
                                <div class="text-end">
                                    <i class="material-icons text-success" style="font-size: 40px; opacity: 0.3;">paid</i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card h-100 shadow-lg border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="text-muted text-uppercase text-xs mb-2 font-weight-bolder">
                                        <i class="material-icons align-middle" style="font-size: 16px;">schedule</i>
                                        Chờ thanh toán
                                    </h6>
                                    <h3 class="mb-0 text-warning">{{ number_format($stats['total_pending'] ?? 0, 0, ',', '.') }}₫</h3>
                                    <p class="text-muted text-xs mt-2">Số tiền còn lại</p>
                                </div>
                                <div class="text-end">
                                    <i class="material-icons text-warning" style="font-size: 40px; opacity: 0.3;">schedule</i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card h-100 shadow-lg border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="text-muted text-uppercase text-xs mb-2 font-weight-bolder">
                                        <i class="material-icons align-middle" style="font-size: 16px;">receipt_long</i>
                                        Giao dịch
                                    </h6>
                                    <h3 class="mb-0 text-info">{{ $stats['total_transactions'] ?? 0 }}</h3>
                                    <p class="text-muted text-xs mt-2">Tổng số giao dịch</p>
                                </div>
                                <div class="text-end">
                                    <i class="material-icons text-info" style="font-size: 40px; opacity: 0.3;">receipt</i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card h-100 shadow-lg border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="text-muted text-uppercase text-xs mb-2 font-weight-bolder">
                                        <i class="material-icons align-middle" style="font-size: 16px;">account_balance_wallet</i>
                                        Tổng cộng
                                    </h6>
                                    <h3 class="mb-0 text-primary">{{ number_format($stats['total_amount'] ?? 0, 0, ',', '.') }}₫</h3>
                                    <p class="text-muted text-xs mt-2">Tổng dự kiến</p>
                                </div>
                                <div class="text-end">
                                    <i class="material-icons text-primary" style="font-size: 40px; opacity: 0.3;">wallet</i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lịch sử giao dịch -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-lg border-0">
                        <div class="card-header bg-gradient-primary pb-3">
                            <h5 class="mb-0 text-white font-weight-bold">
                                <i class="material-icons align-middle me-2" style="font-size: 24px;">history</i>
                                Lịch sử thanh toán
                            </h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0 table-hover">
                                <thead class="bg-gray-200">
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-4">Lớp học</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Môn học</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Số tiền</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Hình thức</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Trạng thái</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Ngày giao dịch</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Ghi chú</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($paymentHistory as $payment)
                                        <tr>
                                            <td>
                                                <div class="d-flex px-2 py-1">
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class="mb-0 text-xs font-weight-bold">{{ $payment->classroom->name }}</h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-bold mb-0">{{ $payment->classroom->subject->name ?? 'N/A' }}</p>
                                            </td>
                                            <td class="text-center">
                                                <p class="text-xs font-weight-bold mb-0 text-success">
                                                    {{ number_format($payment->amount, 0, ',', '.') }}₫
                                                </p>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-sm bg-info text-white">{{ $payment->payment_method ?? 'Không xác định' }}</span>
                                            </td>
                                            <td class="text-center">
                                                @if($payment->status === 'paid')
                                                    <span class="badge badge-sm bg-success text-white">
                                                        <i class="material-icons align-middle" style="font-size: 14px;">check</i>
                                                        Đã thanh toán
                                                    </span>
                                                @elseif($payment->status === 'pending')
                                                    <span class="badge badge-sm bg-warning text-white">
                                                        <i class="material-icons align-middle" style="font-size: 14px;">schedule</i>
                                                        Chờ thanh toán
                                                    </span>
                                                @else
                                                    <span class="badge badge-sm bg-danger text-white">
                                                        <i class="material-icons align-middle" style="font-size: 14px;">close</i>
                                                        Đã hủy
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <p class="text-xs mb-0">
                                                    @if($payment->paid_at)
                                                        {{ $payment->paid_at->format('d/m/Y') }}
                                                    @else
                                                        <span class="text-muted">Chưa thanh toán</span>
                                                    @endif
                                                </p>
                                            </td>
                                            <td class="text-xs">
                                                {{ $payment->notes ? Str::limit($payment->notes, 30) : '-' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                <p class="text-muted mb-0">
                                                    <i class="material-icons align-middle" style="font-size: 24px;">inbox</i>
                                                    Không có giao dịch nào
                                                </p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if($paymentHistory->count() > 0)
                            <div class="card-footer">
                                {{ $paymentHistory->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Khoản phải thanh toán -->
            @if($stats['total_pending'] > 0)
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow-lg border-0 border-left border-3 border-warning">
                            <div class="card-header bg-gradient-warning pb-3">
                                <h5 class="mb-0 text-white font-weight-bold">
                                    <i class="material-icons align-middle me-2" style="font-size: 24px;">schedule</i>
                                    Khoản chờ thanh toán
                                </h5>
                            </div>
                            <div class="card-body">
                                @php
                                    $pendingPayments = $paymentHistory->where('status', 'pending');
                                @endphp
                                @if($pendingPayments->count() > 0)
                                    <div class="row">
                                        @foreach($pendingPayments as $payment)
                                            <div class="col-md-4 mb-3">
                                                <div class="card border-left border-3 border-warning">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                                            <div>
                                                                <h6 class="font-weight-bold mb-0">{{ $payment->classroom->name }}</h6>
                                                                <p class="text-muted text-xs mb-0">{{ $payment->classroom->subject->name ?? 'N/A' }}</p>
                                                            </div>
                                                            <span class="badge bg-warning text-white">
                                                                {{ number_format($payment->amount, 0, ',', '.') }}₫
                                                            </span>
                                                        </div>
                                                        <div class="mt-3 pt-2 border-top">
                                                            <a href="{{ route('payment') }}" class="btn btn-sm btn-warning w-100">
                                                                <i class="material-icons align-middle" style="font-size: 16px;">payment</i>
                                                                Thanh toán ngay
                                                            </a>
                                                        </div>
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
            @endif
        </div>
    </main>
</x-layout>
