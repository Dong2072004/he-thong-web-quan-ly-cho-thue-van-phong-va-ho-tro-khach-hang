@extends('layouts.app')
@section('page_title', 'Quản lý tài khoản & Phân quyền truy cập')
@section('content')

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
    </div>
@endif

<div class="card border-0 shadow-sm p-3 mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <form class="d-flex gap-2" method="GET" action="{{ route('admin.users.index') }}">
            <input type="text" name="keyword" class="form-control form-control-sm" placeholder="Tìm tên hoặc email..." value="{{ request('keyword') }}">
            <select name="role" class="form-select form-select-sm">
                <option value="">-- Tất cả vai trò --</option>
                <option value="admin" {{ request('role')=='admin' ? 'selected' : '' }}>Quản trị viên (Admin)</option>
                <option value="manager" {{ request('role')=='manager' ? 'selected' : '' }}>Ban quản lý (Manager)</option>
                <option value="tenant" {{ request('role')=='tenant' ? 'selected' : '' }}>Khách thuê (Tenant)</option>
            </select>
            <button class="btn btn-secondary btn-sm">Lọc</button>
        </form>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="bi bi-person-plus"></i> Thêm mới tài khoản
        </button>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Họ và tên</th>
                    <th>Email đăng nhập</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td>{{ $u->id }}</td>
                    <td class="fw-semibold">{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>
                        @if($u->role == 'admin') <span class="badge bg-danger">Quản trị viên</span>
                        @elseif($u->role == 'manager') <span class="badge bg-primary">Ban quản lý</span>
                        @else <span class="badge bg-info text-dark">Khách thuê</span>
                        @endif
                    </td>
                    <td>
                        @if($u->status) <span class="badge bg-success">Hoạt động</span>
                        @else <span class="badge bg-secondary">Đã khóa</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $u->id }}">
                            <i class="bi bi-pencil"></i> Sửa / Phân quyền
                        </button>
                        <form action="{{ route('admin.users.toggle', $u->id) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button class="btn btn-outline-{{ $u->status ? 'warning' : 'success' }} btn-sm">
                                {{ $u->status ? 'Khóa' : 'Mở khóa' }}
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $users->links() }}</div>
</div>

<!-- Đưa toàn bộ Modal Sửa ra bên ngoài Table để không bị kẹt nền -->
@foreach($users as $u)
<div class="modal fade" id="editUserModal{{ $u->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="{{ route('admin.users.update', $u->id) }}">
            @csrf @method('PUT')
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Cập nhật tài khoản #{{ $u->id }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label fw-semibold">Họ tên</label><input type="text" name="name" class="form-control" value="{{ $u->name }}" required></div>
                <div class="mb-3"><label class="form-label fw-semibold">Email</label><input type="email" name="email" class="form-control" value="{{ $u->email }}" required></div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nhóm vai trò</label>
                    <select name="role" class="form-select">
                        <option value="admin" {{ $u->role=='admin'?'selected':'' }}>Quản trị viên (Admin)</option>
                        <option value="manager" {{ $u->role=='manager'?'selected':'' }}>Ban quản lý (Manager)</option>
                        <option value="tenant" {{ $u->role=='tenant'?'selected':'' }}>Khách thuê (Tenant)</option>
                    </select>
                </div>
                <div class="mb-3"><label class="form-label fw-semibold">Mật khẩu mới (để trống nếu không đổi)</label><input type="password" name="password" class="form-control"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
            </div>
        </form>
    </div>
</div>
@endforeach

<!-- Modal Thêm mới tài khoản -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Thêm mới tài khoản người dùng</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label fw-semibold">Họ và tên</label><input type="text" name="name" class="form-control" required></div>
                <div class="mb-3"><label class="form-label fw-semibold">Email đăng nhập</label><input type="email" name="email" class="form-control" required></div>
                <div class="mb-3"><label class="form-label fw-semibold">Mật khẩu khởi tạo</label><input type="password" name="password" class="form-control" required></div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Vai trò phân quyền</label>
                    <select name="role" class="form-select">
                        <option value="tenant">Khách thuê (Tenant)</option>
                        <option value="manager">Ban quản lý (Manager)</option>
                        <option value="admin">Quản trị viên (Admin)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-primary">Lưu tài khoản</button>
            </div>
        </form>
    </div>
</div>
@endsection