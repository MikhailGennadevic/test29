<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CarModel;
use App\Http\Resources\CarModelResource;
use App\Models\Car;
use App\Models\CarModel as ModelsCarModel;
use Illuminate\Http\Request;

class CarModelController extends Controller
{
    public function index(Request $request)
    {
        $models = ModelsCarModel::with('carBrand')->get();
        return CarModelResource::collection($models);
    }
}
