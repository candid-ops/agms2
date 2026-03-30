<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = Customer::withCount('vehicles');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('id_number', 'like', "%{$search}%");
            });
        }

        $customers = $query->latest()->paginate(15)->withQueryString();
        return view('customers.index', compact('customers'));
    }

    public function create(): View
    {
        return view('customers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'phone'     => 'required|string|max:20|unique:customers,phone',
            'email'     => 'nullable|email|unique:customers,email',
            'id_number' => 'nullable|string|max:20|unique:customers,id_number',
            'address'   => 'nullable|string',
        ]);

        Customer::create($validated);
        return redirect()->route('customers.index')
                         ->with('success', 'Customer added successfully.');
    }

    public function show(Customer $customer): View
    {
        $customer->load(['vehicles.services.payments',
                         'vehicles.services.parts',
                         'vehicles.services.repairs']);
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'phone'     => 'required|string|max:20|unique:customers,phone,' . $customer->id,
            'email'     => 'nullable|email|unique:customers,email,' . $customer->id,
            'id_number' => 'nullable|string|max:20|unique:customers,id_number,' . $customer->id,
            'address'   => 'nullable|string',
        ]);

        $customer->update($validated);
        return redirect()->route('customers.show', $customer)
                         ->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();
        return redirect()->route('customers.index')
                         ->with('success', 'Customer deleted successfully.');
    }

    public function search(Request $request)
    {
        $results = Customer::where('phone', 'like', "%{$request->q}%")
            ->orWhere('name', 'like', "%{$request->q}%")
            ->with('vehicles')
            ->limit(10)
            ->get();

        return response()->json($results);
    }
}