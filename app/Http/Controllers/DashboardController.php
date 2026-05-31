<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Condition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAssets = Asset::sum('quantity');

        $damagedAssets = Asset::whereHas('condition', fn($q) =>
            $q->where('name', 'Damaged')
        )->sum('quantity');

        $goodAssets = Asset::whereDoesntHave('condition', fn($q) =>
            $q->where('name', 'Damaged')
        )->sum('quantity');

        $categories = Category::count();

        [$trendLabels, $trendData] = $this->getTrendData(null);
        $categoryData  = $this->getCategoryData(null);
        $conditionData = $this->getConditionData(null);

        return view('dashboard', compact(
            'totalAssets', 'goodAssets', 'damagedAssets', 'categories',
            'trendLabels', 'trendData', 'categoryData', 'conditionData'
        ));
    }

    public function charts(Request $request)
    {
        $days = (int) $request->get('days', 0);
        $only = $request->get('only');
        $from = $days > 0 ? now()->subDays($days)->startOfDay() : null;

        $response = [];

        if (!$only || $only === 'trend') {
            [$labels, $data] = $this->getTrendData($from);
            $response['trend_labels'] = $labels;
            $response['trend_data']   = $data;
        }

        if (!$only || $only === 'category') {
            $cat = $this->getCategoryData($from);
            $response['category_labels'] = $cat->keys()->values()->all();
            $response['category_data']   = $cat->values()->values()->all();
        }

        if (!$only || $only === 'condition') {
            $cond = $this->getConditionData($from);
            $response['condition_labels'] = $cond->keys()->values()->all();
            $response['condition_data']   = $cond->values()->values()->all();
        }

        return response()->json($response);
    }

    private function getTrendData($from): array
    {
        $tz     = config('app.timezone', 'UTC');
        $offset = now()->format('P'); // e.g. +07:00

        // Baseline: assets created before the filter window
        $baseline = $from
            ? (int) Asset::where('created_at', '<', $from)->sum('quantity')
            : 0;

        // Use time offset instead of CONVERT_TZ (avoids MySQL timezone table requirement)
        $dailyTotals = Asset::when($from, fn($q) => $q->where('created_at', '>=', $from))
            ->whereNotNull('created_at')
            ->selectRaw(
                "DATE(created_at + INTERVAL ? HOUR) as day, SUM(quantity) as total",
                [now()->utcOffset() / 60]
            )
            ->groupBy('day')
            ->orderBy('day')
            ->pluck('total', 'day');

        $running = $baseline;
        $labels  = [];
        $data    = [];

        foreach ($dailyTotals as $day => $total) {
            $running  += (int) $total;
            $labels[]  = $day;
            $data[]    = $running;
        }

        return [$labels, $data];
    }

    private function getCategoryData($from)
    {
        return Category::join('assets', 'categories.id', '=', 'assets.category_id')
            ->when($from, fn($q) => $q->where('assets.created_at', '>=', $from))
            ->select('categories.name', DB::raw('SUM(assets.quantity) as total'))
            ->groupBy('categories.id', 'categories.name')
            ->having('total', '>', 0)
            ->orderByDesc('total')
            ->pluck('total', 'categories.name');
    }

    private function getConditionData($from)
    {
        return Condition::join('assets', 'conditions.id', '=', 'assets.condition_id')
            ->when($from, fn($q) => $q->where('assets.created_at', '>=', $from))
            ->select('conditions.name', DB::raw('SUM(assets.quantity) as total'))
            ->groupBy('conditions.id', 'conditions.name')
            ->having('total', '>', 0)
            ->orderByDesc('total')
            ->pluck('total', 'conditions.name');
    }
}