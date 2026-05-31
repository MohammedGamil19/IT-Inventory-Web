@extends('layouts.admin')

@section('content')

<div class="row">

    {{-- LEFT: Grid View --}}
    <div class="col-md-9">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title mb-0">
                    <i class="fas fa-map-marker-alt mr-2"></i> Storage Locations
                </h3>
            </div>
            <div class="card-body p-0">

                @if($locations->isEmpty())
                    <div class="text-center text-muted py-5">No locations found.</div>
                @else
                    {{-- Householder Tabs --}}
                    <ul class="nav nav-tabs px-3 pt-3" id="householderTabs">
                        @foreach($locations as $householder => $cells)
                            <li class="nav-item">
                                <a class="nav-link {{ $loop->first ? 'active' : '' }}"
                                   data-toggle="tab"
                                   href="#tab-{{ Str::slug($householder) }}">
                                    <i class="fas fa-warehouse mr-1"></i> {{ $householder }}
                                    <span class="badge badge-secondary ml-1">{{ $cells->count() }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <div class="tab-content p-3">
                        @foreach($locations as $householder => $cells)
                            @php
                                $columns = $cells->pluck('column')->unique()->sort()->values();
                                $rows    = $cells->pluck('row')->unique()->sortBy(fn($r) => (int)$r)->values();
                                $index   = $cells->keyBy(fn($l) => $l->column . '-' . $l->row);
                                $slug    = Str::slug($householder);

                                // Next column letter and row number for "add" buttons
                                $allCols  = range('A', 'Z');
                                $lastCol  = $columns->last() ?? 'A';
                                $nextCol  = $allCols[array_search($lastCol, $allCols) + 1] ?? null;
                                $nextRow  = ($rows->last() ? (int)$rows->last() + 1 : 1);
                            @endphp

                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                 id="tab-{{ $slug }}"
                                 data-householder="{{ $householder }}">

                                {{-- Tab toolbar --}}
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="mb-0 font-weight-bold text-muted">
                                        <i class="fas fa-warehouse mr-1"></i> {{ $householder }}
                                        — <span class="loc-count">{{ $cells->count() }}</span> locations
                                        &nbsp;|&nbsp;
                                        <i class="fas fa-boxes mr-1"></i>
                                        {{ $cells->sum('assets_sum_quantity') }} total items
                                    </h6>

                                    <div class="d-flex align-items-center" style="gap:6px;">
                                        {{-- Add Column --}}
                                        @if($nextCol)
                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary add-col-btn"
                                                data-householder="{{ $householder }}"
                                                data-next-col="{{ $nextCol }}"
                                                data-tab="{{ $slug }}">
                                            <i class="fas fa-plus mr-1"></i> Col {{ $nextCol }}
                                        </button>
                                        @endif

                                        {{-- Add Row --}}
                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary add-row-btn"
                                                data-householder="{{ $householder }}"
                                                data-next-row="{{ $nextRow }}"
                                                data-tab="{{ $slug }}">
                                            <i class="fas fa-plus mr-1"></i> Row {{ $nextRow }}
                                        </button>

                                        {{-- Delete Column --}}
                                        @if($columns->count() > 0)
                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger del-col-btn"
                                                data-householder="{{ $householder }}"
                                                data-tab="{{ $slug }}"
                                                data-cols="{{ $columns->implode(',') }}">
                                            <i class="fas fa-minus mr-1"></i> Col
                                        </button>
                                        @endif

                                        {{-- Delete Row --}}
                                        @if($rows->count() > 0)
                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger del-row-btn"
                                                data-householder="{{ $householder }}"
                                                data-tab="{{ $slug }}"
                                                data-rows="{{ $rows->implode(',') }}">
                                            <i class="fas fa-minus mr-1"></i> Row
                                        </button>
                                        @endif

                                        {{-- Delete Householder --}}
                                        <form action="{{ route('locations.destroyHouseholder') }}"
                                              method="POST"
                                              class="delete-householder-form mb-0">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="householder" value="{{ $householder }}">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger delete-householder-btn"
                                                    data-name="{{ $householder }}"
                                                    data-count="{{ $cells->count() }}">
                                                <i class="fas fa-trash mr-1"></i> Delete {{ $householder }}
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered text-center mb-0 location-grid"
                                           id="grid-{{ $slug }}">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th style="width:60px;">Row \ Col</th>
                                                @foreach($columns as $col)
                                                    <th>{{ $col }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($rows as $row)
                                                <tr data-row="{{ $row }}">
                                                    <th class="bg-dark text-white">{{ $row }}</th>
                                                    @foreach($columns as $col)
                                                        @php
                                                            $loc      = $index->get($col . '-' . $row);
                                                            $inUse    = $loc && $loc->assets_count > 0;
                                                            $totalQty = $loc ? (int)$loc->assets_sum_quantity : 0;
                                                            $cellName = $householder . '-' . $col . $row;
                                                        @endphp
                                                        @if($loc)
                                                            <td class="location-cell {{ $inUse ? 'cell-used' : 'cell-free' }}"
                                                                data-col="{{ $col }}" data-row="{{ $row }}"
                                                                title="{{ $cellName }}">
                                                                <span class="cell-label">{{ $cellName }}</span>
                                                                @if(!$inUse)
                                                                    <form action="{{ route('locations.destroy', $loc) }}"
                                                                          method="POST" class="delete-form mt-1">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="button"
                                                                                class="btn btn-xs btn-outline-danger delete-btn"
                                                                                title="Delete">
                                                                            <i class="fas fa-times"></i>
                                                                        </button>
                                                                    </form>
                                                                @else
                                                                    <br>
                                                                    <small class="badge badge-warning mt-1"
                                                                           title="{{ $loc->assets_count }} asset type(s), {{ $totalQty }} total items">
                                                                        <i class="fas fa-box mr-1"></i>{{ $totalQty }}
                                                                    </small>
                                                                @endif
                                                            </td>
                                                        @else
                                                            <td class="location-cell cell-missing"
                                                                data-col="{{ $col }}" data-row="{{ $row }}"
                                                                title="{{ $cellName }} — not created">
                                                                <span class="cell-label text-muted">{{ $cellName }}</span>
                                                                <form action="{{ route('locations.store') }}"
                                                                      method="POST" class="add-cell-form mt-1">
                                                                    @csrf
                                                                    <input type="hidden" name="householder" value="{{ $householder }}">
                                                                    <input type="hidden" name="column"      value="{{ $col }}">
                                                                    <input type="hidden" name="row"         value="{{ $row }}">
                                                                    <button type="button"
                                                                            class="btn btn-xs btn-outline-success add-cell-btn"
                                                                            title="Add {{ $cellName }}">
                                                                        <i class="fas fa-plus"></i>
                                                                    </button>
                                                                </form>
                                                            </td>
                                                        @endif
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                {{-- Legend --}}
                                <div class="d-flex align-items-center mt-3 flex-wrap" style="gap:8px 0;">
                                    <span class="legend-box cell-free-legend mr-1"></span>
                                    <small class="mr-4">Available</small>
                                    <span class="legend-box cell-used-legend mr-1"></span>
                                    <small class="mr-4">In Use</small>
                                    <span class="legend-box cell-missing-legend mr-1"></span>
                                    <small class="mr-4">Not Created</small>
                                    <small class="text-muted">
                                        <i class="fas fa-box mr-1"></i> Number = total quantity of items stored
                                    </small>
                                </div>

                            </div>
                        @endforeach
                    </div>
                @endif

            </div>
        </div>
    </div>

    {{-- RIGHT PANEL --}}
    <div class="col-md-3">

        <div class="card householder-builder-card">
            <div class="builder-header">
                <div class="builder-icon"><i class="fas fa-warehouse"></i></div>
                <div>
                    <div class="builder-title">New Householder</div>
                    <div class="builder-subtitle">Configure your storage grid</div>
                </div>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-3">Bulk-creates a full grid for a new householder.</p>
                <form method="POST" action="{{ route('locations.storeHouseholder') }}" id="householderBuilderForm">
                    @csrf

                    <div class="form-group">
                        <label class="font-weight-bold">Householder Name</label>
                        <input type="text" name="householder" id="hb-name"
                               class="form-control"
                               placeholder="e.g. H4" required autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Columns</label>
                        <div class="stepper-row">
                            <button type="button" class="stepper-btn" id="col-minus">−</button>
                            <span class="stepper-val" id="col-count">7</span>
                            <button type="button" class="stepper-btn" id="col-plus">+</button>
                            <span class="stepper-tag-list" id="col-tags"></span>
                        </div>
                        <input type="hidden" name="columns" id="hb-columns" value="A,B,C,D,E,F,G">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Rows</label>
                        <div class="stepper-row">
                            <button type="button" class="stepper-btn" id="row-minus">−</button>
                            <span class="stepper-val" id="row-count">7</span>
                            <button type="button" class="stepper-btn" id="row-plus">+</button>
                            <span class="stepper-tag-list" id="row-tags"></span>
                        </div>
                        <input type="hidden" name="rows" id="hb-rows" value="1,2,3,4,5,6,7">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">
                            Preview
                            <span class="badge badge-secondary ml-1" id="cell-count-badge">49 cells</span>
                        </label>
                        <div class="mini-grid-wrap">
                            <div id="mini-grid"></div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success btn-block">
                        <i class="fas fa-warehouse mr-1"></i> Create Householder
                    </button>
                </form>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body text-center">
                <h4 class="font-weight-bold text-primary">{{ $locations->flatten()->count() }}</h4>
                <small class="text-muted">Total Locations</small>
                <hr>
                <h4 class="font-weight-bold text-success">{{ $locations->count() }}</h4>
                <small class="text-muted">Householders</small>
                <hr>
                <h4 class="font-weight-bold text-warning">{{ $locations->flatten()->sum('assets_sum_quantity') }}</h4>
                <small class="text-muted">Total Items Stored</small>
            </div>
        </div>

        <div class="card mt-3 border-info">
            <div class="card-body p-3">
                <p class="small text-muted mb-0">
                    <i class="fas fa-info-circle text-info mr-1"></i>
                    <strong>Tip:</strong> Use <strong>+ Col</strong> / <strong>+ Row</strong> buttons to expand an existing householder.
                    Click <span class="badge" style="border:1px solid #dc3545;color:#dc3545;padding:1px 5px;border-radius:3px;"><i class="fas fa-times"></i></span>
                    to remove a free cell and
                    <span class="badge" style="border:1px solid #28a745;color:#28a745;padding:1px 5px;border-radius:3px;"><i class="fas fa-plus"></i></span>
                    to restore a missing one.
                </p>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const CSRF      = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
const STORE_URL = '{{ route("locations.store") }}';
const ALPHA     = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.split('');

// ── Toast ──────────────────────────────────────────────────────
function toast(icon, message) {
    Swal.fire({
        toast: true, position: 'top-end', icon,
        title: message, showConfirmButton: false,
        timer: 3000, timerProgressBar: true,
    });
}

// ── Update location counter in tab badge & header ──────────────
function updateLocCount(slug, delta) {
    const tabBadge = document.querySelector(`a[href="#tab-${slug}"] .badge`);
    if (tabBadge) tabBadge.textContent = Math.max(0, parseInt(tabBadge.textContent) + delta);
    const pane = document.getElementById(`tab-${slug}`);
    if (pane) {
        const span = pane.querySelector('.loc-count');
        if (span) span.textContent = Math.max(0, parseInt(span.textContent) + delta);
        const delBtn = pane.querySelector('.delete-householder-btn');
        if (delBtn) delBtn.dataset.count = Math.max(0, parseInt(delBtn.dataset.count || 0) + delta);
    }
}

// ── Build cell HTML ────────────────────────────────────────────
function buildFreeCell(cellName, deleteUrl) {
    return `<span class="cell-label">${cellName}</span>
            <form action="${deleteUrl}" method="POST" class="delete-form mt-1">
                <input type="hidden" name="_token" value="${CSRF}">
                <input type="hidden" name="_method" value="DELETE">
                <button type="button" class="btn btn-xs btn-outline-danger delete-btn" title="Delete">
                    <i class="fas fa-times"></i>
                </button>
            </form>`;
}

function buildMissingCell(cellName, h, col, row) {
    return `<span class="cell-label text-muted">${cellName}</span>
            <form action="${STORE_URL}" method="POST" class="add-cell-form mt-1">
                <input type="hidden" name="_token" value="${CSRF}">
                <input type="hidden" name="householder" value="${h}">
                <input type="hidden" name="column"      value="${col}">
                <input type="hidden" name="row"         value="${row}">
                <button type="button" class="btn btn-xs btn-outline-success add-cell-btn" title="Add ${cellName}">
                    <i class="fas fa-plus"></i>
                </button>
            </form>`;
}

// ── POST a single cell, returns promise with {ok, data, deleteUrl} ─
async function postCell(h, col, row) {
    const res  = await fetch(STORE_URL, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' },
        body: JSON.stringify({ householder: h, column: col, row: String(row) }),
    });
    const data = await res.json();
    return { ok: res.ok, data };
}

// ── ADD COLUMN ─────────────────────────────────────────────────
document.addEventListener('click', async function(e) {
    const btn = e.target.closest('.add-col-btn');
    if (!btn) return;

    const h       = btn.dataset.householder;
    const newCol  = btn.dataset.nextCol;
    const slug    = btn.dataset.tab;
    const grid    = document.getElementById(`grid-${slug}`);
    if (!grid) return;

    const confirm = await Swal.fire({
        title: `Add Column ${newCol}?`,
        text: `This will add column ${newCol} to every existing row in ${h}.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#007bff',
        confirmButtonText: 'Yes, add it!',
    });
    if (!confirm.isConfirmed) return;

    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Adding…';

    // Get all existing rows from DOM
    const bodyRows = grid.querySelectorAll('tbody tr');
    let created = 0;

    // Add header th
    grid.querySelector('thead tr').insertAdjacentHTML('beforeend', `<th>${newCol}</th>`);

    for (const tr of bodyRows) {
        const row = tr.dataset.row;
        const cellName = `${h}-${newCol}${row}`;

        // Insert loading cell
        const td = document.createElement('td');
        td.className = 'location-cell cell-missing';
        td.dataset.col = newCol;
        td.dataset.row = row;
        td.innerHTML = `<span class="cell-label text-muted">${cellName}</span><br><i class="fas fa-spinner fa-spin text-muted" style="font-size:0.7rem;"></i>`;
        tr.appendChild(td);

        try {
            const { ok, data } = await postCell(h, newCol, row);
            if (ok) {
                td.className = 'location-cell cell-free';
                td.title     = cellName;
                td.innerHTML = buildFreeCell(cellName, data.delete_url);
                created++;
                updateLocCount(slug, 1);
            } else {
                td.innerHTML = buildMissingCell(cellName, h, newCol, row);
                td.title     = `${cellName} — not created`;
            }
        } catch {
            td.innerHTML = buildMissingCell(cellName, h, newCol, row);
        }
    }

    // Update button to next column
    const nextIdx = ALPHA.indexOf(newCol) + 1;
    if (nextIdx < ALPHA.length) {
        const nextCol = ALPHA[nextIdx];
        btn.dataset.nextCol = nextCol;
        btn.disabled = false;
        btn.innerHTML = `<i class="fas fa-plus mr-1"></i> Col ${nextCol}`;
    } else {
        btn.remove(); // No more columns possible
    }

    toast('success', `Column ${newCol} added (${created} cells created).`);
});

// ── ADD ROW ────────────────────────────────────────────────────
document.addEventListener('click', async function(e) {
    const btn = e.target.closest('.add-row-btn');
    if (!btn) return;

    const h      = btn.dataset.householder;
    const newRow = parseInt(btn.dataset.nextRow);
    const slug   = btn.dataset.tab;
    const grid   = document.getElementById(`grid-${slug}`);
    if (!grid) return;

    const confirm = await Swal.fire({
        title: `Add Row ${newRow}?`,
        text: `This will add row ${newRow} across every column in ${h}.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#007bff',
        confirmButtonText: 'Yes, add it!',
    });
    if (!confirm.isConfirmed) return;

    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Adding…';

    // Get columns from thead
    const headerCells = grid.querySelectorAll('thead tr th');
    const cols = Array.from(headerCells).slice(1).map(th => th.textContent.trim());

    // Build new TR with loading cells
    const tr = document.createElement('tr');
    tr.dataset.row = newRow;
    tr.innerHTML = `<th class="bg-dark text-white">${newRow}</th>`;

    cols.forEach(col => {
        const cellName = `${h}-${col}${newRow}`;
        const td = document.createElement('td');
        td.className = 'location-cell cell-missing';
        td.dataset.col = col;
        td.dataset.row = newRow;
        td.innerHTML = `<span class="cell-label text-muted">${cellName}</span><br><i class="fas fa-spinner fa-spin text-muted" style="font-size:0.7rem;"></i>`;
        tr.appendChild(td);
    });

    grid.querySelector('tbody').appendChild(tr);

    // Now fire AJAX for each cell
    let created = 0;
    for (const col of cols) {
        const cellName = `${h}-${col}${newRow}`;
        const td = tr.querySelector(`td[data-col="${col}"]`);
        try {
            const { ok, data } = await postCell(h, col, newRow);
            if (ok) {
                td.className = 'location-cell cell-free';
                td.title     = cellName;
                td.innerHTML = buildFreeCell(cellName, data.delete_url);
                created++;
                updateLocCount(slug, 1);
            } else {
                td.innerHTML = buildMissingCell(cellName, h, col, newRow);
                td.title     = `${cellName} — not created`;
            }
        } catch {
            td.innerHTML = buildMissingCell(cellName, h, col, newRow);
        }
    }

    // Advance button to next row
    btn.dataset.nextRow = newRow + 1;
    btn.disabled = false;
    btn.innerHTML = `<i class="fas fa-plus mr-1"></i> Row ${newRow + 1}`;

    toast('success', `Row ${newRow} added (${created} cells created).`);
});

// ── DELETE single cell (AJAX) ──────────────────────────────────
document.addEventListener('click', function(e) {
    const btn = e.target.closest('.delete-btn');
    if (!btn) return;

    const td    = btn.closest('.location-cell');
    const form  = btn.closest('.delete-form');
    const label = td.querySelector('.cell-label').textContent.trim();
    const url   = form.action;
    const match = label.match(/^(.+)-([A-Z]+)(\d+)$/i);
    const slug  = td.closest('.tab-pane')?.id?.replace('tab-', '');

    Swal.fire({
        title: `Delete ${label}?`,
        text: 'This cell will be permanently removed.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!',
    }).then(async result => {
        if (!result.isConfirmed) return;
        btn.disabled = true;

        try {
            const res  = await fetch(url, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            });
            const data = await res.json();

            if (res.ok) {
                if (match) {
                    const [, h, col, row] = match;
                    td.className = 'location-cell cell-missing';
                    td.title     = `${label} — not created`;
                    td.innerHTML = buildMissingCell(label, h, col, row);
                    if (slug) updateLocCount(slug, -1);
                }
                toast('success', data.message || `${label} deleted.`);
            } else {
                toast('error', data.message || 'Could not delete.');
                btn.disabled = false;
            }
        } catch {
            toast('error', 'Request failed.');
            btn.disabled = false;
        }
    });
});

