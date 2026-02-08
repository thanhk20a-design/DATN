@props(['activePage'])

<aside
    class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl bg-gradient-dark"
    id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-white opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
            aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0 d-flex text-wrap align-items-center" href=" {{ route('dashboard') }} ">
            <img src="{{ asset('assets') }}/img/logo-ct.png" class="navbar-brand-img h-100" alt="main_logo">
            <span class="ms-2 font-weight-bold text-white">Hệ thống quản lí trung tâm học thêm</span>
        </a>
    </div>
    <hr class="horizontal light mt-0 mb-2">
    <div class="collapse navbar-collapse w-100" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            <!-- PHẦN QUẢN LÝ NGƯỜI DÙNG (chỉ Admin) -->
            @if (auth()->user() && auth()->user()->role === 'admin')
                <li class="nav-item mt-2">
                    <h6 class="ps-3 ms-0 text-uppercase text-xs text-white font-weight-bolder opacity-8">
                        Quản lý người dùng
                    </h6>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('admin') }}">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="material-icons opacity-10">admin_panel_settings</i>
                        </div>
                        <span class="nav-link-text ms-1">Admin</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('teacher') }}">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="material-icons opacity-10">person_pin</i>
                        </div>
                        <span class="nav-link-text ms-1">Giáo viên</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('student') }}">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="material-icons opacity-10">school</i>
                        </div>
                        <span class="nav-link-text ms-1">Học viên</span>
                    </a>
                </li>

                <!-- PHẦN QUẢN LÝ ĐÀO TẠO (chỉ Admin) -->
                <li class="nav-item mt-2">
                    <h6 class="ps-3 ms-0 text-uppercase text-xs text-white font-weight-bolder opacity-8">
                        Quản lý đào tạo
                    </h6>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('class') }}">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="material-icons opacity-10">class</i>
                        </div>
                        <span class="nav-link-text ms-1">Lớp học</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('subject') }}">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="material-icons opacity-10">book</i>
                        </div>
                        <span class="nav-link-text ms-1">Môn học</span>
                    </a>
                </li>

            @endif

            <!-- PHẦN QUẢN LÝ KHOÁ HỌC (chỉ Admin) -->
            <!-- PHẦN LỊCH VÀ ĐIỂM DANH (Giáo viên + Admin) -->
            <li class="nav-item mt-2">
                <h6 class="ps-3 ms-0 text-uppercase text-xs text-white font-weight-bolder opacity-8">
                    Lịch và điểm danh
                </h6>
            </li>

            @if (auth()->user() && auth()->user()->role === 'hoc_vien')
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('calendar') }}">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="material-icons opacity-10">calendar_today</i>
                        </div>
                        <span class="nav-link-text ms-1">Lịch học của tôi</span>
                    </a>
                </li>
            @endif

            @if (auth()->user() && auth()->user()->role === 'giao_vien')
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('teaching-schedule') }}">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="material-icons opacity-10">event_note</i>
                        </div>
                        <span class="nav-link-text ms-1">Lịch dạy</span>
                    </a>
                </li>
            @endif

            <!-- PHẦN HỌC TẬP VÀ ĐÁNH GIÁ (Học viên) -->
            @if (auth()->user() && auth()->user()->role === 'hoc_vien')
                <li class="nav-item mt-2">
                    <h6 class="ps-3 ms-0 text-uppercase text-xs text-white font-weight-bolder opacity-8">
                        Học tập và đánh giá
                    </h6>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('grade-view') }}">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="material-icons opacity-10">visibility</i>
                        </div>
                        <span class="nav-link-text ms-1">Xem điểm</span>
                    </a>
                </li>
            @endif

            <!-- PHẦN THU PHÍ (chỉ Học viên) -->
            @if (auth()->user() && auth()->user()->role === 'hoc_vien')
                <li class="nav-item mt-2">
                    <h6 class="ps-3 ms-0 text-uppercase text-xs text-white font-weight-bolder opacity-8">
                        Thu phí
                    </h6>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('tuition-fee') }}">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="material-icons opacity-10">receipt_long</i>
                        </div>
                        <span class="nav-link-text ms-1">Học phí</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('payment-history') }}">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="material-icons opacity-10">history</i>
                        </div>
                        <span class="nav-link-text ms-1">Lịch sử thu phí</span>
                    </a>
                </li>
            @endif

            <!-- PHẦN BÁO CÁO VÀ THỐNG KÊ (chỉ Admin) -->
            @if (auth()->user() && auth()->user()->role === 'admin')
                <li class="nav-item mt-2">
                    <h6 class="ps-3 ms-0 text-uppercase text-xs text-white font-weight-bolder opacity-8">
                        Báo cáo và thống kê
                    </h6>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('student-report') }}">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="material-icons opacity-10">people</i>
                        </div>
                        <span class="nav-link-text ms-1">Báo cáo học viên</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('teacher-report') }}">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="material-icons opacity-10">person_pin</i>
                        </div>
                        <span class="nav-link-text ms-1">Báo cáo giáo viên</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white {{ $activePage == 'revenue-report' ? ' active bg-gradient-primary' : '' }}" href="{{ route('revenue-report') }}">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="material-icons opacity-10">attach_money</i>
                    </div>
                    <span class="nav-link-text ms-1">Báo cáo doanh thu</span>
                </a>
            </li>

@endif


            <!-- Nút đăng xuất -->
            <li class="nav-item mt-2">
                <h6 class="ps-3 ms-0 text-uppercase text-xs text-white font-weight-bolder opacity-8">Tài khoản</h6>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('profile') }}">
                    <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="material-icons opacity-10">person</i>
                    </div>
                    <span class="nav-link-text ms-1">Hồ sơ</span>
                </a>
            </li>
            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}" class="d-block" id="logout-form">
                    @csrf
                </form>
                <a class="nav-link text-white" href="#" onclick="document.getElementById('logout-form').submit(); return false;">
                    <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="material-icons opacity-10">logout</i>
                    </div>
                    <span class="nav-link-text ms-1 fw-bold text-danger">Đăng xuất</span>
                </a>
            </li>
        </ul>
    </div>

</aside>

<style>
    /* Optimize sidebar spacing */
    #sidenav-main {
        top: 0;
        left: 0;
        height: 100vh;
        margin: 0;
        padding: 0;
    }
    
    #sidenav-main .sidenav-header {
        padding: 1rem 0.5rem;
    }
    
    #sidenav-main .navbar-nav {
        padding: 0.5rem 0;
    }
    
    #sidenav-main .nav-item {
        margin-bottom: 0.25rem;
    }
    
    #sidenav-main .nav-link {
        padding: 0.75rem 0.5rem;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
    }
    
    #sidenav-main .nav-link span {
        white-space: nowrap;
    }
    
    #sidenav-main .nav-link i {
        font-size: 1.25rem;
    }
    
    #sidenav-main h6 {
        padding: 0.5rem 0.5rem;
        margin: 0.5rem 0 0.25rem 0;
        font-size: 0.75rem;
    }
    
    #sidenav-collapse-main {
        height: calc(100vh - 120px);
        overflow-y: auto;
        padding-right: 0.5rem;
    }
    
    /* Scrollbar styling */
    #sidenav-collapse-main::-webkit-scrollbar {
        width: 6px;
    }
    
    #sidenav-collapse-main::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.1);
    }
    
    #sidenav-collapse-main::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.3);
        border-radius: 3px;
    }
    
    #sidenav-collapse-main::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.5);
    }
</style>

