@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Categories</h3>
    </div>

    <div class="card-body">

        {{-- Add New Category --}}
        <form method="POST" action="{{ route('categories.store') }}" class="mb-4">
            @csrf
            <div class="input-group">
                <input
                    type="text"
                    name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    placeholder="New category name (e.g. Networking)"
                    value="{{ old('name') }}"
                    required>
                <div class="input-group-append">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus mr-1"></i> Add Category
                    </button>
                </div>
            </div>
            @error('name')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </form>

        {{-- Categories Table --}}
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th width="150">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $category->name }}</td>
                        <td>
                            <button
                                type="button"
                                class="btn btn-warning btn-sm edit-btn"
                                data-id="{{ $category->id }}"
                                data-name="{{ $category->name }}"
                                data-url="{{ route('categories.update', $category) }}">
                                Edit
                            </button>

                            <form action="{{ route('categories.destroy', $category) }}"
                                  method="POST"
                                  class="delete-form"
                                  style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm delete-btn">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">No categories found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Hidden update form --}}
<form id="update-form" method="POST" style="display:none;">
    @csrf
    @method('PUT')
    <input type="hidden" name="name" id="update-name-input">
</form>

@endsection

@section('scripts')
<script>
    // EDIT
    document.querySelectorAll('.edit-btn').forEach(button => {
        button.addEventListener('click', async function () {
            const currentName = this.dataset.name;
            const url         = this.dataset.url;

            const { value: newName } = await Swal.fire({
                title: 'Edit Category',
                input: 'text',
                inputLabel: 'Enter new name',
                inputValue: currentName,
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                inputValidator: (value) => {
                    if (!value.trim()) return 'Name cannot be empty.';
                }
            });

            if (newName && newName.trim() !== currentName) {
                const form  = document.getElementById('update-form');
                const input = document.getElementById('update-name-input');
                form.action = url;
                input.value = newName.trim();
                form.submit();
            }
        });
    });

    // DELETE
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function () {
            const form = this.closest('.delete-form');

            Swal.fire({
                title: 'Delete Category?',
                text: 'Warning: All assets linked to this category will also be permanently deleted!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    });
</script>
@endsection