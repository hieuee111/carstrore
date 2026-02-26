<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BrandsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('brands')->insert([
            ['name'=>'Mazda','descriptions'=>'Mazda có các mẫu xe nổi bật như Mazda 3, Mazda CX-5, Mazda CX-8.'],
            ['name'=>'Vingroup - VinFast','descriptions'=>'VinFast là hãng xe ô tô và xe máy điện của tập đoàn Vingroup, được thành lập vào năm 2017. VinFast nhanh chóng trở thành một trong những nhà sản xuất ô tô lớn tại Việt Nam và đã xuất khẩu xe sang các thị trường quốc tế.'],
            ['name'=>'BMW','descriptions'=>'BMW là một thương hiệu ô tô sang trọng nổi tiếng toàn cầu, với các mẫu xe như BMW 3 Series, BMW X5, BMW X6.'],
            ['name'=>'Peugeot','descriptions'=>'Peugeot là một thương hiệu ô tô đến từ Pháp, với các mẫu xe nổi bật tại Việt Nam như Peugeot 3008, Peugeot 5008.'],
            ['name'=>'Toyota','descriptions'=>'Là một trong những thương hiệu ô tô lớn nhất thế giới, Toyota có mặt tại Việt Nam từ rất lâu và có các mẫu xe phổ biến như Toyota Vios, Corolla Altis, Camry, Innova, Fortuner.'],
            ['name'=>'Mercedes','descriptions'=>'Mercedes-Benz là một thương hiệu ô tô cao cấp đến từ Đức, với các dòng xe như Mercedes-Benz C-Class, E-Class, GLC, GLE.'],
            ['name'=>'Nissan','descriptions'=>'Nissan cũng là thương hiệu Nhật Bản phổ biến tại Việt Nam với các mẫu xe như Nissan Sunny, Nissan X-Trail.']
        ]);
    }
}
