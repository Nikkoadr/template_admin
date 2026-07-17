@extends('layouts.master')

@section('title', 'User Detail')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">User Detail</h1>
        <div>
            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-edit fa-sm"></i> Edit
            </a>
            <a href="{{ route('users.index') }}" class="btn btn-sm btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm"></i> Back
            </a>
        </div>
    </div>

    <!-- User Info Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Profile Information</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th width="30%">ID</th>
                            <td>{{ $user->id }}</td>
                        </tr>
                        <tr>
                            <th>Name</th>
                            <td>{{ $user->name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $user->email }}</td>
                        </tr>
                        <tr>
                            <th>Registered</th>
                            <td>{{ $user->created_at->format('d M Y, H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Last Updated</th>
                            <td>{{ $user->updated_at->format('d M Y, H:i') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6 text-center">
                    <div class="p-5">
                        <div class="mx-auto mb-3">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&size=128&background=4e73df&color=fff&bold=true" 
                                 alt="{{ $user->name }}" 
                                 class="img-fluid rounded-circle border border-primary" 
                                 style="width: 150px; height: 150px; object-fit: cover;">
                        </div>
                        <h5>{{ $user->name }}</h5>
                        <p class="text-muted">{{ $user->email }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Info (optional) -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Activity</h6>
        </div>
        <div class="card-body">
            <p class="text-muted">User activity logs can be displayed here.</p>
        </div>
    </div>
@endsection