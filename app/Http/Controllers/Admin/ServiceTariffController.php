<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceTariff;
use Illuminate\Http\Request;

class ServiceTariffController extends Controller
{
    public function index()
    {
        $tariffs = ServiceTariff::orderBy('id')->get();
        return view('admin.tariffs', compact('tariffs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_code' => 'required|string|max:50|unique:service_tariffs,service_code',
            'service_name' => 'required|string|max:150',
            'unit_price'   => 'required|numeric|min:0',
            'unit'         => 'required|string|max:50',
        ], [
            'service_code.unique' => 'Mã dịch vụ này đã tồn tại!',
            'unit_price.min'      => 'Đơn giá phải là số lớn hơn hoặc bằng 0!',
        ]);

        ServiceTariff::create([
            'service_code' => strtoupper($request->service_code),
            'service_name' => $request->service_name,
            'unit_price'   => $request->unit_price,
            'unit'         => $request->unit,
            'is_active'    => 1,
        ]);

        return back()->with('success', 'Thêm dịch vụ mới vào bảng giá thành công!');
    }

    public function update(Request $request, ServiceTariff $tariff)
    {
        $request->validate([
            'service_name' => 'required|string|max:150',
            'unit_price'   => 'required|numeric|min:0',
            'unit'         => 'required|string|max:50',
        ], [
            'unit_price.min' => 'Đơn giá phải là số lớn hơn hoặc bằng 0!',
        ]);

        $tariff->update([
            'service_name' => $request->service_name,
            'unit_price'   => $request->unit_price,
            'unit'         => $request->unit,
            'is_active'    => $request->has('is_active') ? 1 : 0,
        ]);

        return back()->with('success', 'Cập nhật danh mục dịch vụ và bảng giá thành công!');
    }
}