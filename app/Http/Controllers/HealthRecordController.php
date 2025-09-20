<?php
// app/Http/Controllers/HealthRecordController.php

namespace App\Http\Controllers;

use App\Models\Flock;
use App\Models\HealthRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HealthRecordController extends Controller
{
    /**
     * Display a listing of health records for a specific flock.
     */
    public function index(Flock $flock): Response
    {
        $healthRecords = $flock->healthRecords()
            ->orderBy('record_date', 'DESC')
            ->paginate(15);

        return Inertia::render('HealthRecords/Index', [
            'flock' => $flock,
            'healthRecords' => $healthRecords,
            'filters' => request()->all(['search'])
        ]);
    }

    /**
     * Store a newly created health record in storage.
     */
  public function store(Request $request, Flock $flock): RedirectResponse
{
    $validated = $request->validate([
        'record_date' => 'required|date',
        'mortality_count' => 'required|integer|min:0',
        'feed_consumption' => 'required|numeric|min:0',
        'average_weight' => 'nullable|numeric|min:0',
        'temperature' => 'nullable|numeric|min:0',
        'humidity' => 'nullable|numeric|min:0|max:100',
        'notes' => 'nullable|string|max:1000'
    ]);

    // Avoid duplicate
    $exists = HealthRecord::where('flock_id', $flock->id)
        ->where('record_date', $validated['record_date'])
        ->first();

    if ($exists) {
        return redirect()->back()->with('error', 'A health record already exists for this date.');
    }

    $flock->healthRecords()->create($validated);
    $flock->decrement('current_count', $validated['mortality_count']);

    return redirect()->route('flocks.show', $flock)
        ->with('success', 'Health record created successfully.');
}


    /**
     * Update the specified health record in storage.
     * Note: shallow route, no flock param needed for route.
     */
    public function update(Request $request, HealthRecord $healthRecord): RedirectResponse
    {
        $flock = $healthRecord->flock;

        $validated = $request->validate([
            'record_date' => 'required|date',
            'mortality_count' => 'required|integer|min:0',
            'feed_consumption' => 'required|numeric|min:0',
            'average_weight' => 'nullable|numeric|min:0',
            'temperature' => 'nullable|numeric|min:0',
            'humidity' => 'nullable|numeric|min:0|max:100',
            'notes' => 'nullable|string|max:1000'
        ]);

        // Avoid duplicate record for the same date
        $exists = HealthRecord::where('flock_id', $flock->id)
            ->where('record_date', $validated['record_date'])
            ->where('id', '!=', $healthRecord->id)
            ->first();

        if ($exists) {
            return redirect()->back()->with('error', 'Another health record already exists for this date.')->withInput();
        }

        // Adjust flock current count
        $mortalityDiff = $validated['mortality_count'] - $healthRecord->mortality_count;
        $healthRecord->update($validated);

        if ($mortalityDiff > 0) {
            $flock->decrement('current_count', $mortalityDiff);
        } elseif ($mortalityDiff < 0) {
            $flock->increment('current_count', abs($mortalityDiff));
        }

        return redirect()->route('flocks.health-records.index', $flock)
            ->with('success', 'Health record updated successfully.');
    }

    /**
     * Remove the specified health record from storage.
     * Note: shallow route, no flock param needed for route.
     */
    public function destroy(HealthRecord $healthRecord): RedirectResponse
    {
        $flock = $healthRecord->flock;

        $flock->increment('current_count', $healthRecord->mortality_count);
        $healthRecord->delete();

        return redirect()->route('flocks.health-records.index', $flock)
            ->with('success', 'Health record deleted successfully.');
    }
}
