<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VehicleController extends Controller
{
    public function create()
    {
        return view('admin.vehicles.create');
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'plate_number' => 'required|string|unique:vehicles,plate_number',
        'description' => 'nullable|string',
        'battery_capacity' => 'required|numeric',
        'max_range' => 'required|numeric',
        'odometer_km' => 'required|numeric',
        'daily_rate' => 'required|numeric',
        'location_zone' => 'required|string',
        'vehicle_photo' => 'required|image|max:2048',
    ]);

    $path = $request->file('vehicle_photo')->store('vehicles', 'public');

    Vehicle::create([
        'name' => $validated['name'],
        'plate_number' => $validated['plate_number'],
        'description' => $validated['description'],
        'battery_capacity_kwh' => $validated['battery_capacity'],
        'estimated_range_km' => $validated['max_range'],
        'odometer_km' => $validated['odometer_km'],
        'daily_rate' => $validated['daily_rate'],
        'location_zone' => $validated['location_zone'],
        'image_url' => $path,
        
        // These fields exist in your Model, so we must provide values
        'connector_type' => 'CCS2',    
        'brand' => 'Generic', // Or parse from name
        'model' => 'Electric',
        'year' => date('Y'),
        'status' => 'available',
        'battery_soc' => 100,
        'battery_health' => 100,
        'per_km_rate' => 5.00, // Default rate
        'energy_rate' => 2.50, // Default rate
    ]);

    return redirect()->route('fleet.index')->with('success', 'Vehicle added!');
}
}