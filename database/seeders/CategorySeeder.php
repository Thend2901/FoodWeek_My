<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Tắt kiểm tra khóa ngoại
        Schema::disableForeignKeyConstraints();

        // 2. Thực hiện Truncate các bảng
        DB::table('dishes')->truncate();

        // 3. Bật lại kiểm tra khóa ngoại
        Schema::enableForeignKeyConstraints();
    }
}
