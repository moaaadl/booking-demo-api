<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class BookingController extends Controller
{
    public function getServices()
    {
        $services = Service::where('actif_service', 1)->get();
        return response()->json($services);
    }
}
