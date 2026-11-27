@extends('layouts.app')
@section('page_title', 'Tổng quan Quản trị hệ thống')
@section('content')
<div class="row g-3">
    <div class="col-md-4"><div class="card border-0 shadow-sm p-3"><h6>Tổng tài khoản</h6><h2 class="text-primary">{{ $totalUsers }}</h2></div></div>
    <div class="col-md-4"><div class="card border-0 shadow-sm p-3"><h6>Tài khoản đang hoạt động</h6><h2 class="text-success">{{ $activeUsers }}</h2></div></div>
    <div class="col-md-4"><div class="card border-0 shadow-sm p-3"><h6>Danh mục dịch vụ</h6><h2 class="text-info">{{ $totalTariffs }}</h2></div></div>
</div>
@endsection