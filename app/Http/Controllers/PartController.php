<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PartController extends Controller
{
    public function create(Service $service): View
    {
        return view('parts.create', compact('service'));
    }

    public function store(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'part_name'   => 'required|string|max:255',
            'part_number' => 'nullable|string|max:100',
            'quantity'    => 'required|integer|min:1',
            'unit_price'  => 'required|numeric|min:0',
        ]);

        $service->parts()->create($validated);
        return redirect()->route('services.show', $service)
                         ->with('success', 'Part added successfully.');
    }

    public function edit(Service $service, Part $part): View
    {
        return view('parts.edit', compact('service', 'part'));
    }

    public function update(Request $request, Service $service, Part $part): RedirectResponse
    {
        $validated = $request->validate([
            'part_name'   => 'required|string|max:255',
            'part_number' => 'nullable|string|max:100',
            'quantity'    => 'required|integer|min:1',
            'unit_price'  => 'required|numeric|min:0',
        ]);

        $part->update($validated);
        return redirect()->route('services.show', $service)
                         ->with('success', 'Part updated successfully.');
    }

    public function destroy(Service $service, Part $part): RedirectResponse
    {
        $part->delete();
        return redirect()->route('services.show', $service)
                         ->with('success', 'Part removed successfully.');
    }
}