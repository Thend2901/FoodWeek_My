<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MealType extends Model
{
    protected $table ='meal_types';
    protected $primaryKey = 'id';
    protected $fillable = [
        'type_name',
        'slug',
    ];

    public function categories(){
        return $this->hasMany((Category::class), 'mytypeid', 'id'); // mối quan hệ 1-n với bảng categories('mytypeid' khoa ngoai) (id laf khoas chin)
    }
}