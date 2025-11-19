<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Apply for Rental' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="bi bi-camera"></i> LensLab
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('catalog') }}">Catalog</a>
                    </li>
                    @auth
                        @if(Auth::user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a>
                        </li>
                        @endif
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('profile.edit') }}">Profile</a>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Register</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="bi bi-file-earmark-text"></i> Apply for Rental</h4>
                    </div>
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

                        <!-- PENTING: tambahkan enctype untuk upload file -->
                        <form action="{{ route('rentals.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Item Selection -->
                            <div class="mb-3">
                                <label for="item_id" class="form-label">Select Item *</label>
                                <select name="item_id" id="item_id" class="form-select @error('item_id') is-invalid @enderror" required>
                                    <option value="">-- Choose Item --</option>
                                    @foreach($items as $item)
                                        <option value="{{ $item->item_id }}" 
                                                {{ old('item_id') == $item->item_id ? 'selected' : '' }}
                                                data-name="{{ $item->item_name }}"
                                                data-price="{{ $item->price_per_day }}"
                                                data-stock="{{ $item->stock }}"
                                                data-description="{{ $item->description }}">
                                            {{ $item->item_name }} - Rp{{ number_format($item->price_per_day, 0, ',', '.') }}/day (Stock: {{ $item->stock }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('item_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Item Detail Card -->
                            <div id="item-detail" class="card mb-3 border-info" style="display:none;">
                                <div class="card-header bg-info text-white">
                                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> Item Details</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm table-borderless mb-0">
                                        <tr>
                                            <th width="40%">Item Name:</th>
                                            <td id="detail-name" class="fw-bold">-</td>
                                        </tr>
                                        <tr>
                                            <th>Price per Day:</th>
                                            <td id="detail-price" class="text-success fw-bold">-</td>
                                        </tr>
                                        <tr>
                                            <th>Available Stock:</th>
                                            <td id="detail-stock" class="text-primary fw-bold">-</td>
                                        </tr>
                                        <tr>
                                            <th>Description:</th>
                                            <td id="detail-description">-</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <!-- Rental Start Date -->
                            <div class="mb-3">
                                <label for="rental_start" class="form-label">Rental Start Date *</label>
                                <input type="date" name="rental_start" id="rental_start" 
                                    class="form-control @error('rental_start') is-invalid @enderror" 
                                    value="{{ old('rental_start') }}" 
                                    min="{{ date('Y-m-d') }}" 
                                    required>
                                @error('rental_start')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Rental End Date -->
                            <div class="mb-3">
                                <label for="rental_end" class="form-label">Rental End Date *</label>
                                <input type="date" name="rental_end" id="rental_end" 
                                    class="form-control @error('rental_end') is-invalid @enderror" 
                                    value="{{ old('rental_end') }}" 
                                    min="{{ date('Y-m-d') }}" 
                                    required>
                                @error('rental_end')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Document Upload (PDF) -->
                            <div class="mb-3">
                                <label for="document" class="form-label">Upload Identity Document (PDF) *</label>
                                <input type="file" name="document" id="document" 
                                    class="form-control @error('document') is-invalid @enderror" 
                                    accept=".pdf" 
                                    required>
                                <div class="form-text">Upload your ID card or passport (PDF format, max 2MB)</div>
                                @error('document')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Submit Buttons -->
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send"></i> Submit Application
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
    
    <!-- Validation: End date must be after start date -->
    <script>
        document.getElementById('rental_start').addEventListener('change', function() {
            document.getElementById('rental_end').min = this.value;
        });

        // Show item details when item is selected
        document.getElementById('item_id').addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            
            if (this.value) {
                document.getElementById('item-detail').style.display = 'block';
                document.getElementById('detail-name').textContent = selected.dataset.name || '-';
                document.getElementById('detail-price').textContent = 'Rp ' + parseInt(selected.dataset.price).toLocaleString('id-ID');
                document.getElementById('detail-stock').textContent = selected.dataset.stock + ' units available';
                document.getElementById('detail-description').textContent = selected.dataset.description || 'No description available';
            } else {
                document.getElementById('item-detail').style.display = 'none';
            }
        });
    </script>
</body>
</html>
