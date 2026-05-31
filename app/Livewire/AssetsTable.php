<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Asset;
use App\Models\Category;
use App\Models\Condition;
use App\Models\Location;

class AssetsTable extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    // =======================
    // SEARCH & FILTERS
    // =======================
    public string $search = '';
    public ?int $filterCategory  = null;
    public ?int $filterCondition = null;
    public ?int $filterLocation  = null;

    // =======================
    // SELECTED ASSET & FORM FIELDS
    // =======================
    public ?int $assetId     = null;
    public string $asset_name = '';
    public ?int $category_id  = null;
    public int $quantity      = 1;
    public ?int $condition_id = null;
    public ?int $location_id  = null;
    public ?string $notes     = null;

    // =======================
    // HISTORY DATA
    // =======================
    public array $historyLogs = [];
    public string $historyAssetName = '';

    protected $queryString = [
        'search'          => ['except' => ''],
        'filterCategory'  => ['except' => null],
        'filterCondition' => ['except' => null],
        'filterLocation'  => ['except' => null],
    ];

    protected function rules(): array
    {
        return [
            'asset_name'   => 'required|string|max:255',
            'category_id'  => 'required|exists:categories,id',
            'quantity'     => 'required|integer|min:1',
            'condition_id' => 'required|exists:conditions,id',
            'location_id'  => 'required|exists:locations,id',
            'notes'        => 'nullable|string|max:1000',
        ];
    }

    // =======================
    // SEARCH/FILTER UPDATES
    // =======================
    public function updatedSearch()          { $this->resetPage(); }
    public function updatedFilterCategory()  { $this->resetPage(); }
    public function updatedFilterCondition() { $this->resetPage(); }
    public function updatedFilterLocation()  { $this->resetPage(); }

    // =======================
    // RENDER
    // =======================
    public function render()
    {
        return view('livewire.assets-table', [
            'assets' => Asset::with(['category', 'condition', 'location'])
                ->when($this->search !== '', function ($q) {
                    $q->where('asset_name', 'like', '%' . $this->search . '%');
                })
                ->when($this->filterCategory, fn ($q) =>
                    $q->where('category_id', $this->filterCategory)
                )
                ->when($this->filterCondition, fn ($q) =>
                    $q->where('condition_id', $this->filterCondition)
                )
                ->when($this->filterLocation, fn ($q) =>
                    $q->where('location_id', $this->filterLocation)
                )
                ->latest()
                ->paginate(11)
                ->withQueryString(),

            'categories' => Category::orderBy('name')->get(),
            'conditions' => Condition::orderBy('name')->get(),
            'locations' => Location::orderBy('householder')
                   ->orderBy('column')
                   ->orderByRaw('CAST(row AS UNSIGNED)')
                   ->get()
                   ->groupBy('householder'),
        ]);
    }

    // =======================
    // EDIT LOGIC
    // =======================
    public function edit(int $id): void
    {
        $asset = Asset::findOrFail($id);
        $this->resetValidation();

        $this->assetId      = $asset->id;
        $this->asset_name   = $asset->asset_name;
        $this->category_id  = $asset->category_id;
        $this->quantity     = $asset->quantity;
        $this->condition_id = $asset->condition_id;
        $this->location_id  = $asset->location_id;
        $this->notes        = $asset->notes;

        $this->dispatch('show-edit-modal');
    }

    public function update(): void
    {
        $this->validate();

        $asset = Asset::findOrFail($this->assetId);
        $asset->update([
            'asset_name'   => $this->asset_name,
            'category_id'  => $this->category_id,
            'quantity'     => $this->quantity,
            'condition_id' => $this->condition_id,
            'location_id'  => $this->location_id,
            'notes'        => $this->notes,
        ]);

        // CREATE UPDATE LOG
        $asset->logs()->create([
            'user_id' => auth()->id(),
            'action'  => 'updated',
        ]);

        $this->dispatch('show-toast', message: "Asset '{$this->asset_name}' updated successfully!");

        $this->closeEditModal();
    }

    public function closeEditModal(): void
    {
        $this->reset(['assetId', 'asset_name', 'category_id', 'quantity', 'condition_id', 'location_id', 'notes']);
        $this->resetValidation();
        $this->dispatch('close-modal');
    }

    // =======================
    // DELETE LOGIC
    // =======================
    public function confirmDelete(int $id): void
    {
        $asset = Asset::findOrFail($id);
        $this->assetId    = $asset->id;
        $this->asset_name = $asset->asset_name;
        $this->dispatch('show-delete-modal');
    }

    public function delete(): void
    {
        $asset = Asset::findOrFail($this->assetId);
        $asset->delete();

        $this->dispatch('show-toast', message: "Asset removed from inventory.");

        $this->closeDeleteModal();
        $this->resetPage();
    }

    public function closeDeleteModal(): void
    {
        $this->reset(['assetId', 'asset_name']);
        $this->dispatch('hide-delete-modal');
    }

    // =======================
    // HISTORY LOGIC
    // =======================
    public function showHistory(int $assetId): void
    {
        $asset = Asset::with(['logs.user'])->findOrFail($assetId);
        $this->historyAssetName = $asset->asset_name;
        $this->notes = $asset->notes;

        $logs = $asset->logs->map(fn ($log) => [
            'action'   => ucfirst($log->action),
            'user'     => $log->user->name ?? 'System',
            'date'     => $log->created_at->format('d M Y • H:i'),
            'raw_date' => $log->created_at,
            'icon'     => str_contains($log->action, 'created') ? 'fas fa-plus-circle' : 'fas fa-edit',
        ])->sortByDesc('raw_date')->values()->toArray();

        $this->historyLogs = $logs;
        $this->dispatch('show-history-modal');
    }

    public function closeHistory(): void
    {
        $this->reset(['historyLogs', 'historyAssetName', 'notes']);
        $this->dispatch('hide-history-modal');
    }
}