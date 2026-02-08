<x-layout bodyClass="g-sidenav-show bg-gray-200">
    <x-navbars.sidebar activePage="tuition-fee"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="Theo dõi học phí"></x-navbars.navs.auth>

        <div class="container-fluid py-4">
            <!-- Tổng quan tài chính -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card h-100 shadow-lg border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="text-muted text-uppercase text-xs mb-2 font-weight-bolder">
                                        <i class="material-icons" style="font-size: 16px;">trending_up</i>
                                        Tổng tiền đã thanh toán
                                    </h6>
                                    <h3 class="mb-0 text-success font-weight-bold">
                                        {{ number_format($totalPaid, 0, ',', '.') }}₫
                                    </h3>
                                    <p class="text-muted text-xs mt-2">{{ $paidCount }} / {{ $totalClasses }} lớp</p>
                                </div>
                                <div class="text-end">
                                    <i class="material-icons text-success" style="font-size: 40px; opacity: 0.3;">check_circle</i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 shadow-lg border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="text-muted text-uppercase text-xs mb-2 font-weight-bolder">
                                        <i class="material-icons" style="font-size: 16px;">pending</i>
                                        Tiền còn phải thanh toán
                                    </h6>
                                    <h3 class="mb-0 text-warning font-weight-bold">
                                        {{ number_format($totalUnpaid, 0, ',', '.') }}₫
                                    </h3>
                                    <p class="text-muted text-xs mt-2">{{ $unpaidCount }} / {{ $totalClasses }} lớp</p>
                                </div>
                                <div class="text-end">
                                    <i class="material-icons text-warning" style="font-size: 40px; opacity: 0.3;">schedule</i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 shadow-lg border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="text-muted text-uppercase text-xs mb-2 font-weight-bolder">
                                        <i class="material-icons" style="font-size: 16px;">account_balance</i>
                                        Tổng học phí dự kiến
                                    </h6>
                                    <h3 class="mb-0 text-primary font-weight-bold">
                                        {{ number_format($totalAmount, 0, ',', '.') }}₫
                                    </h3>
                                    <p class="text-muted text-xs mt-2">
                                        <span class="badge bg-success text-white">{{ round(($totalAmount > 0 ? ($totalPaid / $totalAmount) : 0) * 100) }}%</span>
                                        hoàn thành
                                    </p>
                                </div>
                                <div class="text-end">
                                    <i class="material-icons text-primary" style="font-size: 40px; opacity: 0.3;">wallet</i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tiến độ hoàn thành -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-lg border-0">
                        <div class="card-header bg-gradient-primary pb-2">
                            <h5 class="mb-0 text-white font-weight-bold">
                                <i class="material-icons align-middle me-2" style="font-size: 24px;">bar_chart</i>
                                Tiến độ thanh toán
                            </h5>
                        </div>
                        <div class="card-body px-4 py-4">
                            <div class="progress mb-3" style="height: 30px; border-radius: 8px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $totalAmount > 0 ? round(($totalPaid / $totalAmount) * 100) : 0 }}%;" aria-valuenow="{{ $totalAmount > 0 ? round(($totalPaid / $totalAmount) * 100) : 0 }}" aria-valuemin="0" aria-valuemax="100">
                                    <span class="text-white fw-bold">{{ $totalAmount > 0 ? round(($totalPaid / $totalAmount) * 100) : 0 }}% đã thanh toán</span>
                                </div>
                            </div>
                            <div class="row text-center">
                                <div class="col-md-4">
                                    <p class="text-muted text-xs mb-1">Đã thanh toán</p>
                                    <h5 class="text-success font-weight-bold">{{ number_format($totalPaid, 0, ',', '.') }}₫</h5>
                                </div>
                                <div class="col-md-4">
                                    <p class="text-muted text-xs mb-1">Còn lại</p>
                                    <h5 class="text-warning font-weight-bold">{{ number_format($totalUnpaid, 0, ',', '.') }}₫</h5>
                                </div>
                                <div class="col-md-4">
                                    <p class="text-muted text-xs mb-1">Tổng cộng</p>
                                    <h5 class="text-primary font-weight-bold">{{ number_format($totalAmount, 0, ',', '.') }}₫</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bảng chi tiết học phí theo lớp -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-lg border-0">
                        <div class="card-header bg-gradient-info pb-2">
                            <h5 class="mb-0 text-white font-weight-bold">
                                <i class="material-icons align-middle me-2" style="font-size: 24px;">list_alt</i>
                                Chi tiết học phí từng lớp
                            </h5>
                        </div>

                        <div class="card-body px-4 py-4">
                            @if($tuitions && $tuitions->count() > 0)
                                <div class="row">
                                    @foreach($tuitions as $tuition)
                                        <div class="col-md-6 mb-4">
                                            <div class="card h-100 border-left border-3 {{ ($tuition->status ?? 'unpaid') === 'paid' ? 'border-success' : 'border-warning' }}">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                                        <div>
                                                            <h6 class="mb-1 font-weight-bold">
                                                                {{ $tuition->classroom ? $tuition->classroom->name : 'N/A' }}
                                                            </h6>
                                                            <p class="text-muted text-xs mb-0">
                                                                <i class="material-icons align-middle" style="font-size: 14px;">book</i>
                                                                {{ $tuition->classroom && $tuition->classroom->subject ? $tuition->classroom->subject->name : 'N/A' }}
                                                            </p>
                                                        </div>
                                                        @php
                                                            $status = $tuition->status ?? 'unpaid';
                                                            $statusBadgeClass = $status === 'paid' ? 'bg-success' : ($status === 'unpaid' ? 'bg-warning' : 'bg-danger');
                                                            $statusText = $status === 'paid' ? 'Đã thanh toán' : ($status === 'unpaid' ? 'Chưa thanh toán' : 'Quá hạn');
                                                        @endphp
                                                        <span class="badge {{ $statusBadgeClass }} text-white">
                                                            {{ $statusText }}
                                                        </span>
                                                    </div>

                                                    <div class="row align-items-center">
                                                        <div class="col-6">
                                                            <p class="text-muted text-xs mb-1">Số tiền</p>
                                                            <h5 class="font-weight-bold text-dark mb-0">
                                                                {{ number_format($tuition->amount ?? 0, 0, ',', '.') }}₫
                                                            </h5>
                                                        </div>
                                                        <div class="col-6 text-end">
                                                            @if(($tuition->status ?? 'unpaid') === 'paid' && $tuition->paid_at)
                                                                <p class="text-muted text-xs mb-1">Thanh toán ngày</p>
                                                                <p class="text-success text-xs font-weight-bold mb-0">
                                                                    @php
                                                                        $paidDate = $tuition->paid_at;
                                                                        if (is_string($paidDate)) {
                                                                            $paidDate = \Carbon\Carbon::parse($paidDate);
                                                                        }
                                                                    @endphp
                                                                    {{ $paidDate->format('d/m/Y') }}
                                                                </p>
                                                            @else
                                                                <p class="text-muted text-xs mb-1">Hình thức</p>
                                                                <p class="text-warning text-xs font-weight-bold mb-0">
                                                                    {{ $tuition->payment_method ?? 'Chưa xác định' }}
                                                                </p>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    @if($tuition->notes ?? false)
                                                        <div class="mt-3 pt-3 border-top">
                                                            <p class="text-muted text-xs mb-1">Ghi chú</p>
                                                            <p class="text-xs mb-0">{{ $tuition->notes }}</p>
                                                        </div>
                                                    @endif

                                                    @if(($tuition->status ?? 'unpaid') === 'unpaid')
                                                        <div class="mt-3 pt-3 border-top">
                                                            <a href="{{ route('payment') }}" class="btn btn-sm btn-primary w-100">
                                                                <i class="material-icons align-middle" style="font-size: 16px;">payment</i>
                                                                Thanh toán ngay
                                                            </a>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="alert alert-info alert-dismissible fade show" role="alert">
                                    <i class="material-icons align-middle me-2" style="font-size: 20px;">info</i>
                                    <strong>Không có thông tin học phí</strong> - Bạn chưa được đăng ký lớp nào có học phí.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Thông báo quan trọng -->
            @if($unpaidCount > 0)
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="material-icons me-3" style="font-size: 24px;">warning</i>
                                <div>
                                    <strong>Bạn còn {{ $unpaidCount }} khoản học phí chưa thanh toán!</strong>
                                    <p class="mb-0 mt-1">Vui lòng thanh toán {{ number_format($totalUnpaid, 0, ',', '.') }}₫ để hoàn thành tất cả các khoản học phí.</p>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                </div>
            @elseif($totalClasses > 0)
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="material-icons me-3" style="font-size: 24px;">check_circle</i>
                                <div>
                                    <strong>Tuyệt vời! Bạn đã thanh toán đầy đủ học phí!</strong>
                                    <p class="mb-0 mt-1">Tất cả các khoản học phí của bạn đã được hoàn thành.</p>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </main>
</x-layout>
