@extends('layouts.admin')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        {{-- Flash Messages --}}
        @if(session('status') === 'profile-updated')
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle mr-2"></i> Profile updated successfully.
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif
        @if(session('status') === 'password-updated')
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle mr-2"></i> Password updated successfully.
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        {{-- ===== PROFILE INFORMATION ===== --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user mr-2"></i> Profile Information
                </h3>
            </div>
            <div class="card-body">
                <p class="text-muted mb-4">Update your account's profile information and email address.</p>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')

                    {{-- Name --}}
                    <div class="form-group">
                        <label for="name" class="font-weight-bold">Name</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $user->name) }}"
                            required
                            autofocus
                            autocomplete="name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="form-group">
                        <label for="email" class="font-weight-bold">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email) }}"
                            required
                            autocomplete="username">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                            <div class="mt-2">
                                <span class="badge badge-warning">Unverified</span>
                                <form id="send-verification" method="POST" action="{{ route('verification.send') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-link btn-sm p-0 ml-2">
                                        Re-send verification email
                                    </button>
                                </form>
                                @if (session('status') === 'verification-link-sent')
                                    <p class="text-success small mt-1">
                                        A new verification link has been sent to your email address.
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>

        {{-- ===== UPDATE PASSWORD ===== --}}
        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-lock mr-2"></i> Update Password
                </h3>
            </div>
            <div class="card-body">
                <p class="text-muted mb-4">Ensure your account is using a long, random password to stay secure.</p>

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    {{-- Current Password --}}
                    <div class="form-group">
                        <label for="current_password" class="font-weight-bold">Current Password</label>
                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif"
                            autocomplete="current-password">
                        @if($errors->updatePassword->has('current_password'))
                            <div class="invalid-feedback">
                                {{ $errors->updatePassword->first('current_password') }}
                            </div>
                        @endif
                    </div>

                    {{-- New Password --}}
                    <div class="form-group">
                        <label for="new_password" class="font-weight-bold">New Password</label>
                        <input
                            type="password"
                            id="new_password"
                            name="password"
                            class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif"
                            autocomplete="new-password">
                        @if($errors->updatePassword->has('password'))
                            <div class="invalid-feedback">
                                {{ $errors->updatePassword->first('password') }}
                            </div>
                        @endif
                    </div>

                    {{-- Confirm Password --}}
                    <div class="form-group">
                        <label for="password_confirmation" class="font-weight-bold">Confirm Password</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control @if($errors->updatePassword->has('password_confirmation')) is-invalid @endif"
                            autocomplete="new-password">
                        @if($errors->updatePassword->has('password_confirmation'))
                            <div class="invalid-feedback">
                                {{ $errors->updatePassword->first('password_confirmation') }}
                            </div>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-key mr-1"></i> Update Password
                    </button>
                </form>
            </div>
        </div>

        {{-- ===== DELETE ACCOUNT ===== --}}
        <div class="card mt-3 border-danger">
            <div class="card-header bg-danger text-white">
                <h3 class="card-title">
                    <i class="fas fa-trash mr-2"></i> Delete Account
                </h3>
            </div>
            <div class="card-body">
                <p class="text-muted mb-4">
                    Once your account is deleted, all of its resources and data will be permanently deleted.
                    Before deleting your account, please download any data or information that you wish to retain.
                </p>

                <button
                    type="button"
                    class="btn btn-danger"
                    data-toggle="modal"
                    data-target="#deleteAccountModal">
                    <i class="fas fa-user-times mr-1"></i> Delete Account
                </button>
            </div>
        </div>

    </div>
</div>

{{-- ===== DELETE ACCOUNT MODAL ===== --}}
<div class="modal fade" id="deleteAccountModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle mr-2"></i> Delete Account
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')

                <div class="modal-body">
                    <p class="text-dark font-weight-bold">Are you sure you want to delete your account?</p>
                    <p class="text-muted small">
                        Once your account is deleted, all of its resources and data will be permanently deleted.
                        Please enter your password to confirm.
                    </p>

                    <div class="form-group mt-3">
                        <label for="delete_password" class="font-weight-bold">Password</label>
                        <input
                            type="password"
                            id="delete_password"
                            name="password"
                            class="form-control @if($errors->userDeletion->has('password')) is-invalid @endif"
                            placeholder="Enter your password">
                        @if($errors->userDeletion->has('password'))
                            <div class="invalid-feedback">
                                {{ $errors->userDeletion->first('password') }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash mr-1"></i> Permanently Delete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Auto-open modal if deletion had errors --}}
@if($errors->userDeletion->isNotEmpty())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        $('#deleteAccountModal').modal('show');
    });
</script>
@endif

@endsection