// ── ADD single missing cell (AJAX) ────────────────────────────
document.addEventListener('click', function(e) {
    const btn = e.target.closest('.add-cell-btn');
    if (!btn) return;

    const td    = btn.closest('.location-cell');
    const form  = btn.closest('.add-cell-form');
    const h     = form.querySelector('[name="householder"]').value;
    const col   = form.querySelector('[name="column"]').value;
    const row   = form.querySelector('[name="row"]').value;
    const label = td.querySelector('.cell-label').textContent.trim();
    const slug  = td.closest('.tab-pane')?.id?.replace('tab-', '');

    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

    postCell(h, col, row).then(({ ok, data }) => {
        if (ok) {
            td.className = 'location-cell cell-free';
            td.title     = label;
            td.innerHTML = buildFreeCell(label, data.delete_url);
            if (slug) updateLocCount(slug, 1);
            toast('success', data.message || `${label} added.`);
        } else {
            toast('error', data.message || 'Could not add.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-plus"></i>';
        }
    }).catch(() => {
        toast('error', 'Request failed.');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-plus"></i>';
    });
});

// ── DELETE entire householder ──────────────────────────────────
document.querySelectorAll('.delete-householder-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const form  = this.closest('.delete-householder-form');
        const name  = this.dataset.name;
        const count = this.dataset.count;
        Swal.fire({
            title: `Delete all of ${name}?`,
            html: `This will delete <strong>${count} location(s)</strong>.<br>
                   Cells in use by assets <strong>will not</strong> be deleted.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete all!',
        }).then(r => { if (r.isConfirmed) form.submit(); });
    });
});


// ── DELETE COLUMN ──────────────────────────────────────────────
document.addEventListener('click', async function(e) {
    const btn = e.target.closest('.del-col-btn');
    if (!btn) return;

    const h    = btn.dataset.householder;
    const slug = btn.dataset.tab;
    const cols = btn.dataset.cols.split(',').filter(Boolean);
    const grid = document.getElementById(`grid-${slug}`);
    if (!grid || !cols.length) return;

    const { value: chosenCol } = await Swal.fire({
        title: `Delete a column from ${h}`,
        input: 'select',
        inputOptions: Object.fromEntries(cols.map(c => [c, `Column ${c}`])),
        inputPlaceholder: 'Select column',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Delete Column',
        inputValidator: v => !v && 'Please select a column.',
    });
    if (!chosenCol) return;

    const colTds     = Array.from(grid.querySelectorAll(`tbody td[data-col="${chosenCol}"]`));
    const inUseCells = colTds.filter(td => td.classList.contains('cell-used'));
    const freeCells  = colTds.filter(td => td.classList.contains('cell-free'));
    const missCells  = colTds.filter(td => td.classList.contains('cell-missing'));

    let warningHtml = `Delete column <strong>${chosenCol}</strong> from <strong>${h}</strong>?<br>
        <small class="text-muted">${freeCells.length} free cell(s) will be deleted.</small>`;
    if (inUseCells.length)
        warningHtml += `<br><small class="text-danger">${inUseCells.length} cell(s) in use will be <strong>skipped</strong>.</small>`;
    if (missCells.length)
        warningHtml += `<br><small class="text-muted">${missCells.length} missing cell(s) will be removed.</small>`;

    const confirm = await Swal.fire({
        title: 'Are you sure?', html: warningHtml,
        icon: 'warning', showCancelButton: true,
        confirmButtonColor: '#d33', confirmButtonText: 'Yes, delete!',
    });
    if (!confirm.isConfirmed) return;

    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Deleting…';

    let deleted = 0, skipped = 0;

    for (const td of freeCells) {
        const url = td.querySelector('.delete-form')?.action;
        if (!url) continue;
        try {
            const res = await fetch(url, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            });
            res.ok ? deleted++ : skipped++;
        } catch { skipped++; }
    }
    skipped += inUseCells.length;

    // Remove column from DOM
    const headerThs = Array.from(grid.querySelectorAll('thead tr th'));
    const colIndex  = headerThs.findIndex(th => th.textContent.trim() === chosenCol);
    if (colIndex >= 0) {
        headerThs[colIndex].remove();
        grid.querySelectorAll(`tbody td[data-col="${chosenCol}"]`).forEach(td => {
            if (!td.classList.contains('cell-used')) td.remove();
        });
    }

    updateLocCount(slug, -deleted);

    const newCols = cols.filter(c => c !== chosenCol);
    btn.dataset.cols = newCols.join(',');
    btn.disabled = false;
    btn.innerHTML = '<i class="fas fa-minus mr-1"></i> Col';
    if (newCols.length === 0) btn.style.display = 'none';

    toast(skipped > 0 ? 'warning' : 'success',
        skipped > 0
            ? `Column ${chosenCol}: ${deleted} deleted, ${skipped} skipped (in use).`
            : `Column ${chosenCol} removed (${deleted} cells deleted).`
    );
});

// ── DELETE ROW ─────────────────────────────────────────────────
document.addEventListener('click', async function(e) {
    const btn = e.target.closest('.del-row-btn');
    if (!btn) return;

    const h    = btn.dataset.householder;
    const slug = btn.dataset.tab;
    const rows = btn.dataset.rows.split(',').filter(Boolean);
    const grid = document.getElementById(`grid-${slug}`);
    if (!grid || !rows.length) return;

    const { value: chosenRow } = await Swal.fire({
        title: `Delete a row from ${h}`,
        input: 'select',
        inputOptions: Object.fromEntries(rows.map(r => [r, `Row ${r}`])),
        inputPlaceholder: 'Select row',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Delete Row',
        inputValidator: v => !v && 'Please select a row.',
    });
    if (!chosenRow) return;

    const tr         = grid.querySelector(`tbody tr[data-row="${chosenRow}"]`);
    if (!tr) return;

    const allTds     = Array.from(tr.querySelectorAll('td.location-cell'));
    const inUseCells = allTds.filter(td => td.classList.contains('cell-used'));
    const freeCells  = allTds.filter(td => td.classList.contains('cell-free'));
    const missCells  = allTds.filter(td => td.classList.contains('cell-missing'));

    let warningHtml = `Delete row <strong>${chosenRow}</strong> from <strong>${h}</strong>?<br>
        <small class="text-muted">${freeCells.length} free cell(s) will be deleted.</small>`;
    if (inUseCells.length)
        warningHtml += `<br><small class="text-danger">${inUseCells.length} cell(s) in use will be <strong>skipped</strong>.</small>`;
    if (missCells.length)
        warningHtml += `<br><small class="text-muted">${missCells.length} missing cell(s) will be removed.</small>`;

    const confirm = await Swal.fire({
        title: 'Are you sure?', html: warningHtml,
        icon: 'warning', showCancelButton: true,
        confirmButtonColor: '#d33', confirmButtonText: 'Yes, delete!',
    });
    if (!confirm.isConfirmed) return;

    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Deleting…';

    let deleted = 0, skipped = 0;

    for (const td of freeCells) {
        const url = td.querySelector('.delete-form')?.action;
        if (!url) continue;
        try {
            const res = await fetch(url, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            });
            res.ok ? deleted++ : skipped++;
        } catch { skipped++; }
    }
    skipped += inUseCells.length;

    // Remove row from DOM
    if (inUseCells.length === 0) {
        tr.remove();
    } else {
        freeCells.forEach(td => td.remove());
        missCells.forEach(td => td.remove());
    }

    updateLocCount(slug, -deleted);

    const newRows = rows.filter(r => r !== chosenRow);
    btn.dataset.rows = newRows.join(',');
    btn.disabled = false;
    btn.innerHTML = '<i class="fas fa-minus mr-1"></i> Row';
    if (newRows.length === 0) btn.style.display = 'none';

    toast(skipped > 0 ? 'warning' : 'success',
        skipped > 0
            ? `Row ${chosenRow}: ${deleted} deleted, ${skipped} skipped (in use).`
            : `Row ${chosenRow} removed (${deleted} cells deleted).`
    );
});

// ── Householder Builder ────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function() {
    const ALPHA = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.split('');
    let cols = 7, rows = 7;

    function colLetters(n) { return ALPHA.slice(0, n); }
    function rowNumbers(n) { return Array.from({length: n}, (_, i) => i + 1); }

    function renderTags(containerId, items) {
        const el = document.getElementById(containerId);
        if (!el) return;
        el.innerHTML = items.map(v => `<span class="stepper-tag">${v}</span>`).join('');
    }

    function renderMiniGrid() {
        const name  = (document.getElementById('hb-name')?.value || '?').toUpperCase();
        const grid  = document.getElementById('mini-grid');
        const badge = document.getElementById('cell-count-badge');
        if (!grid) return;
        const c = colLetters(cols);
        const r = rowNumbers(rows);
        if (badge) badge.textContent = `${cols * rows} cells`;
        let html = '<div class="mini-grid-inner" style="grid-template-columns: repeat(' + cols + ', 1fr)">';
        c.forEach(col => { html += `<div class="mini-col-head">${col}</div>`; });
        r.forEach(row => { c.forEach(col => { html += `<div class="mini-cell" title="${name}-${col}${row}"></div>`; }); });
        html += '</div>';
        grid.innerHTML = html;
    }

    function sync() {
        const c = colLetters(cols);
        const r = rowNumbers(rows);
        document.getElementById('hb-columns').value = c.join(',');
        document.getElementById('hb-rows').value    = r.join(',');
        document.getElementById('col-count').textContent = cols;
        document.getElementById('row-count').textContent = rows;
        renderTags('col-tags', c);
        renderTags('row-tags', r);
        renderMiniGrid();
    }

    document.getElementById('col-minus')?.addEventListener('click', () => { if (cols > 1)  { cols--; sync(); } });
    document.getElementById('col-plus')?.addEventListener('click',  () => { if (cols < 26) { cols++; sync(); } });
    document.getElementById('row-minus')?.addEventListener('click', () => { if (rows > 1)  { rows--; sync(); } });
    document.getElementById('row-plus')?.addEventListener('click',  () => { if (rows < 20) { rows++; sync(); } });
    document.getElementById('hb-name')?.addEventListener('input', renderMiniGrid);

    sync();
});
</script>

<style>
    .location-grid td, .location-grid th {
        min-width: 85px; vertical-align: middle;
        font-size: 0.75rem; padding: 5px 3px;
    }
    .cell-free         { background-color: #f0fff4; color: #155724; }
    .cell-free:hover   { background-color: #d4edda; }
    .cell-used         { background-color: #fff3cd; color: #856404; }
    .cell-missing      { background-color: #e9ecef; color: #6c757d; border: 2px dashed #adb5bd !important; }
    .cell-missing:hover { background-color: #d8f5e4; border-color: #28a745 !important; color: #155724; }
    .cell-label        { font-weight: 600; display: block; }
    .btn-xs            { padding: 1px 5px; font-size: 0.7rem; }
    .legend-box        { display: inline-block; width: 14px; height: 14px; border-radius: 3px; border: 1px solid #ccc; }
    .cell-used-legend    { background-color: #fff3cd; }
    .cell-missing-legend { background-color: #e9ecef; border: 2px dashed #adb5bd; }

    /* Builder */
    .householder-builder-card { overflow: hidden !important; border-radius: 4px !important; }
    .householder-builder-card .builder-header {
        background: linear-gradient(135deg, #4d4f5a 0%, #3c4053 100%) !important;
        padding: 18px 20px !important; display: flex !important;
        align-items: center; gap: 14px; border-bottom: none !important; margin: 0 !important;
    }
    .builder-icon {
        width: 42px; height: 42px; border-radius: 10px;
        background: rgba(255,255,255,0.15);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem; color: #fff !important; flex-shrink: 0;
    }
    .builder-title    { color: #fff !important; font-weight: 700; font-size: 1rem; line-height: 1.2; }
    .builder-subtitle { color: rgba(255,255,255,0.6) !important; font-size: 0.75rem; margin-top: 2px; }
    .stepper-row      { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .stepper-btn {
        width: 30px; height: 30px; border-radius: 8px; border: 1.5px solid #d1d5db;
        background: #fff; font-size: 1.1rem; font-weight: 700; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        color: #374151; transition: all .15s; flex-shrink: 0;
    }
    .stepper-btn:hover  { border-color: #4f46e5; color: #4f46e5; background: #eef2ff; }
    .stepper-val        { font-size: 1.1rem; font-weight: 800; color: #1a1f36; min-width: 24px; text-align: center; }
    .stepper-tag-list   { display: flex; flex-wrap: wrap; gap: 4px; }
    .stepper-tag        { background: #eef2ff; color: #4f46e5; border-radius: 5px; padding: 1px 7px; font-size: 0.68rem; font-weight: 700; }
    .mini-grid-wrap     { background: #f8fafc; border: 1.5px solid #e5e7eb; border-radius: 8px; padding: 10px; max-height: 130px; overflow: auto; }
    .mini-grid-inner    { display: grid; gap: 3px; }
    .mini-col-head      { background: #1a1f36; color: #fff; border-radius: 3px; font-size: 0.6rem; font-weight: 700; text-align: center; padding: 2px 0; }
    .mini-cell          { background: #dbeafe; border-radius: 3px; height: 14px; transition: background .15s; }
    .mini-cell:hover    { background: #93c5fd; }
</style>

@endsection