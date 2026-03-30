<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Vehicle::with('customer');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('registration_number', 'like', "%{$search}%")
                  ->orWhere('make', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%")
                  ->orWhereHas('customer', fn($q) => $q->where('name', 'like', "%{$search}%"));
            });
        }

        $vehicles = $query->latest()->paginate(15)->appends($request->query());
        return view('vehicles.index', compact('vehicles'));
    }

    public function create(Request $request): View
    {
        $customers = Customer::orderBy('name')->get();
        $selectedCustomer = $request->customer_id
            ? Customer::find($request->customer_id)
            : null;
        return view('vehicles.create', compact('customers', 'selectedCustomer'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id'         => 'required|exists:customers,id',
            'registration_number' => 'required|string|max:20|unique:vehicles,registration_number',
            'make'                => 'required|string|max:100',
            'model'               => 'required|string|max:100',
            'year'                => 'required|integer|min:1960|max:' . (date('Y') + 1),
            'color'               => 'nullable|string|max:50',
            'engine_number'       => 'nullable|string|max:50',
            'chassis_number'      => 'nullable|string|max:50',
            'fuel_type'           => 'required|in:Petrol,Diesel,Electric,Hybrid',
        ]);

        $vehicle = Vehicle::create($validated);
        return redirect()->route('vehicles.show', $vehicle)
                         ->with('success', 'Vehicle registered successfully.');
    }

    public function show(Vehicle $vehicle): View
    {
        $vehicle->load(['customer', 'services.payments',
                        'services.parts', 'services.repairs']);
        return view('vehicles.show', compact('vehicle'));
    }

    public function edit(Vehicle $vehicle): View
    {
        $customers = Customer::orderBy('name')->get();
        return view('vehicles.edit', compact('vehicle', 'customers'));
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id'         => 'required|exists:customers,id',
            'registration_number' => 'required|string|max:20|unique:vehicles,registration_number,' . $vehicle->id,
            'make'                => 'required|string|max:100',
            'model'               => 'required|string|max:100',
            'year'                => 'required|integer|min:1960|max:' . (date('Y') + 1),
            'color'               => 'nullable|string|max:50',
            'engine_number'       => 'nullable|string|max:50',
            'chassis_number'      => 'nullable|string|max:50',
            'fuel_type'           => 'required|in:Petrol,Diesel,Electric,Hybrid',
        ]);

        $vehicle->update($validated);
        return redirect()->route('vehicles.show', $vehicle)
                         ->with('success', 'Vehicle updated successfully.');
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        $vehicle->delete();
        return redirect()->route('vehicles.index')
                         ->with('success', 'Vehicle removed successfully.');
    }
}