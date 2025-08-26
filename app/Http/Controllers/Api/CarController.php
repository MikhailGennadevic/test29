<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\carIndexRequest;
use App\Http\Requests\carRequest;
use App\Http\Requests\carUpdateRequest;
use App\Http\Resources\CarResource;
use App\Models\Car;
use Illuminate\Database\Eloquent\Casts\Json;
use Illuminate\Http\Request;
use Illuminate\Support\Js;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $cars = Car::with('carModel.carBrand')
            ->where('user_id', $user->id)
            ->get();

        return CarResource::collection($cars);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CarRequest $request)
    {
        $data = array_merge($request->all(), ['user_id' => $request->user()->id]);
        $car = Car::create($data);
        return new CarResource($car);
    }

    /**
     * Display the specified resource.
     */
    public function show(Car $car, Request $request)
    {
        if ($car->user_id !== $request->user()->id) {
            abort(403);
        }
        return new CarResource($car);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CarRequest $request, car $car)
    {
        if ($car->user_id !== $request->user()->id) {
            abort(403);
        }
        $car->update($request->all());

        return $car;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car, Request $request)
    {
        if ($car->user_id !== $request->user()->id) {
            abort(403);
        }
        $car->delete();

        return response()->noContent();
    }
}
