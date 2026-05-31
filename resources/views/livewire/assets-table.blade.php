<div>
    {{-- SEARCH & FILTER BAR --}}
    <div class="card shadow-sm mb-2">
        <div class="card-body">
            <div class="row align-items-center g-2">

                {{-- SEARCH (PRIMARY) --}}
                <div class="col-md-4">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white border-right-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                        </div>
                        <input
                            type="text"
                            class="form-control border-left-0"
                            placeholder="Search asset name…"
                            wire:model.live="search">
                    </div>
                </div>

                {{-- CATEGORY --}}
                <div class="col-md-2">
                    <select class="form-control" wire:model.live="filterCategory">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- CONDITION --}}
                <div class="col-md-2">
                    <select class="form-control" wire:model.live="filterCondition">
                        <option value="">All Conditions</option>
                        @foreach($conditions as $condition)
                            <option value="{{ $condition->id }}">{{ $condition->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- LOCATION --}}
                <div class="col-md-2" wire:ignore>
                    <select id="locationFilter" class="form-control">
                        <option value="">All Locations</option>
                        @foreach($locations as $householder => $cells)
                            <optgroup label="{{ $householder }}">
                                @foreach($cells as $location)
                                    <option value="{{ $location->id }}">{{ $location->name }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                {{-- RESET --}}
                <div class="col-md-2 text-right">
                    <button class="btn btn-outline-secondary btn-sm"
                        wire:click="
                            $set('search','');
                            $set('filterCategory',null);
                            $set('filterCondition',null);
                            $set('filterLocation',null);
                        ">
                        <i class="fas fa-undo mr-1"></i> Reset
                    </button>
                </div>

            </div>
        </div>
    </div>

    {{-- RESULTS SUMMARY --}}
    <div class="d-flex align-items-center mb-2 text-muted small">
        <i class="fas fa-filter mr-2"></i>

        @if($assets->total() === 0)
            <span>No results found</span>
        @elseif($search || $filterCategory || $filterCondition || $filterLocation)
            <span>
                Showing
                <strong class="text-dark">
                    {{ $assets->firstItem() }}–{{ $assets->lastItem() }}
                </strong>
                of
                <strong class="text-dark">{{ $assets->total() }}</strong>
                filtered results
            </span>
        @else
            <span>
                Total assets:
                <strong class="text-dark">{{ $assets->total() }}</strong>
            </span>
        @endif
    </div>

    {{-- LOADING INDICATOR --}}
    <div
        wire:loading
        wire:target="search,filterCategory,filterCondition,filterLocation"
        class="text-center text-muted py-2">
        <i class="fas fa-spinner fa-spin"></i> Updating results…
    </div>

    {{-- TABLE --}}
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-boxes mr-2"></i> Assets Inventory
            </h5>

            <a href="{{ route('assets.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Add Asset
            </a>
        </div>

        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>Asset</th>
                        <th>Category</th>
                        <th class="text-center">Qty</th>
                        <th>Condition</th>
                        <th>Location</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($assets as $index => $asset)
                    <tr wire:key="asset-row-{{ $asset->id }}">

                        <td>{{ $assets->firstItem() + $index }}</td>

                        <td>
                            <strong>{{ $asset->asset_name }}</strong><br>
                            <small class="text-muted">
                                Added {{ $asset->created_at->diffForHumans() }}
                            </small>
                        </td>

                        <td>
                            <span class="badge badge-info">
                                {{ $asset->category->name }}
                            </span>
                        </td>

                        <td class="text-center">
                            <span class="badge badge-light border">
                                {{ $asset->quantity }}
                            </span>
                        </td>

                        <td>
                            @php $conditionName = $asset->condition?->name ?? '—'; @endphp
                            <span class="badge badge-{{
                                $conditionName === 'New'     ? 'success' :
                                ($conditionName === 'Damaged' ? 'danger'  : 'warning')
                                
                            }}">
                                {{ $conditionName }}
                            </span>
                        </td>

                        <td>
                            <code class="text-danger">{{ $asset->location?->name ?? '—' }}</code>
                        </td>

                        <td class="text-center" style="white-space: nowrap;">
                            <div class="btn-group btn-group-sm" role="group">
                                <button
                                    type="button"
                                    class="btn btn-warning px-2 py-1"
                                    wire:click="edit({{ $asset->id }})"
                                    wire:loading.attr="disabled"
                                    wire:key="edit-{{ $asset->id }}"
                                    title="Edit asset">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-info px-2 py-1"
                                    wire:click="showHistory({{ $asset->id }})"
                                    wire:key="history-{{ $asset->id }}"
                                    title="View history">
                                    <i class="fas fa-history"></i>
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-danger px-2 py-1"
                                    wire:click="confirmDelete({{ $asset->id }})"
                                    wire:key="delete-{{ $asset->id }}"
                                    wire:loading.attr="disabled"
                                    title="Delete asset">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="fas fa-search fa-2x mb-2"></i><br>
                            No assets match your current filters
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($assets->hasPages())
            <div class="card-footer d-flex justify-content-between align-items-center py-2">
                <small class="text-muted">
                    Showing {{ $assets->firstItem() }}–{{ $assets->lastItem() }}
                    of {{ $assets->total() }} assets
                </small>
                {{ $assets->links() }}
            </div>
        @endif

    </div>

    {{-- EDIT MODAL --}}
    <div class="modal fade" id="editModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white py-3">
                    <h5 class="modal-title fw-bold d-flex align-items-center">
                        <i class="fas fa-edit"></i>&nbsp;&nbsp;Edit Asset
                    </h5>
                    <button type="button" class="btn-close btn-close-white shadow-none" wire:click="closeEditModal" aria-label="Close"></button>
                </div>

                <form wire:submit="update">
                    <div class="modal-body p-4">
                        <div class="row g-4">
                            <div class="col-md-7">
                                <label class="form-label fw-bold text-dark mb-1">Asset Name</label>
                                <input
                                    type="text"
                                    class="form-control bg-white border @error('asset_name') is-invalid @enderror"
                                    wire:model.live="asset_name"
                                    placeholder="e.g. Printer model 2026">
                                @error('asset_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-5">
                                <label class="form-label fw-bold text-dark mb-1">Quantity</label>
                                <input
                                    type="number"
                                    class="form-control bg-white border @error('quantity') is-invalid @enderror"
                                    wire:model.live="quantity">
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-7">
                                <label class="form-label fw-bold text-dark mb-1">Category</label>
                                <select class="form-select bg-white border @error('category_id') is-invalid @enderror" wire:model.live="category_id">
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-5">
                                <label class="form-label fw-bold text-dark mb-1">Condition</label>
                                <select class="form-select bg-white border @error('condition_id') is-invalid @enderror" wire:model.live="condition_id">
                                    <option value="">Select Condition</option>
                                    @foreach($conditions as $condition)
                                        <option value="{{ $condition->id }}">{{ $condition->name }}</option>
                                    @endforeach
                                </select>
                                @error('condition_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- LOCATION — Select2 with search, grouped by householder --}}
                            <div class="col-md-12" wire:ignore>
                                <label class="form-label fw-bold text-dark mb-1">Storage Location</label>
                                <select id="editLocationSelect" class="form-control @error('location_id') is-invalid @enderror">
                                    <option value="">Select Location</option>
                                    @foreach($locations as $householder => $cells)
                                        <optgroup label="{{ $householder }}">
                                            @foreach($cells as $location)
                                                <option value="{{ $location->id }}">{{ $location->name }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                @error('location_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold text-dark mb-1">Notes</label>
                                <textarea
                                    class="form-control bg-white border"
                                    rows="4"
                                    wire:model.live="notes"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0 bg-light p-3">
                        <button type="button" class="btn btn-outline-secondary border-secondary px-4 fw-bold" wire:click="closeEditModal">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm">
                            <span wire:loading.remove wire:target="update">
                                <i class="fas fa-save"></i>&nbsp;&nbsp;Save Changes
                            </span>
                            <span wire:loading wire:target="update">
                                <i class="fas fa-spinner fa-spin me-2"></i>Saving...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- DELETE MODAL --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-danger text-white py-3">
                    <h5 class="modal-title fw-bold d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle"></i>&nbsp;&nbsp;Confirm Delete
                    </h5>
                    <button type="button" class="btn-close btn-close-white shadow-none" wire:click="closeDeleteModal" aria-label="Close"></button>
                </div>

                <div class="modal-body text-center p-5">
                    <div class="mb-4">
                        <i class="fas fa-trash-alt fa-4x text-danger opacity-25"></i>
                    </div>

                    <h4 class="fw-bold text-dark">Remove Asset?</h4>
                    <p class="text-muted mb-0">
                        You are about to permanently delete the asset
                    </p>
                    <p class="text-danger small fw-bold mt-2">
                        <i class="fas fa-info-circle me-1"></i> This action cannot be undone.
                    </p>
                </div>

                <div class="modal-footer border-0 bg-light p-3 d-flex justify-content-center">
                    <button type="button" class="btn btn-outline-secondary border-secondary px-4 fw-bold me-2" wire:click="closeDeleteModal">
                        No, Keep Asset
                    </button>

                    <button type="button" class="btn btn-danger px-4 fw-bold shadow-sm" wire:click="delete" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="delete">
                            <i class="fas fa-trash"></i>&nbsp;&nbsp;Confirm Delete
                        </span>
                        <span wire:loading wire:target="delete">
                            <i class="fas fa-spinner fa-spin me-2"></i>Deleting...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- HISTORY MODAL --}}
    <div class="modal fade" id="historyModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-info text-white py-3">
                    <h5 class="modal-title fw-bold d-flex align-items-center">
                        <i class="fas fa-history"></i>&nbsp;&nbsp;History: {{ $historyAssetName }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white shadow-none" wire:click="closeHistory" aria-label="Close"></button>
                </div>

                <div class="modal-body p-0">
                    @if($notes)
                        <div class="px-4 py-3 bg-light border-bottom">
                            <label class="small fw-bold text-uppercase text-muted d-block mb-1">
                                <i class="fas fa-sticky-note me-1"></i> Notes:
                            </label>
                            <p class="mb-0 text-dark small italic" style="white-space: pre-wrap;">{{ $notes }}</p>
                        </div>
                    @endif

                    <div class="list-group list-group-flush">
                        @forelse($historyLogs as $log)
                            <div class="list-group-item border-0 py-3 px-4">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="{{ $log['icon'] }} text-info"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0 fw-bold text-dark">{{ $log['action'] }}</h6>
                                        <small class="text-muted">by {{ $log['user'] }}</small>
                                    </div>
                                    <div class="text-end">
                                        <small class="d-block text-dark fw-semibold text-nowrap">{{ $log['date'] }}</small>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <i class="fas fa-clock fa-3x text-light mb-3"></i>
                                <p class="text-muted">No activity recorded yet.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="modal-footer border-0 bg-light">
                    <button type="button" class="btn btn-outline-secondary px-4 fw-bold" wire:click="closeHistory">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Match Select2 to Bootstrap height */
        .select2-container .select2-selection--single {
            height: 38px !important;
            border: 1px solid #ced4da !important;
            border-radius: 5px !important;
            padding: 4px 8px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 28px !important;
            color: #495057 !important;
            padding-left: 4px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
        }
        .select2-container--default .select2-results__group {
            font-weight: 700;
            color: #007bff;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 6px 10px 2px;
        }
        .select2-results__option {
            font-size: 0.85rem;
            padding: 5px 16px;
        }
        .select2-container--default .select2-results__option--highlighted {
            background-color: #007bff !important;
        }
        .select2-search--dropdown .select2-search__field {
            border-radius: 4px;
            border: 1px solid #ced4da;
            padding: 5px 8px;
            font-size: 0.85rem;
        }
        .select2-dropdown {
            border: 1px solid #ced4da;
            border-radius: 5px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .select2-container { width: 100% !important; }

        /* Make Select2 inside modal sit above the modal backdrop */
        .select2-container--open { z-index: 9999; }
    </style>

    <script>
        document.addEventListener('livewire:initialized', () => {

            // ===== SELECT2: FILTER BAR LOCATION =====
            $('#locationFilter').select2({
                placeholder: 'All Locations',
                allowClear: true,
                width: '100%',
            });

            $('#locationFilter').on('change', function () {
                const val = $(this).val();
                @this.set('filterLocation', val ? parseInt(val) : null);
            });

            Livewire.hook('commit', ({ component, succeed }) => {
                succeed(() => {
                    if (!component.get('filterLocation')) {
                        $('#locationFilter').val(null).trigger('change.select2');
                    }
                });
            });

            // ===== SELECT2: EDIT MODAL LOCATION =====
            function initEditLocationSelect2() {
                $('#editLocationSelect').select2({
                    placeholder: 'Search location…',
                    allowClear: true,
                    width: '100%',
                    dropdownParent: $('#editModal'),
                });

                // Push changes into Livewire
                $('#editLocationSelect').on('change', function () {
                    const val = $(this).val();
                    @this.set('location_id', val ? parseInt(val) : null);
                });
            }

            // Init once on page load
            initEditLocationSelect2();

            // When Livewire opens the edit modal → sync the current location_id into Select2
            Livewire.on('show-edit-modal', () => {
                $('#editModal').modal('show');

                // Wait a tick for Livewire to populate location_id, then set Select2
                setTimeout(() => {
                    const currentVal = @this.get('location_id');
                    $('#editLocationSelect').val(currentVal || null).trigger('change.select2');
                }, 50);
            });

            // Edit Modal close
            Livewire.on('close-modal', () => {
                $('#editModal').modal('hide');
                $('#editLocationSelect').val(null).trigger('change.select2');
            });

            // Delete Modal
            Livewire.on('show-delete-modal', () => { $('#deleteModal').modal('show'); });
            Livewire.on('hide-delete-modal',  () => { $('#deleteModal').modal('hide'); });

            // History Modal
            Livewire.on('show-history-modal', () => { $('#historyModal').modal('show'); });
            Livewire.on('hide-history-modal',  () => { $('#historyModal').modal('hide'); });
        });
    </script>

    <style>
        .modal-content {
            border-radius: 8px;
            overflow: hidden;
        }
        .modal-header.bg-primary { background-color: #007bff !important; }
        .form-control, .form-select {
            border-radius: 5px;
            border: 1px solid #ced4da;
            padding: 0.6rem 0.75rem;
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.1);
        }
        .btn-primary { background-color: #007bff; border: none; border-radius: 5px; }
        .btn-outline-secondary { border-radius: 5px; color: #6c757d; }
        .form-label { font-size: 0.9rem; }
        .modal-header.bg-danger { background-color: #dc3545 !important; }
        .btn-danger {
            background-color: #dc3545; border: none; border-radius: 5px;
            transition: all 0.2s ease;
        }
        .btn-danger:hover {
            background-color: #bb2d3b;
            box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
        }
        .opacity-25 { opacity: 0.25; }
    </style>

</div>