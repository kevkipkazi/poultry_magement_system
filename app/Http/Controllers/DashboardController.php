<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Flock;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $flocks = Flock::all();
        
        $stats = [
            'total_flocks' => $flocks->count(),
            'active_flocks' => $flocks->where('status', 'active')->count(),
            'total_birds' => $flocks->sum('current_count'),
            'mortality_rate' => $flocks->avg('mortality_rate') ?? 0,
        ];
        
        // Sample activities - replace with real data from your application
        $recentActivities = [
            [
                'id' => 1,
                'content' => 'Created new broiler flock',
                'date' => '2h ago',
                'datetime' => now()->subHours(2)->toISOString(),
                'iconBackground' => 'bg-blue-500',
                'iconText' => 'C',
            ],
            [
                'id' => 2,
                'content' => 'Added health record for Flock #123',
                'date' => '4h ago',
                'datetime' => now()->subHours(4)->toISOString(),
                'iconBackground' => 'bg-green-500',
                'iconText' => 'H',
            ],
        ];
        
        // Sample health data - replace with real data from your application
        $healthData = [
            ['label' => 'Mon', 'value' => 45],
            ['label' => 'Tue', 'value' => 52],
            ['label' => 'Wed', 'value' => 48],
            ['label' => 'Thu', 'value' => 55],
            ['label' => 'Fri', 'value' => 50],
            ['label' => 'Sat', 'value' => 47],
            ['label' => 'Sun', 'value' => 53],
        ];
        
        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'recentActivities' => $recentActivities,
            'healthData' => $healthData,
        ]);
    }
}