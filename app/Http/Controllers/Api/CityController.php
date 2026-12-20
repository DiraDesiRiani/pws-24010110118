<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCityRequest;
use App\Http\Requests\UpdateCityRequest;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;
use Illuminate\Http\Response;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::with('province')->get();

        return CityResource::collection($cities);
    }

    public function byProvince(Province $province)
    {
        return CityResource::collection($province->cities);
    }

    public function store(StoreCityRequest $request)
    {
        $city = City::create($request->validated());

        return (new CityResource($city))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(City $city)
    {
        return new CityResource($city->load('province'));
    }

    public function update(UpdateCityRequest $request, City $city)
    {
        $city->update($request->validated());

        return new CityResource($city);
    }

    public function destroy(City $city)
    {
        if ($city->districts()->exists()) {
            return response()->json([
                'message' => 'Cannot delete city with existing districts.',
            ], Response::HTTP_CONFLICT);
        }

        $city->delete();

        return response()->noContent();
    }

    public function restore(int $id)
    {
        $city = City::onlyTrashed()->findOrFail($id);

        if ($city->province()->withTrashed()->first()?->trashed()) {
            return response()->json([
                'message' => 'Province is deleted.',
            ], Response::HTTP_CONFLICT);
        }

        $city->restore();

        return new CityResource($city);
    }
}