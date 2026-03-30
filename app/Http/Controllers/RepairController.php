<?php

namespace App\Http\Controllers;

use App\Models\Repair;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RepairController extends Controller
{
    public function create(Service $service): View
    {
        return view('repairs.create', compact('service'));
    }

    public function store(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'diagnosis'     => 'required|string',
            'repair_action' => 'required|string',
            'labour_cost'   => 'required|numeric|min:0',
            'status'        => 'required|in:Pending,In Progress,Completed',
            'technician'    => 'nullable|string|max:255',
        ]);

        $service->repairs()->create($validated);
        return redirect()->route('services.show', $service)
                         ->with('success', 'Repair record added.');
    }

    public function edit(Service $service, Repair $repair): View
    {
        return view('repairs.edit', compact('service', 'repair'));
    }

    public function update(Request $request, Service $service, Repair $repair): RedirectResponse
    {
        $validated = $request->validate([
            'diagnosis'     => 'required|string',
            'repair_action' => 'required|string',
            'labour_cost'   => 'required|numeric|min:0',
            'status'        => 'required|in:Pending,In Progress,Completed',
            'technician'    => 'nullable|string|max:255',
        ]);

        $repair->update($validated);
        return redirect()->route('services.show', $service)
                         ->with('success', 'Repair updated successfully.');
    }

    public function destroy(Service $service, Repair $repair): RedirectResponse
    {
        $repair->delete();
        return redirect()->route('services.show', $service)
                         ->with('success', 'Repair deleted successfully.');
    }
}