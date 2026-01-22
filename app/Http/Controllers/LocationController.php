<?php


namespace App\Http\Controllers;


use App\Models\Location;
use Illuminate\Http\Request;


class LocationController extends Controller
{
     public function index()
    {
        $location = Location::first();
        return view('admin.location.index', compact('location'));
    }


    public function edit()
    {
        $location = Location::first();
        return view('admin.location.edit', compact('location'));
    }


    public function update(Request $request)
{
    $request->validate([
        'name' => 'nullable|string|max:255',
        'latitude' => 'required|numeric|between:-90,90',
        'longitude' => 'required|numeric|between:-180,180',
        'radius' => 'required|integer|min:10|max:5000' // meter
    ]);


    $location = Location::first();
    $location->update($request->only('name', 'latitude', 'longitude', 'radius'));


    return redirect()->route('admin.location.index')
        ->with('success', 'Lokasi sekolah berhasil diperbarui melalui peta.');
}


}


