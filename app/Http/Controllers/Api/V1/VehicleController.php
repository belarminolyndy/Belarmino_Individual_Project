<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;

class VehicleController extends Controller
{
    /**
     * GET /api/v1/vehicles
     * Returns every vehicle (pagination and filters come in later steps).
     */
    public function index()
    {
        return Vehicle::all();
    }
}