<?php
// app/Http/Controllers/FlockController.php

namespace App\Http\Controllers;

use App\Models\Flock;
use App\Models\HealthRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FlockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        $query = Flock::withCount('healthRecords')
            ->orderBy('created_at', 'DESC');

        // Apply filters if they exist
        if (request()->has('search') && !empty(request('search'))) {
            $query->where('name', 'like', '%' . request('search') . '%');
        }

        if (request()->has('type') && !empty(request('type'))) {
            $query->where('type', request('type'));
        }

        if (request()->has('status') && !empty(request('status'))) {
            $query->where('status', request('status'));
        }

        $flocks = $query->paginate(10);

        return Inertia::render('Flocks/Index', [
            'flocks' => $flocks,
            'filters' => request()->all(['search', 'type', 'status'])
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        return Inertia::render('Flocks/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:broiler,layer,breeder',
            'initial_count' => 'required|integer|min:1',
            'arrival_date' => 'required|date',
            'source' => 'required|string|max:255',
            'status' => 'required|in:active,sold,culled,completed',
            'notes' => 'nullable|string'
        ]);

        // Set current_count to initial_count for new flocks
        $validated['current_count'] = $validated['initial_count'];
        $validated['age_days'] = 0; // New flocks start at 0 days

        Flock::create($validated);

        return redirect()->route('flocks.create')
            ->with('success', 'Flock created successfully.');
    }

    /**
     * Display the specified resource.
     */
public function show(Flock $flock): Response
{
    $flock->load(['healthRecords' => function ($query) {
        $query->orderBy('record_date', 'DESC')->limit(30);
    }]);

    return Inertia::render('Flocks/Show', [
        'flock' => [
            'id' => $flock->id,
            'name' => $flock->name,
            'type' => $flock->type,
            'initial_count' => $flock->initial_count,
            'current_count' => $flock->current_count,
            'age_days' => $flock->age_days,
            'status' => $flock->status,
            'notes' => $flock->notes,
            'created_at' => $flock->created_at,
            'updated_at' => $flock->updated_at,

            // 👇 force it into a plain array
            'healthRecords' => $flock->healthRecords->values()->toArray(),
        ],
        'healthStats' => $this->calculateHealthStats($flock)
    ]);
}




    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Flock $flock): Response
    {
        return Inertia::render('Flocks/Edit', [
            'flock' => $flock
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Flock $flock): RedirectResponse
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'type' => 'required|in:broiler,layer,breeder',
        'current_count' => ['required','integer','min:0', function ($attribute, $value, $fail) use ($flock) {
            if ($value > $flock->initial_count) {
                $fail("The $attribute must be less than or equal to the initial count ({$flock->initial_count}).");
            }
        }],
        'status' => 'required|in:active,sold,culled,completed',
        'notes' => 'nullable|string'
    ]);

    $flock->update($validated);

   return redirect()->route('flocks.health-records.index', $flock->id);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Flock $flock): RedirectResponse
    {
        // Check if flock has related records before deleting
        if ($flock->healthRecords()->exists()) {
            return redirect()->back()
                ->with('error', 'Cannot delete flock with health records. Please delete the records first.');
        }

        $flock->delete();

        return redirect()->route('flocks.index')
            ->with('success', 'Flock deleted successfully.');
    }

    /**
     * Calculate health statistics for a flock.
     */
    private function calculateHealthStats(Flock $flock): array
    {
        $mortalityRate = 0;
        if ($flock->initial_count > 0) {
            $mortalityRate = (($flock->initial_count - $flock->current_count) / $flock->initial_count) * 100;
        }

        // Calculate average daily gain if we have weight data
        $avgDailyGain = 0;
        $weightRecords = HealthRecord::where('flock_id', $flock->id)
            ->whereNotNull('average_weight')
            ->orderBy('record_date', 'ASC')
            ->get();
            
        if ($weightRecords->count() >= 2) {
            $firstWeight = $weightRecords->first()->average_weight;
            $lastWeight = $weightRecords->last()->average_weight;
            $daysBetween = $weightRecords->first()->record_date->diffInDays($weightRecords->last()->record_date);
            
            if ($daysBetween > 0) {
                $avgDailyGain = ($lastWeight - $firstWeight) / $daysBetween;
            }
        }

        // Calculate feed conversion ratio if we have data
        $feedConversionRatio = 0;
        $totalFeed = HealthRecord::where('flock_id', $flock->id)->sum('feed_consumption');
        $totalWeightGain = $flock->current_count * $avgDailyGain * $flock->age_days;
        
        if ($totalWeightGain > 0) {
            $feedConversionRatio = $totalFeed / $totalWeightGain;
        }

        return [
            'mortality_rate' => round($mortalityRate, 2),
            'avg_daily_gain' => round($avgDailyGain, 2),
            'feed_conversion_ratio' => round($feedConversionRatio, 2)
        ];
    }
}