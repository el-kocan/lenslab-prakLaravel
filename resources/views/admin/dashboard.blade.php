<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Dashboard' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <!-- Header Admin -->
                <div class="card border-danger mb-4">
                    <div class="card-body bg-danger text-white">
                        <h2><i class="bi bi-shield-lock"></i> Admin Dashboard - LensLab</h2>
                        <p class="mb-0">Selamat datang, <strong>{{ Auth::user()->name }}</strong> (Administrator)</p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h4><i class="bi bi-gear"></i> Menu Admin</h4>
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <a href="{{ route('admin.items') }}" class="list-group-item list-group-item-action">
                                <i class="bi bi-collection text-primary"></i> Manage Items
                            </a>
                            <a href="{{ route('admin.users') }}" class="list-group-item list-group-item-action">
                                <i class="bi bi-people text-success"></i> Manage Users
                            </a>
                            <a href="{{ route('admin.statistics') }}" class="list-group-item list-group-item-action">
                                <i class="bi bi-bar-chart text-warning"></i> View Statistics
                            </a>
                            <a href="{{ route('items.create') }}" class="list-group-item list-group-item-action">
                                <i class="bi bi-plus-circle text-info"></i> Add New Item
                            </a>
                            <a href="{{ route('catalog') }}" class="list-group-item list-group-item-action">
                                <i class="bi bi-list-ul text-secondary"></i> View Catalog
                            </a>
                            <a href="{{ route('profile.view') }}" class="list-group-item list-group-item-action">
                                <i class="bi bi-person-circle text-primary"></i> My Profile
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card border-primary">
                            <div class="card-body text-center">
                                <i class="bi bi-collection fs-1 text-primary"></i>
                                <h5 class="card-title mt-2">Total Items</h5>
                                <h3 class="text-primary">{{ \App\Models\Item::count() }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-success">
                            <div class="card-body text-center">
                                <i class="bi bi-people fs-1 text-success"></i>
                                <h5 class="card-title mt-2">Total Users</h5>
                                <h3 class="text-success">{{ \App\Models\User::count() }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-warning">
                            <div class="card-body text-center">
                                <i class="bi bi-boxes fs-1 text-warning"></i>
                                <h5 class="card-title mt-2">Total Stock</h5>
                                <h3 class="text-warning">{{ \App\Models\Item::sum('stock') }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Admin Menu -->
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h4><i class="bi bi-gear"></i> Menu Admin</h4>
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <a href="{{ route('items.create') }}" class="list-group-item list-group-item-action">
                                <i class="bi bi-plus-circle text-success"></i> Tambah Item Baru
                            </a>
                            <a href="{{ route('catalog') }}" class="list-group-item list-group-item-action">
                                <i class="bi bi-list-ul text-primary"></i> Kelola Semua Items
                            </a>
                            <a href="{{ route('profile.edit') }}" class="list-group-item list-group-item-action">
                                <i class="bi bi-person-gear text-warning"></i> Edit Profile
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Recent Items -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5><i class="bi bi-clock-history"></i> 5 Items Terbaru</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nama Item</th>
                                    <th>Harga/Hari</th>
                                    <th>Stok</th>
                                    <th>Dibuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(\App\Models\Item::orderBy('created_at', 'desc')->take(5)->get() as $item)
                                <tr>
                                    <td>{{ $item->item_name }}</td>
                                    <td>Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</td>
                                    <td><span class="badge bg-success">{{ $item->stock }}</span></td>
                                    <td>{{ $item->created_at->diffForHumans() }}</td>
                                    <td>
                                        <a href="{{ route('items.edit', $item->item_id) }}" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Back Button -->
                <div class="mt-4">
                    <a href="{{ route('catalog') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali ke Catalog
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>