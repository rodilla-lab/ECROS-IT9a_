<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');

        // Search Vehicles by name or plate
        $vehicles = Vehicle::where('name', 'like', "%{$q}%")
            ->orWhere('plate_number', 'like', "%{$q}%")
            ->get();

        // Search Customers by name or email
        $customers = User::where('name', 'like', "%{$q}%")
            ->orWhere('email', 'like', "%{$q}%")
            ->get();

        // Search Bookings by reference
        $bookings = Booking::where('reference', 'like', "%{$q}%")->get();

        return view('admin.search.results', compact('vehicles', 'customers', 'bookings', 'q'));
    }
}