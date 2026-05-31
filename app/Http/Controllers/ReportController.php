<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Condition;
use App\Models\Location;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $totalAssets = Asset::sum('quantity');

        $byCategory = Category::withSum('assets', 'quantity')
            ->get()
            ->filter(fn ($c) => ($c->assets_sum_quantity ?? 0) > 0)
            ->sortByDesc('assets_sum_quantity')
            ->values();

        $byCondition = Condition::withSum('assets', 'quantity')
            ->get()
            ->filter(fn ($c) => ($c->assets_sum_quantity ?? 0) > 0)
            ->sortByDesc('assets_sum_quantity')
            ->values();

        $byLocation = Location::withSum('assets', 'quantity')
            ->withCount('assets')
            ->get()
            ->filter(fn ($l) => ($l->assets_sum_quantity ?? 0) > 0)
            ->sortByDesc('assets_sum_quantity')
            ->values();

        $recentAssets = Asset::with(['category', 'condition', 'location'])
            ->latest()
            ->limit(10)
            ->get();

        return view('reports.index', compact(
            'totalAssets', 'byCategory', 'byCondition', 'byLocation', 'recentAssets'
        ));
    }
}
