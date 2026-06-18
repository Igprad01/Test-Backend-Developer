<?php

namespace App\Http\Controllers;

use App\Models\Courier;
use App\Http\Requests\StoreCourierRequest;
use App\Http\Requests\UpdateCourierRequest;
use App\Http\Resources\CourierResource;
use App\Http\Resources\CourierCollection;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CourierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): CourierCollection
    {
        $query = Courier::query();

        // Search
        $query->search($request->input('search'));

        // Filter by level
        $query->filterByLevel($request->input('level'));

        // Sorting
        if ($request->input('sort') === 'latest') {
            $query->orderBy('created_at', 'desc');
        } else {
            $query->orderBy('name', 'asc'); // Default sorting
        }

        // Pagination
        $perPage = $request->input('per_page', 10);
        $couriers = $query->paginate($perPage);

        return new CourierCollection($couriers);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCourierRequest $request): JsonResponse
    {
        $courier = Courier::create($request->validated());

        return (new CourierResource($courier))
                ->response()
                ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Courier $courier): CourierResource
    {
        return new CourierResource($courier);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCourierRequest $request, Courier $courier): CourierResource
    {
        $courier->update($request->validated());

        return new CourierResource($courier);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Courier $courier): JsonResponse
    {
        $courier->delete(); // Assuming soft delete is desired based on migration choice

        return response()->json(null, 204);
    }
}
