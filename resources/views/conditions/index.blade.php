@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Conditions</h3>
    </div>

    <div class="card-body">


        {{-- Add New Condition --}}
        <form method="POST" action="{{ route('conditions.store') }}" class="mb-4">
            @csrf
            <div class="input-group">
                <input
                    type="text"
                    name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    placeholder="New condition name (e.g. Refurbished)"
                    value="{{ old('name') }}"
                    required>
                <div class="input-group-append">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus mr-1"></i> Add Condition
                    </button>
                </div>
            </div>
            @error('name')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </form>

        {{-- Conditions Table --}}
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th width="150">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($conditions as $condition)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $condition->name }}</td>
                        <td>
                            <button
                                type="button"
                                class="btn btn-warning btn-sm edit-btn"
                                data-id="{{ $condition->id }}"
                                data-name="{{ $condition->name }}"
                                data-url="{{ route('conditions.update', $condition) }}">
                                Edit
                            </button>

                            <form action="{{ route('conditions.destroy', $condition) }}"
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
                        <td colspan="3" class="text-center">No conditions found</td>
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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // EDIT
    document.querySelectorAll('.edit-btn').forEach(button => {
        button.addEventListener('click', async function () {
            const id          = this.dataset.id;
            const currentName = this.dataset.name;
            const url         = this.dataset.url;

            const { value: newName } = await Swal.fire({
                title: 'Edit Condition',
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
                title: 'Delete Condition?',
                text: 'Assets using this condition will lose their condition value.',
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