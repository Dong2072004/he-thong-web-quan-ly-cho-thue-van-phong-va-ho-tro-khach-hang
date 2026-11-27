@extends('layouts.app')
@section('page_title', 'Quản lý danh mục dịch vụ & Bảng giá')
@section('content')

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
    </div>
@endif

<div class="d-flex justify-content-end mb-3">
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addTariffModal">
        <i class="bi bi-plus-circle"></i> Thêm dịch vụ mới
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mã dịch vụ</th>
                    <th>Tên dịch vụ</th>
                    <th>Đơn giá / Tỷ lệ</th>
                    <th>Đơn vị tính</th>
                    <th>Trạng thái</th>
                    <th class="text-end">Cập nhật</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tariffs as $t)
                <tr>
                    <td><code>{{ $t->service_code }}</code></td>
                    <td class="fw-semibold">{{ $t->service_name }}</td>
                    <td class="text-danger fw-bold">{{ number_format($t->unit_price, 0, ',', '.') }}</td>
                    <td>{{ $t->unit }}</td>
                    <td>
                        @if($t->is_active) <span class="badge bg-success">Đang áp dụng</span>
                        @else <span class="badge bg-secondary">Ngừng áp dụng</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editTariffModal{{ $t->id }}">
                            <i class="bi bi-pencil-square"></i> Sửa đơn giá
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Đưa toàn bộ Modal Sửa ra ngoài Table -->
@foreach($tariffs as $t)
<div class="modal fade" id="editTariffModal{{ $t->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="{{ route('admin.tariffs.update', $t->id) }}">
            @csrf @method('PUT')
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Cập nhật: {{ $t->service_name }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label fw-semibold">Tên dịch vụ</label><input type="text" name="service_name" class="form-control" value="{{ $t->service_name }}" required></div>
                <div class="mb-3"><label class="form-label fw-semibold">Đơn giá áp dụng</label><input type="number" step="0.01" min="0" name="unit_price" class="form-control" value="{{ $t->unit_price }}" required></div>
                <div class="mb-3"><label class="form-label fw-semibold">Đơn vị tính</label><input type="text" name="unit" class="form-control" value="{{ $t->unit }}" required></div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" id="active{{ $t->id }}" {{ $t->is_active ? 'checked' : '' }}>
                    <label class="form-check-label" for="active{{ $t->id }}">Đang áp dụng cho các kỳ hóa đơn</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-primary">Lưu thông tin</button>
            </div>
        </form>
    </div>
</div>
@endforeach

<!-- Modal Thêm dịch vụ mới -->
<div class="modal fade" id="addTariffModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="{{ route('admin.tariffs.store') }}">
            @csrf
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Thêm danh mục dịch vụ mới</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label fw-semibold">Mã dịch vụ (VD: CLEANING)</label><input type="text" name="service_code" class="form-control text-uppercase" required></div>
                <div class="mb-3"><label class="form-label fw-semibold">Tên dịch vụ</label><input type="text" name="service_name" class="form-control" required></div>
                <div class="mb-3"><label class="form-label fw-semibold">Đơn giá</label><input type="number" step="0.01" min="0" name="unit_price" class="form-control" required></div>
                <div class="mb-3"><label class="form-label fw-semibold">Đơn vị tính (VD: VNĐ/tháng)</label><input type="text" name="unit" class="form-control" required></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-primary">Lưu dịch vụ</button>
            </div>
        </form>
    </div>
</div>
@endsection