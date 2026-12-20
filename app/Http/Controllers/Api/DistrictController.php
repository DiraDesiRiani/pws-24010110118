<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDistrictRequest;
use App\Http\Requests\UpdateDistrictRequest;
use App\Http\Resources\DistrictResource;
use App\Models\City;
use App\Models\District;
use Illuminate\Http\Response;

class DistrictController extends Controller
{
    public function index()
    {
        $districts = District::with('city')->get();

        return DistrictResource::collection($districts);
    }

    public function byCity(City $city)
    {
        return DistrictResource::collection($city->districts);
    }

    public function store(StoreDistrictRequest $request)
    {
        $district = District::create($request->validated());

        return (new DistrictResource($district))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(District $district)
    {
        return new DistrictResource($district->load('city'));
    }

    public function update(UpdateDistrictRequest $request, District $district)
    {
        $district->update($request->validated());

        return new DistrictResource($district);
    }

    public function destroy(District $district)
    {
        $district->delete();

        return response()->noContent();
    }

    public function restore(int $id)
    {
        $district = District::onlyTrashed()->findOrFail($id);

        if ($district->city()->withTrashed()->first()?->trashed()) {
            return response()->json([
                'message' => 'City is deleted.',
            ], Response::HTTP_CONFLICT);
        }

        $district->restore();

        return new DistrictResource($district);
    }
}