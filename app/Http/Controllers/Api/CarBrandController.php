<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CarBrandResource;
use App\Models\CarBrand as ModelsCarBrand;
use Illuminate\Http\Request;

class CarBrandController extends Controller
{

    public function index(Request $request)
    {
        $brands = ModelsCarBrand::all();
        return CarBrandResource::collection($brands);
    }
}
