@extends('layouts.app')
@section('page_title', 'Bảng điều khiển Ban quản lý tòa nhà')
@section('content')
<div class="row g-3">
    <div class="col-md-3"><div class="card border-0 shadow-sm p-3"><h6>Tổng số phòng</h6><h2 class="text-primary">{{ $totalSpaces }}</h2></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm p-3"><h6>Phòng đang trống</h6><h2 class="text-success">{{ $availableSpaces }}</h2></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm p-3"><h6>Hợp đồng hiệu lực</h6><h2 class="text-info">{{ $activeContracts }}</h2></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm p-3"><h6>Sự cố chờ xử lý</h6><h2 class="text-danger">{{ $pendingIncidents }}</h2></div></div>
</div>
@endsection