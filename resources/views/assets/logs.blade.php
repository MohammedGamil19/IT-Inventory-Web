@extends('layouts.admin')

@section('content')

<div class="card">
    <div class="card-header">
        <h3>Asset History – {{ $asset->asset_name }}</h3>
        <a href="{{ route('assets.index') }}" class="btn btn-secondary float-right">
            Back
        </a>
    </div>

    
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Action</th>
                    <th>User</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
            @forelse($logs as $log)
                <tr>
                    <td>{{ ucfirst($log->action) }}</td>
                    <td>{{ $log->user->name ?? 'System' }}</td>
                    <td>{{ $log->created_at }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">
                        No history available.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection