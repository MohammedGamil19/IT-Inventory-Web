<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAssetRequest;
use App\Models\Asset;
use App\Models\AssetLog;
use App\Models\Category;
use App\Models\Condition;
use App\Models\Location;
use Illuminate\Support\Facades\Auth;

class AssetController extends Controller
{
    /**
     * Display a listing of assets (using the Livewire component view)
     */
    public function index()
    {
        return view('assets.index');
    }

    /**
     * Show the form for creating a new asset
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $conditions = Condition::orderBy('name')->get();
        $locations = Location::orderBy('householder')
                ->orderBy('column')
                ->orderByRaw('CAST(row AS UNSIGNED)')
                ->get()
                ->groupBy('householder');

        return view('assets.create', compact('categories', 'conditions', 'locations'));
    }

    /**
     * Store a newly created asset in database
     */
    public function store(StoreAssetRequest $request)
    {
        $asset = Asset::create([
            'asset_name'   => $request->asset_name,
            'category_id'  => $request->category_id,
            'quantity'     => $request->quantity,
            'condition_id' => $request->condition_id,
            'location_id'  => $request->location_id,
            'notes'        => $request->notes,
        ]);

        AssetLog::create([
            'asset_id' => $asset->id,
            'user_id'  => Auth::id(),
            'action'   => 'created asset',
        ]);

        return redirect()
            ->route('assets.index')
            ->with('success', 'Asset added successfully');
    }

    /**
     * Show asset logs
     */
    public function logs(Asset $asset)
    {
        $logs = $asset->logs()->with('user')->latest()->get();
        return view('assets.logs', compact('asset', 'logs'));
    }

}