@extends('layouts.admin')

@section('content')

<!-- ===== KPI CARDS ===== -->
<div class="row mb-4">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner"><h3>{{ $totalAssets }}</h3><p>Total Assets</p></div>
            <div class="icon opacity-50"><i class="fas fa-layer-group"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner"><h3>{{ $goodAssets }}</h3><p>Good Condition</p></div>
            <div class="icon opacity-50"><i class="fas fa-check-circle"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner"><h3>{{ $damagedAssets }}</h3><p>Damaged Assets</p></div>
            <div class="icon opacity-50"><i class="fas fa-tools"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner"><h3>{{ $categories }}</h3><p>Asset Categories</p></div>
            <div class="icon opacity-50"><i class="fas fa-tags"></i></div>
        </div>
    </div>
</div>

<!-- ===== CHARTS ===== -->
<div class="row">

    <!-- Line Chart -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">
                    <i class="fas fa-chart-line mr-1 text-primary"></i> Asset Growth Over Time
                </h3>
                <div class="chart-filter-group" data-chart="trend">
                    <button class="btn btn-xs chart-btn" data-days="7">7d</button>
                    <button class="btn btn-xs chart-btn" data-days="30">30d</button>
                    <button class="btn btn-xs chart-btn" data-days="90">90d</button>
                    <button class="btn btn-xs chart-btn active" data-days="0">All</button>
                </div>
            </div>
            <div class="card-body" style="position:relative; height:255px;">
                <canvas id="assetTrendChart"></canvas>
                <div id="trendEmpty" class="chart-empty" style="display:none;">
                    <p class="text-muted mb-0"><i class="fas fa-inbox mr-2"></i>No data for this period.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Donut Chart -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">
                    <i class="fas fa-chart-pie mr-1 text-info"></i> Assets by Condition
                </h3>
                <div class="chart-filter-group" data-chart="condition">
                    <button class="btn btn-xs chart-btn" data-days="7">7d</button>
                    <button class="btn btn-xs chart-btn" data-days="30">30d</button>
                    <button class="btn btn-xs chart-btn" data-days="90">90d</button>
                    <button class="btn btn-xs chart-btn active" data-days="0">All</button>
                </div>
            </div>
            <div class="card-body" style="position:relative; height:255px;">
                <canvas id="conditionChart"></canvas>
                <div id="conditionEmpty" class="chart-empty" style="display:none;">
                    <p class="text-muted mb-0"><i class="fas fa-inbox mr-2"></i>No data for this period.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bar Chart -->
    <div class="col-md-6 mt-3">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">
                    <i class="fas fa-chart-bar mr-1 text-primary"></i> Assets by Category
                </h3>
                <div class="chart-filter-group" data-chart="category">
                    <button class="btn btn-xs chart-btn" data-days="7">7d</button>
                    <button class="btn btn-xs chart-btn" data-days="30">30d</button>
                    <button class="btn btn-xs chart-btn" data-days="90">90d</button>
                    <button class="btn btn-xs chart-btn active" data-days="0">All</button>
                </div>
            </div>
            <div class="card-body" style="position:relative; height:255px;">
                <canvas id="categoryChart"></canvas>
                <div id="categoryEmpty" class="chart-empty" style="display:none;">
                    <p class="text-muted mb-0"><i class="fas fa-inbox mr-2"></i>No data for this period.</p>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
    .chart-filter-group { display:flex; gap:4px; }
    .chart-btn {
        padding: 2px 10px;
        font-size: 0.72rem;
        font-weight: 600;
        border-radius: 20px;
        border: 1.5px solid #007bff;
        color: #007bff;
        background: transparent;
        cursor: pointer;
        transition: all .15s;
        line-height: 1.6;
    }
    .chart-btn:hover  { background: #e8f0fe; }
    .chart-btn.active { background: #007bff; color: #fff; }
    /* Empty state: centered absolutely so it never sits beside the canvas */
    .chart-empty {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>

@endsection

@section('scripts')
<script>
var namedColors = { 'new':'#28a745','used':'#17a2b8','damaged':'#dc3545','good':'#20c997','fair':'#ffc107','poor':'#fd7e14' };
var autoPalette = ['#4e79a7','#f28e2b','#e15759','#76b7b2','#59a14f','#edc949','#af7aa1','#ff9da7','#9c755f','#bab0ac'];

function getColors(labels) {
    var i = 0;
    return labels.map(function(l) { return namedColors[l.toLowerCase()] || autoPalette[i++ % autoPalette.length]; });
}

var trendChart = null, categoryChart = null, conditionChart = null;

function showCanvas(canvasId, emptyId) {
    document.getElementById(canvasId).style.display = 'block';
    document.getElementById(emptyId).style.display  = 'none';
}
function showEmpty(canvasId, emptyId) {
    document.getElementById(canvasId).style.display = 'none';
    document.getElementById(emptyId).style.display  = 'flex';
}

// ── Trend ─────────────────────────────────────────────────────
function buildTrend(labels, data) {
    if (!labels.length) {
        if (trendChart) { trendChart.destroy(); trendChart = null; }
        showEmpty('assetTrendChart', 'trendEmpty'); return;
    }
    showCanvas('assetTrendChart', 'trendEmpty');
    if (trendChart) {
        trendChart.data.labels = labels;
        trendChart.data.datasets[0].data = data;
        trendChart.update();
    } else {
        trendChart = new Chart(document.getElementById('assetTrendChart'), {
            type: 'line',
            data: { labels: labels, datasets: [{ label: 'Total Assets', data: data,
                borderColor: '#007bff', backgroundColor: 'rgba(0,123,255,0.12)',
                borderWidth: 2, lineTension: 0.4, fill: true,
                pointRadius: 4, pointHoverRadius: 6, pointBackgroundColor: '#007bff' }]},
            options: {
                responsive: true, maintainAspectRatio: false, legend: { display: false },
                tooltips: { callbacks: { label: function(i) { return ' ' + i.yLabel + ' total assets'; }}},
                scales: {
                    yAxes: [{ ticks: { beginAtZero: true, precision: 0 }, gridLines: { color: 'rgba(0,0,0,0.05)' }}],
                    xAxes: [{ gridLines: { display: false }}]
                }
            }
        });
    }
}

// ── Category ──────────────────────────────────────────────────
function buildCategory(labels, data) {
    if (!labels.length) {
        if (categoryChart) { categoryChart.destroy(); categoryChart = null; }
        showEmpty('categoryChart', 'categoryEmpty'); return;
    }
    showCanvas('categoryChart', 'categoryEmpty');
    var colors = getColors(labels);
    if (categoryChart) {
        categoryChart.data.labels = labels;
        categoryChart.data.datasets[0].data = data;
        categoryChart.data.datasets[0].backgroundColor = colors;
        categoryChart.update();
    } else {
        categoryChart = new Chart(document.getElementById('categoryChart'), {
            type: 'bar',
            data: { labels: labels, datasets: [{ data: data, backgroundColor: colors, borderWidth: 0 }]},
            options: {
                responsive: true, maintainAspectRatio: false, legend: { display: false },
                tooltips: { callbacks: { label: function(i) { return ' ' + i.yLabel + ' items'; }}},
                scales: {
                    yAxes: [{ ticks: { beginAtZero: true, precision: 0 }, gridLines: { color: 'rgba(0,0,0,0.05)' }}],
                    xAxes: [{ gridLines: { display: false }}]
                }
            }
        });
    }
}

// ── Condition ─────────────────────────────────────────────────
function buildCondition(labels, data) {
    if (!labels.length) {
        if (conditionChart) { conditionChart.destroy(); conditionChart = null; }
        showEmpty('conditionChart', 'conditionEmpty'); return;
    }
    showCanvas('conditionChart', 'conditionEmpty');
    var colors = getColors(labels);
    if (conditionChart) {
        conditionChart.data.labels = labels;
        conditionChart.data.datasets[0].data = data;
        conditionChart.data.datasets[0].backgroundColor = colors;
        conditionChart.update();
    } else {
        conditionChart = new Chart(document.getElementById('conditionChart'), {
            type: 'doughnut',
            data: { labels: labels, datasets: [{ data: data, backgroundColor: colors, borderWidth: 2, borderColor: '#fff' }]},
            options: {
                responsive: true, maintainAspectRatio: false, cutoutPercentage: 60,
                legend: { position: 'bottom', labels: { padding: 16, usePointStyle: true, fontSize: 13 }},
                tooltips: { callbacks: { label: function(item, data) {
                    var total = data.datasets[0].data.reduce(function(a,b){return a+b;},0);
                    var val   = data.datasets[0].data[item.index];
                    return ' ' + data.labels[item.index] + ': ' + val + ' (' + (total>0?Math.round(val/total*100):0) + '%)';
                }}}
            }
        });
    }
}

// ── Fetch (only on filter click, not on page load) ────────────
function setLoading(btn, state) {
    btn.disabled = state;
    btn.style.opacity = state ? '0.6' : '1';
}

function fetchChart(days, only, btn, buildFn, dataKeys) {
    setLoading(btn, true);
    fetch('{{ route("dashboard.charts") }}?days=' + days + '&only=' + only, {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function(r) { return r.json(); })
    .then(function(d) { buildFn(d[dataKeys[0]], d[dataKeys[1]]); setLoading(btn, false); })
    .catch(function()  { setLoading(btn, false); });
}

// ── Filter buttons ────────────────────────────────────────────
document.querySelectorAll('.chart-filter-group').forEach(function(group) {
    group.querySelectorAll('.chart-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            group.querySelectorAll('.chart-btn').forEach(function(b) { b.classList.remove('active'); });
            this.classList.add('active');
            var days  = this.dataset.days;
            var chart = group.dataset.chart;
            if (chart === 'trend')     fetchChart(days, 'trend',     this, buildTrend,     ['trend_labels',     'trend_data']);
            if (chart === 'category')  fetchChart(days, 'category',  this, buildCategory,  ['category_labels',  'category_data']);
            if (chart === 'condition') fetchChart(days, 'condition',  this, buildCondition, ['condition_labels', 'condition_data']);
        });
    });
});

// ── Initial render from server-side data (instant, no AJAX) ───
buildTrend(
    {!! json_encode($trendLabels) !!},
    {!! json_encode($trendData) !!}
);
buildCategory(
    {!! json_encode($categoryData->keys()->values()->all()) !!},
    {!! json_encode($categoryData->values()->values()->all()) !!}
);
buildCondition(
    {!! json_encode($conditionData->keys()->values()->all()) !!},
    {!! json_encode($conditionData->values()->values()->all()) !!}
);
</script>
@endsection