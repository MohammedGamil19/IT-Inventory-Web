@extends('layouts.admin')

@section('content')

{{-- KPI --}}
<div class="row mb-4">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner"><h3>{{ $totalAssets }}</h3><p>Total Assets</p></div>
            <div class="icon opacity-50"><i class="fas fa-layer-group"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner"><h3>{{ $byCategory->count() }}</h3><p>Categories</p></div>
            <div class="icon opacity-50"><i class="fas fa-tags"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $byCondition->firstWhere('name', 'Good')?->assets_sum_quantity ?? 0 }}</h3>
                <p>Good Condition</p>
            </div>
            <div class="icon opacity-50"><i class="fas fa-check-circle"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $byCondition->firstWhere('name', 'Damaged')?->assets_sum_quantity ?? 0 }}</h3>
                <p>Damaged Assets</p>
            </div>
            <div class="icon opacity-50"><i class="fas fa-tools"></i></div>
        </div>
    </div>
</div>

<div class="row">

    {{-- By Category --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header">
                <h3 class="card-title mb-0">
                    <i class="fas fa-tags mr-1 text-info"></i> Assets by Category
                </h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead><tr><th>Category</th><th class="text-right">Quantity</th><th class="text-right">Share</th></tr></thead>
                    <tbody>
                    @forelse($byCategory as $cat)
                        <tr>
                            <td>{{ $cat->name }}</td>
                            <td class="text-right">{{ number_format($cat->assets_sum_quantity) }}</td>
                            <td class="text-right">
                                {{ $totalAssets > 0 ? round($cat->assets_sum_quantity / $totalAssets * 100, 1) : 0 }}%
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">No data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- By Condition --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header">
                <h3 class="card-title mb-0">
                    <i class="fas fa-heartbeat mr-1 text-success"></i> Assets by Condition
                </h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead><tr><th>Condition</th><th class="text-right">Quantity</th><th class="text-right">Share</th></tr></thead>
                    <tbody>
                    @forelse($byCondition as $cond)
                        @php
                            $badge = match(strtolower($cond->name)) {
                                'good'    => 'success',
                                'new'     => 'primary',
                                'damaged' => 'danger',
                                default   => 'secondary',
                            };
                        @endphp
                        <tr>
                            <td><span class="badge badge-{{ $badge }}">{{ $cond->name }}</span></td>
                            <td class="text-right">{{ number_format($cond->assets_sum_quantity) }}</td>
                            <td class="text-right">
                                {{ $totalAssets > 0 ? round($cond->assets_sum_quantity / $totalAssets * 100, 1) : 0 }}%
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">No data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- By Location (top 10) --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header">
                <h3 class="card-title mb-0">
                    <i class="fas fa-map-marker-alt mr-1 text-warning"></i> Top Locations by Quantity
                </h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead><tr><th>Location</th><th class="text-right">Assets</th><th class="text-right">Qty</th></tr></thead>
                    <tbody>
                    @forelse($byLocation->take(10) as $loc)
                        <tr>
                            <td>{{ $loc->name }}</td>
                            <td class="text-right">{{ $loc->assets_count }}</td>
                            <td class="text-right">{{ number_format($loc->assets_sum_quantity) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">No data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Recent Assets --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header">
                <h3 class="card-title mb-0">
                    <i class="fas fa-clock mr-1 text-primary"></i> Recently Added Assets
                </h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead><tr><th>Asset</th><th>Category</th><th class="text-right">Qty</th><th>Added</th></tr></thead>
                    <tbody>
                    @forelse($recentAssets as $asset)
                        <tr>
                            <td>{{ $asset->asset_name }}</td>
                            <td>{{ $asset->category->name ?? '—' }}</td>
                            <td class="text-right">{{ $asset->quantity }}</td>
                            <td>{{ $asset->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No assets yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
