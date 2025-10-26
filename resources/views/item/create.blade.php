<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Item Baru - LensLab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h4><i class="bi bi-plus-circle"></i> Tambah Item Baru</h4>
                    </div>
                    <div class="card-body">
                        {{-- Form Create Item --}}
                        <form method="post" action="{{ route('items.store') }}">
                            @csrf

                            {{-- Nama Item --}}
                            <div class="mb-3">
                                <label for="item_name" class="form-label">Nama Item <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="item_name" 
                                       id="item_name"
                                       class="form-control @error('item_name') is-invalid @enderror" 
                                       value="{{ old('item_name') }}" 
                                       placeholder="Contoh: Canon EOS R5"
                                       required>
                                @error('item_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Kategori --}}
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select name="category_id" 
                                        id="category_id" 
                                        class="form-select @error('category_id') is-invalid @enderror" 
                                        required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach($categoryList as $id => $name)
                                        <option value="{{ $id }}" {{ old('category_id') == $id ? 'selected' : '' }}>
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Harga per Hari --}}
                            <div class="mb-3">
                                <label for="price_per_day" class="form-label">Harga per Hari (Rp) <span class="text-danger">*</span></label>
                                <input type="number" 
                                       name="price_per_day" 
                                       id="price_per_day"
                                       class="form-control @error('price_per_day') is-invalid @enderror" 
                                       value="{{ old('price_per_day') }}" 
                                       min="0" 
                                       step="1000"
                                       placeholder="250000"
                                       required>
                                @error('price_per_day')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Masukkan harga dalam Rupiah</small>
                            </div>

                            {{-- Stok --}}
                            <div class="mb-3">
                                <label for="stock" class="form-label">Stok <span class="text-danger">*</span></label>
                                <input type="number" 
                                       name="stock" 
                                       id="stock"
                                       class="form-control @error('stock') is-invalid @enderror" 
                                       value="{{ old('stock') }}" 
                                       min="0" 
                                       placeholder="5"
                                       required>
                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Jumlah item yang tersedia</small>
                            </div>

                            {{-- Deskripsi --}}
                            <div class="mb-3">
                                <label for="description" class="form-label">Deskripsi</label>
                                <textarea name="description" 
                                          id="description" 
                                          class="form-control @error('description') is-invalid @enderror" 
                                          rows="4" 
                                          placeholder="Deskripsi detail tentang item ini...">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Foto Item --}}
                            <div class="mb-3">
                                <label for="item_photo" class="form-label">Foto Item</label>
                                <input type="text" 
                                       name="item_photo" 
                                       id="item_photo"
                                       class="form-control" 
                                       value="{{ old('item_photo') }}" 
                                       placeholder="canon-eos-r5.jpg">
                                <small class="form-text text-muted">Nama file foto (opsional)</small>
                            </div>

                            {{-- Tombol Submit --}}
                            <div class="d-flex justify-content-between">
                                <a href="/catalog" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Kembali ke Catalog
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle"></i> Simpan Item
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Info Helper --}}
                <div class="card mt-3">
                    <div class="card-body">
                        <h6><i class="bi bi-info-circle"></i> Tips:</h6>
                        <ul class="mb-0">
                            <li>Nama item harus unik dan deskriptif</li>
                            <li>Harga dalam Rupiah tanpa titik atau koma</li>
                            <li>Stok menunjukkan jumlah item yang bisa disewa</li>
                            <li>Deskripsi membantu customer memahami spesifikasi item</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>