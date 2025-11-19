<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalog Items - LensLab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>{{ $title ?? 'Katalog Items' }}</h2>
            
            @auth
                <div class="dropdown">
                    <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person"></i> {{ Auth::user()->name }}
                    </button>
                    <ul class="dropdown-menu">
                        <li>
                            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                @csrf
                                <button class="dropdown-item" type="submit">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <div>
                    <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                </div>
            @endauth
        </div>

        {{-- Alert Success --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Alert Error --}}
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

    <div class="container mt-4">
    <h2>{{ $title ?? 'Katalog Items' }}</h2>

    {{-- Action Buttons --}}
    <div class="row mb-4">
        <div class="col-12">
            @auth
                @if(Auth::user()->role === 'admin')
                    <div class="alert alert-info d-flex justify-content-between align-items-center">
                        <div>
                            <i class="bi bi-shield-lock"></i> 
                            Anda login sebagai <strong>Admin</strong>. 
                            <a href="{{ route('admin.dashboard') }}" class="alert-link">Lihat Dashboard Admin</a>
                        </div>
                        <div>
                            <a href="{{ route('rentals.index') }}" class="btn btn-primary btn-sm me-2">
                                <i class="bi bi-file-earmark-text"></i> Manage Rentals
                            </a>
                            <a href="{{ route('items.import.form') }}" class="btn btn-success btn-sm">
                                <i class="bi bi-upload"></i> Import Items
                            </a>
                        </div>
                    </div>
                @else
                    <div class="alert alert-success">
                        <i class="bi bi-camera"></i> 
                        Tertarik sewa kamera? 
                        <a href="{{ route('rentals.create') }}" class="btn btn-success btn-sm ms-2">
                            <i class="bi bi-file-earmark-plus"></i> Apply for Rental
                        </a>
                    </div>
                @endif
            @else
                <div class="alert alert-warning">
                    <i class="bi bi-info-circle"></i> 
                    Silakan <a href="{{ route('login') }}" class="alert-link">login</a> untuk mengajukan rental kamera.
                </div>
            @endauth
        </div>
    </div>

        <!-- Form Pencarian dan Filter Section -->
        <div class="row mb-4">
            <!-- Form Pencarian -->
            <div class="col-md-6">
                <form method="GET" action="/catalog" class="d-flex">
                    <!-- Hidden field untuk mempertahankan filter kategori -->
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    
                    <input type="text" 
                           name="search" 
                           class="form-control me-2" 
                           placeholder="Cari berdasarkan nama item..." 
                           value="{{ $search ?? request('search') }}"
                           autocomplete="off">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </form>
            </div>
        </div>


        <!-- filter section -->
        <div class="row mb-3">
            <div class="col-md-4">
                <form method="GET" action="/catalog">
                    <label for="category" class="form-label">Filter Kategori:</label>
                    <select name="category" id="category" class="form-select" onchange="this.form.submit()">
                        <option value="all" {{ (request('category') == 'all' || !request('category')) ? 'selected' : '' }}>
                            Semua Kategori
                        </option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (request('category') == $cat->id) ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div class="col-md-8 d-flex align-items-end">
                @if(request('category') && request('category') != 'all')
                <a href="/catalog" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-x"></i> Bersihkan Filter
                </a>
                @endif
            </div>
        </div>

        <!-- Info Pencarian -->
        @if(request('search') || (request('category') && request('category') != 'all'))
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i>
            @if(request('search') && (request('category') && request('category') != 'all'))
                Menampilkan hasil pencarian <strong>"{{ request('search') }}"</strong> 
                dalam kategori <strong>{{ $categories->firstWhere('id', request('category'))->name ?? 'Unknown' }}</strong>
            @elseif(request('search'))
                Menampilkan hasil pencarian <strong>"{{ request('search') }}"</strong>
            @elseif(request('category') && request('category') != 'all')
                Menampilkan items dalam kategori <strong>{{ $categories->firstWhere('id', request('category'))->name ?? 'Unknown' }}</strong>
            @endif
            - Ditemukan {{ $total_items }} item(s)
        </div>
        @endif

        <!-- Statistik Section -->
        <div class="row mb-4">
            <div class="col-12">
                <h4><i class="bi bi-bar-chart"></i> Statistik Items</h4>
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="card border-primary">
                            <div class="card-body text-center">
                                <i class="bi bi-collection fs-1 text-primary"></i>
                                <h5 class="card-title mt-2">Total Items</h5>
                                <h3 class="text-primary">{{ $total_items ?? 0 }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-success">
                            <div class="card-body text-center">
                                <i class="bi bi-boxes fs-1 text-success"></i>
                                <h5 class="card-title mt-2">Total Stok</h5>
                                <h3 class="text-success">{{ $total_stock ?? 0 }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-danger">
                            <div class="card-body text-center">
                                <i class="bi bi-arrow-up-circle fs-1 text-danger"></i>
                                <h5 class="card-title mt-2">Harga Tertinggi</h5>
                                <h3 class="text-danger">
                                    Rp {{ number_format($price_max ?? 0, 0, ',', '.') }}
                                </h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-warning">
                            <div class="card-body text-center">
                                <i class="bi bi-arrow-down-circle fs-1 text-warning"></i>
                                <h5 class="card-title mt-2">Harga Terendah</h5>
                                <h3 class="text-warning">
                                    Rp {{ number_format($price_min ?? 0, 0, ',', '.') }}
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- items table -->
        @if(isset($items) && $items->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Item</th>
                        <th>Kategori</th>
                        <th>Harga/Hari</th>
                        <th>Stok</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td> 
                        <td> 
                            @if(request('search'))
                                {!! str_ireplace(request('search'), '<mark>' . request('search') . '</mark>', $item->item_name) !!}
                            @else
                                {{ $item->item_name }}
                            @endif
                        </td>
                        <td>
                            @php
                                $categoryNames = [
                                    1 => 'DSLR Camera',
                                    2 => 'Mirrorless Camera', 
                                    3 => 'Lens',
                                    4 => 'Tripod',
                                    5 => 'Gimbal',
                                    6 => 'Flash'
                                ];
                            @endphp
                            <span class="badge bg-secondary">
                                {{ $categoryNames[$item->category_id] ?? 'Unknown' }}
                            </span>
                        </td>
                        <td>
                            <strong class="text-success">
                                Rp {{ number_format($item->price_per_day, 0, ',', '.') }}
                            </strong>
                        </td>
                        <td>
                            <span class="badge {{ $item->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                {{ $item->stock }}
                            </span>
                        </td>
                        <td>{{ Str::limit($item->description, 50) }}</td>
                        <td>
                            {{-- Tombol Detail untuk semua user --}}
                            <a href="{{ route('items.show', $item->item_id) }}" class="btn btn-info btn-sm me-1">
                                <i class="bi bi-eye"></i> Detail
                            </a>

                            @auth
                                @if(Auth::user()->role === 'admin')
                                    {{-- Tombol Edit hanya untuk Admin --}}
                                    <a href="{{ route('items.edit', $item->item_id) }}" class="btn btn-warning btn-sm me-1">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                @endif
                            @endauth
                            
                            {{-- Tombol Delete dengan Form --}}
                            <form method="POST" 
                                action="{{ route('items.destroy', $item->item_id) }}" 
                                style="display: inline;"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus item: {{ $item->item_name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="button" 
                                        class="btn btn-danger btn-sm"
                                        onclick="confirmDelete({{ $item->item_id }}, '{{ $item->item_name }}')">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            <p class="text-muted">Total items: {{ $items->count() }}</p>
        </div>
        @else
        <div class="alert alert-info">
            <h4>Tidak ada data items</h4>
            <p>{{ request('category') && request('category') != 'all' ? 'Tidak ada items dalam kategori ini.' : 'Belum ada data items dalam database.' }}</p>
        </div>
        @endif
        
        <!-- Action Buttons -->
        <div class="mt-4">
            <a href="/" class="btn btn-primary">
                <i class="bi bi-house"></i> Kembali ke Beranda
            </a>
            <a href="{{ route('items.create') }}" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Tambah Item Baru
            </a>
        </div>
    </div>
    
    <!-- Modal Konfirmasi Delete -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-triangle text-danger"></i> Konfirmasi Hapus
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus item:</p>
                    <p><strong id="itemNameToDelete"></strong></p>
                    <p class="text-muted">Data yang dihapus tidak dapat dikembalikan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Script untuk menghandle modal delete
        function confirmDelete(itemId, itemName) {
            document.getElementById('itemNameToDelete').textContent = itemName;
            document.getElementById('deleteForm').action = '/items/' + itemId;
            
            var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            deleteModal.show();
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>