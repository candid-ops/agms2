<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $query = Service::with(['vehicle.customer'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('vehicle', function ($q) use ($search) {
                $q->where('registration_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', fn($q) => $q->where('name', 'like', "%{$search}%"));
            });
        }

        $services = $query->paginate(15);
        return view('services.index', compact('services'));
    }

    public function create(Request $request): View
    {
        $vehicles = Vehicle::with('customer')->orderBy('registration_number')->get();
        $selectedVehicle = $request->vehicle_id
            ? Vehicle::with('customer')->find($request->vehicle_id)
            : null;
        return view('services.create', compact('vehicles', 'selectedVehicle'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'vehicle_id'           => 'required|exists:vehicles,id',
            'driver_name'          => 'nullable|string|max:255',
            'driver_phone'         => 'nullable|string|max:20',
            'service_type'         => 'required|in:Regular,Full',
            'current_mileage'      => 'required|integer|min:0',
            'next_service_mileage' => 'nullable|integer|min:0',
            'next_service_date'    => 'nullable|date',
            'notes'                => 'nullable|string',
        ]);

        $service = Service::create($validated);
        return redirect()->route('services.show', $service)
                         ->with('success', 'Service entry created.');
    }

    public function show(Service $service): View
    {
        $service->load(['vehicle.customer', 'checklist',
                        'parts', 'repairs', 'payments']);
        return view('services.show', compact('service'));
    }

    public function edit(Service $service): View
    {
        $vehicles = Vehicle::with('customer')->orderBy('registration_number')->get();
        return view('services.edit', compact('service', 'vehicles'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'vehicle_id'           => 'required|exists:vehicles,id',
            'driver_name'          => 'nullable|string|max:255',
            'driver_phone'         => 'nullable|string|max:20',
            'service_type'         => 'required|in:Regular,Full',
            'current_mileage'      => 'required|integer|min:0',
            'next_service_mileage' => 'nullable|integer|min:0',
            'next_service_date'    => 'nullable|date',
            'status'               => 'required|in:Pending,In Progress,Completed,Cancelled',
            'notes'                => 'nullable|string',
        ]);

        $service->update($validated);
        return redirect()->route('services.show', $service)
                         ->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();
        return redirect()->route('services.index')
                         ->with('success', 'Service record deleted.');
    }
}