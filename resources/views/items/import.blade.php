<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Import Items' }}</title>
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
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="bi bi-file-earmark-excel"></i> Import Items from Excel</h4>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Info Box -->
                        <div class="alert alert-info">
                            <h6><i class="bi bi-info-circle"></i> Excel File Format Requirements:</h6>
                            <p class="mb-2">Your Excel file must have the following columns (in order):</p>
                            <ol class="mb-0">
                                <li><strong>item_name</strong> - Name of the item</li>
                                <li><strong>category_id</strong> - Category ID (1-5)</li>
                                <li><strong>price_per_day</strong> - Price per day (numeric)</li>
                                <li><strong>stock</strong> - Available stock (integer)</li>
                                <li><strong>description</strong> - Item description</li>
                            </ol>
                            <p class="mt-2 mb-0"><small>The first row should contain column headers. <strong>item_photo</strong> is optional.</small></p>
                        </div>

                        <!-- Download Template -->
                        <div class="alert alert-warning">
                            <i class="bi bi-download"></i> <strong>Download Template:</strong> 
                            <a href="{{ route('items.template') }}" class="btn btn-sm btn-warning ms-2">
                                <i class="bi bi-file-earmark-excel"></i> Download Excel Template
                            </a>
                        </div>

                        <!-- Upload Form -->
                        <form action="{{ route('items.import') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label for="file" class="form-label">Select Excel File *</label>
                                <input type="file" name="file" id="file" 
                                    class="form-control @error('file') is-invalid @enderror" 
                                    accept=".xlsx,.xls" 
                                    required>
                                <div class="form-text">Upload Excel file (.xlsx or .xls format)</div>
                                @error('file')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-upload"></i> Import Items
                                </button>
                                <a href="{{ route('catalog') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Back to Catalog
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
