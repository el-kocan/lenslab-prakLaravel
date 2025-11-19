<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Rental Applications' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">
                <i class="bi bi-camera"></i> LensLab - Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('rentals.index') }}">Rentals</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('catalog') }}">Catalog</a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="bi bi-file-earmark-text"></i> Rental Applications Management</h4>
                    </div>
                    <div class="card-body">
                        <!-- Export Filter Form -->
                        <div class="card mb-3 border-success">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0"><i class="bi bi-funnel"></i> Export Filter</h6>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('rentals.export') }}" method="GET" class="row g-3">
                                    <div class="col-md-8">
                                        <label class="form-label">Filter by Item (Optional)</label>
                                        <select name="item_id" class="form-select">
                                            <option value="">-- Export All Items --</option>
                                            @foreach(\App\Models\Item::orderBy('item_name')->get() as $item)
                                                <option value="{{ $item->item_id }}">{{ $item->item_name }}</option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">Select an item to export only rentals for that specific item</small>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">&nbsp;</label>
                                        <div class="d-grid gap-2">
                                            <button type="submit" class="btn btn-success">
                                                <i class="bi bi-file-earmark-excel"></i> Export to Excel
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- Statistics -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body">
                                        <h6>Total Applications</h6>
                                        <h3>{{ $rentals->count() }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body">
                                        <h6>Pending</h6>
                                        <h3>{{ $rentals->where('status', 'Pending')->count() }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body">
                                        <h6>Accepted</h6>
                                        <h3>{{ $rentals->where('status', 'Accepted')->count() }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-danger text-white">
                                    <div class="card-body">
                                        <h6>Rejected</h6>
                                        <h3>{{ $rentals->where('status', 'Rejected')->count() }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Rentals Table -->
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Applicant Name</th>
                                        <th>Email</th>
                                        <th>Item</th>
                                        <th>Rental Period</th>
                                        <th>Status</th>
                                        <th>Document</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($rentals as $rental)
                                        <tr>
                                            <td>{{ $rental->id }}</td>
                                            <td>{{ $rental->user->name }}</td>
                                            <td>{{ $rental->user->email }}</td>
                                            <td>{{ $rental->item->item_name }}</td>
                                            <td>
                                                {{ $rental->rental_start->format('d/m/Y') }} - 
                                                {{ $rental->rental_end->format('d/m/Y') }}
                                                <br>
                                                <small class="text-muted">({{ $rental->rental_start->diffInDays($rental->rental_end) }} days)</small>
                                            </td>
                                            <td>
                                                @if($rental->status === 'Pending')
                                                    <span class="badge bg-warning">{{ $rental->status }}</span>
                                                @elseif($rental->status === 'Accepted')
                                                    <span class="badge bg-success">{{ $rental->status }}</span>
                                                @else
                                                    <span class="badge bg-danger">{{ $rental->status }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($rental->document)
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ asset('storage/' . $rental->document) }}" 
                                                           target="_blank" 
                                                           class="btn btn-sm btn-info"
                                                           title="View in browser">
                                                            <i class="bi bi-eye"></i> View
                                                        </a>
                                                        <a href="{{ asset('storage/' . $rental->document) }}" 
                                                           download
                                                           class="btn btn-sm btn-primary"
                                                           title="Download PDF">
                                                            <i class="bi bi-download"></i> Download
                                                        </a>
                                                    </div>
                                                @else
                                                    <span class="badge bg-secondary">No Document</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    @if($rental->status === 'Pending')
                                                        <!-- Accept Button -->
                                                        <form action="{{ route('rentals.update', $rental->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="status" value="Accepted">
                                                            <button type="submit" class="btn btn-sm btn-success" 
                                                                onclick="return confirm('Accept this rental application?')">
                                                                <i class="bi bi-check-circle"></i>
                                                            </button>
                                                        </form>
                                                        
                                                        <!-- Reject Button -->
                                                        <form action="{{ route('rentals.update', $rental->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="status" value="Rejected">
                                                            <button type="submit" class="btn btn-sm btn-danger" 
                                                                onclick="return confirm('Reject this rental application?')">
                                                                <i class="bi bi-x-circle"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                    
                                                    <!-- Delete Button -->
                                                    <form action="{{ route('rentals.destroy', $rental->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-dark" 
                                                            onclick="return confirm('Delete this rental record?')">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-4">
                                                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                                <p class="mt-2">No rental applications yet</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
