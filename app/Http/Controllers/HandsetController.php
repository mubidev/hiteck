<?php

namespace App\Http\Controllers;

use App\Events\HandsetViewedEvent;
use App\Http\Requests\HandsetsRequest as HandsetRequest;
use App\Http\Resources\HandsetResource;
use App\Models\Handset;
use Illuminate\Http\Request;

class HandsetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(HandsetRequest $request)
    {
        $query = Handset::query();

        // Apply brand filter
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('brand')) {
            $query->byBrand($request->brand);
        }

        // Apply price filters
        if ($request->filled('price_min')) {
            $query->minPrice($request->price_min);
        }

        if ($request->filled('price_max')) {
            $query->maxPrice($request->price_max);
        }

        // Apply features filter
        if ($request->filled('features')) {
            $features = explode(',', $request->features);
            $query->where(function ($query) use ($features) {
                foreach ($features as $feature) {
                    $query->orWhereJsonContains('features', $feature);
                }
            });
        }

        // Get per page value with default
        $perPage = $request->get('per_page', 10);

        $handsets = $query->paginate($perPage);
        // HandsetViewedEvent::dispatch($handsets->items());
        return new HandsetResource($handsets);
    }

    public function showHandsets()
    {
        return view('handsets');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Handset $handset)
    {
        return view('handsets');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Handset $handset)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Handset $handset)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Handset $handset)
    {
        //
    }
}
