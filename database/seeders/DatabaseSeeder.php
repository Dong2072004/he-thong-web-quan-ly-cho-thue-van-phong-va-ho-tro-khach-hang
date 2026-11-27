<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Tenant;
use App\Models\ServiceTariff;
use App\Models\Floor;
use App\Models\OfficeSpace;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tạo 3 tài khoản cho 3 vai trò (Mật khẩu chung: 12345678)
        User::create([
            'name' => 'Quản Trị Viên Hệ Thống',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'status' => 1,
        ]);

        User::create([
            'name' => 'Trưởng Ban Quản Lý',
            'email' => 'manager@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'manager',
            'status' => 1,
        ]);

        $tenantUser = User::create([
            'name' => 'Công Ty Công Nghệ ABC',
            'email' => 'tenant@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'tenant',
            'status' => 1,
        ]);

        // Tạo hồ sơ doanh nghiệp gắn với tài khoản tenant
        Tenant::create([
            'user_id' => $tenantUser->id,
            'company_name' => 'Công ty Cổ phần Giải pháp Công nghệ ABC',
            'tax_code' => '0109876543',
            'representative' => 'Nguyễn Văn An',
            'phone' => '0987654321',
            'address' => 'Số 175 Tây Sơn, Đống Đa, Hà Nội',
        ]);

        // 2. Tạo 5 danh mục dịch vụ & bảng giá mặc định
        $tariffs = [
            ['service_code' => 'ELECTRIC', 'service_name' => 'Tiền điện kinh doanh', 'unit_price' => 3500, 'unit' => 'VNĐ/kWh'],
            ['service_code' => 'WATER', 'service_name' => 'Tiền nước sinh hoạt', 'unit_price' => 15000, 'unit' => 'VNĐ/m³'],
            ['service_code' => 'PARKING', 'service_name' => 'Phí gửi xe tháng', 'unit_price' => 120000, 'unit' => 'VNĐ/xe/tháng'],
            ['service_code' => 'OVERTIME', 'service_name' => 'Phí điều hòa ngoài giờ', 'unit_price' => 50000, 'unit' => 'VNĐ/giờ'],
            ['service_code' => 'PENALTY_RATE', 'service_name' => 'Tỷ lệ phạt chậm nộp', 'unit_price' => 5, 'unit' => '%'],
        ];
        foreach ($tariffs as $tariff) {
            ServiceTariff::create($tariff);
        }

        // 3. Tạo Tầng & Phòng mẫu
        $floor1 = Floor::create(['floor_number' => 1, 'floor_name' => 'Tầng 1 - Khu Thương Mại', 'total_area' => 500]);
        $floor2 = Floor::create(['floor_number' => 2, 'floor_name' => 'Tầng 2 - Văn Phòng Hạng B', 'total_area' => 500]);

        OfficeSpace::create(['floor_id' => $floor1->id, 'room_code' => 'P101', 'area' => 80, 'base_price' => 250000, 'status' => 'available']);
        OfficeSpace::create(['floor_id' => $floor1->id, 'room_code' => 'P102', 'area' => 120, 'base_price' => 250000, 'status' => 'available']);
        OfficeSpace::create(['floor_id' => $floor2->id, 'room_code' => 'P201', 'area' => 100, 'base_price' => 220000, 'status' => 'available']);
        OfficeSpace::create(['floor_id' => $floor2->id, 'room_code' => 'P202', 'area' => 150, 'base_price' => 220000, 'status' => 'maintenance']);
    }
}