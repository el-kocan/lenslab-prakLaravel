<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'My Profile' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <!-- Profile Card -->
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4><i class="bi bi-person-circle"></i> My Profile</h4>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4 text-center">
                                <i class="bi bi-person-circle fs-1 text-primary"></i>
                                <h5 class="mt-2">{{ $user->name }}</h5>
                                <span class="badge {{ $user->role === 'admin' ? 'bg-danger' : 'bg-secondary' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </div>
                            <div class="col-md-8">
                                <table class="table">
                                    <tr>
                                        <th width="40%">Name:</th>
                                        <td>{{ $user->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email:</th>
                                        <td>{{ $user->email }}</td>
                                    </tr>
                                    <tr>
                                        <th>Role:</th>
                                        <td>
                                            <span class="badge {{ $user->role === 'admin' ? 'bg-danger' : 'bg-secondary' }}">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Member Since:</th>
                                        <td>{{ $user->created_at->format('d M Y') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email Verified:</th>
                                        <td>
                                            @if($user->email_verified_at)
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle"></i> Verified
                                                </span>
                                            @else
                                                <span class="badge bg-warning">
                                                    <i class="bi bi-exclamation-circle"></i> Not Verified
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="d-grid gap-2">
                            <a href="{{ route('profile.edit') }}" class="btn btn-warning">
                                <i class="bi bi-pencil"></i> Edit Profile
                            </a>
                            
                            @if($user->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-danger">
                                <i class="bi bi-shield-lock"></i> Go to Admin Dashboard
                            </a>
                            @endif
                            
                            <a href="{{ route('catalog') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Back to Catalog
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Stats Card (if admin) -->
                @if($user->role === 'admin')
                <div class="card mt-3">
                    <div class="card-header bg-dark text-white">
                        <h5><i class="bi bi-bar-chart"></i> Quick Stats</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-6">
                                <h3 class="text-primary">{{ \App\Models\Item::count() }}</h3>
                                <p class="text-muted">Total Items</p>
                            </div>
                            <div class="col-md-6">
                                <h3 class="text-success">{{ \App\Models\User::count() }}</h3>
                                <p class="text-muted">Total Users</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>