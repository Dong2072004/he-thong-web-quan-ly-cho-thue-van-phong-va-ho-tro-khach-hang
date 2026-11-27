@extends('layouts.app')
@section('page_title', 'Cổng thông tin Khách thuê văn phòng')
@section('content')
<div class="card border-0 shadow-sm p-4">
    <h5>Doanh nghiệp: <span class="text-primary">{{ $tenant->company_name ?? 'Chưa cập nhật hồ sơ' }}</span></h5>
    <p class="mb-1"><strong>Mã số thuế:</strong> {{ $tenant->tax_code ?? '---' }}</p>
    <p class="mb-0"><strong>Phòng đang thuê:</strong> {{ $activeContract ? $activeContract->space->room_code . ' (' . $activeContract->space->floor->floor_name . ')' : 'Chưa có hợp đồng hiệu lực' }}</p>
</div>
@endsection