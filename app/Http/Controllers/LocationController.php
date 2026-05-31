<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::withCount('assets')
            ->withSum('assets', 'quantity')
            ->orderBy('householder')
            ->orderBy('column')
            ->orderByRaw('CAST(row AS UNSIGNED)')
            ->get()
            ->groupBy('householder');

        return view('locations.index', compact('locations'));
    }

    /**
     * Add a single cell — returns JSON if AJAX
     */
    public function store(Request $request)
    {
        $request->validate([
            'householder' => 'required|string|max:20',
            'column'      => 'required|string|max:20',
            'row'         => 'required|string|max:20',
        ]);

        $h = strtoupper(trim($request->householder));
        $c = strtoupper(trim($request->column));
        $r = trim($request->row);

        $exists = Location::where('householder', $h)
            ->where('column', $c)
            ->where('row', $r)
            ->exists();

        if ($exists) {
            if ($request->expectsJson()) {
                return response()->json(['message' => "Location {$h}-{$c}{$r} already exists."], 422);
            }
            return back()->with('error', "Location {$h}-{$c}{$r} already exists.");
        }

        $location = Location::create(['householder' => $h, 'column' => $c, 'row' => $r]);

        if ($request->expectsJson()) {
            return response()->json([
                'message'    => "Location {$h}-{$c}{$r} added successfully.",
                'id'         => $location->id,
                'delete_url' => route('locations.destroy', $location),
            ]);
        }

        return back()->with('success', "Location {$h}-{$c}{$r} added successfully.");
    }

    /**
     * Bulk-create a full householder grid
     */
    public function storeHouseholder(Request $request)
    {
        $request->validate([
            'householder' => 'required|string|max:20',
            'columns'     => 'required|string',
            'rows'        => 'required|string',
        ]);

        $h       = strtoupper(trim($request->householder));
        $columns = array_map(fn($c) => strtoupper(trim($c)), explode(',', $request->columns));
        $rows    = array_map(fn($r) => trim($r), explode(',', $request->rows));

        $created = 0;
        $skipped = 0;

        foreach ($columns as $col) {
            foreach ($rows as $row) {
                if (empty($col) || empty($row)) continue;

                $exists = Location::where('householder', $h)
                    ->where('column', $col)
                    ->where('row', $row)
                    ->exists();

                if ($exists) { $skipped++; continue; }

                Location::create(['householder' => $h, 'column' => $col, 'row' => $row]);
                $created++;
            }
        }

        $msg = "Householder {$h} created with {$created} location(s).";
        if ($skipped > 0) $msg .= " {$skipped} already existed and were skipped.";

        return back()->with('success', $msg);
    }

    /**
     * Delete a single cell — returns JSON if AJAX
     */
    public function destroy(Location $location)
    {
        if ($location->assets()->count() > 0) {
            $msg = "Cannot delete \"{$location->name}\" — it is used by {$location->assets()->count()} asset(s).";
            if (request()->expectsJson()) {
                return response()->json(['message' => $msg], 422);
            }
            return back()->with('error', $msg);
        }

        $name = $location->name;
        $location->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => "Location {$name} deleted."]);
        }

        return back()->with('success', "Location {$name} deleted.");
    }

    /**
     * Delete all cells in a householder (skips any in use by assets)
     */
    public function destroyHouseholder(Request $request)
    {
        $request->validate(['householder' => 'required|string']);

        $h         = strtoupper(trim($request->householder));
        $locations = Location::where('householder', $h)->withCount('assets')->get();

        $deleted = 0;
        $skipped = 0;

        foreach ($locations as $location) {
            if ($location->assets_count > 0) { $skipped++; continue; }
            $location->delete();
            $deleted++;
        }

        $msg = "Deleted {$deleted} location(s) from {$h}.";
        if ($skipped > 0) $msg .= " {$skipped} were kept because they are in use by assets.";

        $flash = $deleted === 0 ? 'error' : ($skipped > 0 ? 'warning' : 'success');
        return back()->with($flash, $msg);
    }
}