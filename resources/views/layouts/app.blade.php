<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Hệ Thống Quản Lý Cho Thuê Văn Phòng')</title>
    <!-- Bootstrap 5.3 & Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { min-height: 100vh; background: #1e293b; color: #fff; }
        .sidebar .nav-link { color: #cbd5e1; padding: 10px 16px; border-radius: 6px; margin-bottom: 4px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #334155; color: #fff; }
        .modal-content {
            background-color: #ffffff !important;
            color: #212529 !important;
            box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.3) !important;
            border: none !important;
        }
        .modal-backdrop {
            z-index: 1040 !important;
        }
        .modal {
            z-index: 1055 !important;
        }
    </style>
</head>
<body>
    @guest
        <main class="py-5">
            @yield('content')
        </main>
    @else
        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar bên trái tự đổi menu theo vai trò -->
                <nav class="col-md-3 col-lg-2 d-md-block sidebar p-3">
                    <div class="text-center pb-3 mb-3 border-bottom border-secondary">
                        <h6 class="fw-bold text-uppercase mb-1">🏢 Office Manager</h6>
                        <span class="badge bg-info text-dark text-uppercase">{{ Auth::user()->role }}</span>
                    </div>

                    <ul class="nav flex-column">
                        @if(Auth::user()->role === 'admin')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2"></i> Tổng quan hệ thống
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                                    <i class="bi bi-people me-2"></i> Quản lý tài khoản
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.tariffs.*') ? 'active' : '' }}" href="{{ route('admin.tariffs.index') }}">
                                    <i class="bi bi-tags me-2"></i> Dịch vụ & Bảng giá
                                </a>
                            </li>
                        @endif

                        @if(Auth::user()->role === 'manager')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('manager.dashboard') ? 'active' : '' }}" href="{{ route('manager.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2"></i> Bảng điều khiển
                                </a>
                            </li>
                            <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-grid-3x3-gap me-2"></i> Sơ đồ mặt bằng & Phòng</a></li>
                            <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-building me-2"></i> Hồ sơ khách thuê</a></li>
                            <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-file-earmark-text me-2"></i> Hợp đồng & Tiền cọc</a></li>
                            <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-lightning-charge me-2"></i> Chốt chỉ số dịch vụ</a></li>
                            <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-receipt me-2"></i> Hóa đơn & Công nợ</a></li>
                            <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-tools me-2"></i> Điều phối sự cố</a></li>
                            <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-bar-chart-line me-2"></i> Báo cáo & Thống kê</a></li>
                        @endif

                        @if(Auth::user()->role === 'tenant')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('tenant.dashboard') ? 'active' : '' }}" href="{{ route('tenant.dashboard') }}">
                                    <i class="bi bi-house-door me-2"></i> Trang chủ doanh nghiệp
                                </a>
                            </li>
                            <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-file-earmark-check me-2"></i> Hợp đồng của tôi</a></li>
                            <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-credit-card me-2"></i> Hóa đơn & Thanh toán</a></li>
                            <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-exclamation-triangle me-2"></i> Báo sự cố kỹ thuật</a></li>
                        @endif
                    </ul>
                </nav>

                <!-- Nội dung chính bên phải -->
                <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                    <div class="d-flex justify-content-between align-items-center py-3 mb-4 border-bottom bg-white px-3 rounded shadow-sm mt-2">
                        <h5 class="mb-0 fw-bold text-primary">@yield('page_title', 'Bảng điều khiển')</h5>
                        <div class="d-flex align-items-center gap-3">
                            <span>Xin chào, <strong>{{ Auth::user()->name }}</strong></span>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-box-arrow-right"></i> Đăng xuất
                                </button>
                            </form>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>
    @endguest
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>