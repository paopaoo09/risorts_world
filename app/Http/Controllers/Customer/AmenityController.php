<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Amenity;

class AmenityController extends Controller
{
    public function index()
    {
        $amenities = Amenity::query()
            ->orderBy('amenity_id')
            ->get();

        return view('customer.amenities.index', compact('amenities'));
    }
}
