<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Receiving;
use App\Models\Supplier;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_receiving' => Receiving::where('is_active', true)->count(),
            'draft_receiving' => Receiving::where('is_active', true)->where('status', 'draft')->count(),
            'submitted_receiving' => Receiving::where('is_active', true)
            ->where('status', 'submitted')
            ->whereDate('created_at', today())
            ->count(),
            'total_suppliers' => Supplier::where('is_active', true)->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}