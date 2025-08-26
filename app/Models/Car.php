<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'car_model_id',
        'year',
        'color',
        'run',
    ];

    public function carModel()
    {
        return $this->belongsTo(CarModel::class);
    }
}
