<?php

namespace App\Http\Controllers\Property;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Estate\Property;
use App\Http\Resources\Property\PropertyResource;

class PropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //t

        try {
            $data = Property::orderBy('id', 'asc')->with('photos')->get();

             return response()->json([
                'data'=> $data,
             ]);
            // return api_response(true, 'Liste des Hotes',PropertyResource::collection($data));
        } catch (\Exception $e) {
            // Log::debug($e->getMessage());
            // return api_response(false, 'Une erreur est survenue lors de la recuperation des données', $e->getMessage(), 500);
        }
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
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }


    public function getFeactureParcel() {

        try {
            $parcels = Property::has('parcelDetails')->with('parcelDetails', 'photos')->get();
            return api_response(true, 'Liste des Hotes',PropertyResource::collection($parcels));


            
            // return api_response(true, 'Liste des Hotes', HostResource::collection($hosts));
        } catch (\Exception $e) {
            return api_response(false, 'Une erreur est survenue lors de la recuperation des données', $e->getMessage(), 500);
        }
    }



    public function getFeactureImo() {

        try {
            $housing = Property::has('housingDetails')->with('housingDetails', 'photos')->get();
            return api_response(true, 'Liste des Hotes',PropertyResource::collection($housing));


            
            // return api_response(true, 'Liste des Hotes', HostResource::collection($hosts));
        } catch (\Exception $e) {
            return api_response(false, 'Une erreur est survenue lors de la recuperation des données', $e->getMessage(), 500);
        } 
    }
}
