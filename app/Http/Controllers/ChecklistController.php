<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceChecklist;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ChecklistController extends Controller
{
    public function edit(Service $service): View
    {
        $checklist = $service->checklist
            ?? new ServiceChecklist(['service_id' => $service->id]);
        $groups = ServiceChecklist::checklistItems();
        return view('checklists.edit', compact('service', 'checklist', 'groups'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $allItems = array_merge(...array_values(ServiceChecklist::checklistItems()));

        $fields = array_merge(
            ['service_id' => $service->id, 'notes' => $request->notes],
            collect($allItems)
                ->mapWithKeys(fn($item) => [$item => $request->boolean($item)])
                ->toArray()
        );

        $service->checklist()->updateOrCreate(
            ['service_id' => $service->id],
            $fields
        );

        return redirect()->route('services.show', $service)
                         ->with('success', 'Checklist saved successfully.');
    }
}