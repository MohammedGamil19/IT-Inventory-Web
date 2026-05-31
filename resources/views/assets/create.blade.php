@extends('layouts.admin')

@section('content')

<div class="card">
    <div class="card-header"><h3>Add Asset</h3></div>

    <form method="POST" action="{{ route('assets.store') }}">
        @csrf
        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-group">
                <label class="font-weight-bold">Asset Name</label>
                <input type="text" name="asset_name"
                       class="form-control @error('asset_name') is-invalid @enderror"
                       value="{{ old('asset_name') }}" required>
                @error('asset_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="font-weight-bold">Category</label>
                <select name="category_id"
                        class="form-control @error('category_id') is-invalid @enderror" required>
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="font-weight-bold">Quantity</label>
                <input type="number" name="quantity"
                       class="form-control @error('quantity') is-invalid @enderror"
                       value="{{ old('quantity', 1) }}" min="1" required>
                @error('quantity')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="font-weight-bold">Condition</label>
                <select name="condition_id"
                        class="form-control @error('condition_id') is-invalid @enderror" required>
                    <option value="">-- Select Condition --</option>
                    @foreach($conditions as $condition)
                        <option value="{{ $condition->id }}"
                            {{ old('condition_id') == $condition->id ? 'selected' : '' }}>
                            {{ $condition->name }}
                        </option>
                    @endforeach
                </select>
                @error('condition_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="font-weight-bold">Storage Location</label>
                <select name="location_id" id="locationSelect"
                        class="form-control @error('location_id') is-invalid @enderror" required>
                    <option value="">-- Select Location --</option>
                    @foreach($locations as $householder => $cells)
                        <optgroup label="{{ $householder }}">
                            @foreach($cells as $location)
                                <option value="{{ $location->id }}"
                                    {{ old('location_id') == $location->id ? 'selected' : '' }}>
                                    {{ $location->name }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
                @error('location_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="font-weight-bold">Notes</label>
                <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
            </div>

        </div>

        <div class="card-footer">
            <button class="btn btn-primary">
                <i class="fas fa-save mr-1"></i> Save Asset
            </button>
            <a href="{{ route('assets.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i> Back
            </a>
        </div>
    </form>
</div>

@endsection

@section('scripts')
<script>
    $(function () {
        $('#locationSelect').select2({
            placeholder: 'Search location…',
            allowClear: true,
            width: '100%',
        });
        var oldVal = "{{ old('location_id') }}";
        if (oldVal) {
            $('#locationSelect').val(oldVal).trigger('change');
        }
    });
</script>
@endsection