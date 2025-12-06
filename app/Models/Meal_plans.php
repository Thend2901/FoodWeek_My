<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meal_plans extends Model
{
    protected $table = 'meal_plans'; // Tên bảng
    protected $primaryKey = 'meal_plan_id'; // Khóa chính

    protected $fillable = [
        'plan_date', // Ngày ăn (Ví dụ: 2025-11-24)
        'meal_time', // Giờ ăn (Có thể để giống plan_date nếu không cần giờ cụ thể)
        'slot_type', // Loại bữa: 'Breakfast', 'Lunch', 'Dinner'
        'user_id',
        'dish_id'
    ];

    // Tạo liên kết với bảng dishes để lấy tên món ăn sau này
    public function dish()
    {
        return $this->belongsTo(Dishes::class, 'dish_id', 'dish_id');
    }
}
