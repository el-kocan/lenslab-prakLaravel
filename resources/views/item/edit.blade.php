<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item - LensLab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="bi bi-pencil"></i> Edit Item</h4>
                    </div>
                    <div class="card-body">
                        {{-- Form Edit Item sesuai ketentuan --}}
                        <form method="post" action="{{ route('items.update', $item->item_id) }}">
                            @csrf
                            @method('PUT')

                            {{-- Nama Item --}}
                            <div class="mb-3">
                                <label for="item_name" class="form-label">Nama Item</label>
                                <input type="text" 
                                       name="item_name" 
                                       id="item_name"
                                       class="form-control @error('item_name') is-invalid @enderror" 
                                       value="{{ $item->item_name }}" 
                                       required>
                                @error('item_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Kategori --}}
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Kategori</label>
                                <select name="category_id" 
                                        id="category_id" 
                                        class="form-select @error('category_id') is-invalid @enderror" 
                                        required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach($categoryList as $id => $name)
                                        <option value="{{ $id }}" 
                                                {{ $item->category_id == $id ? 'selected' : '' }}>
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
                                <label for="price_per_day" class="form-label">Harga per Hari</label>
                                <input type="number" 
                                       name="price_per_day" 
                                       id="price_per_day"
                                       class="form-control @error('price_per_day') is-invalid @enderror" 
                                       value="{{ $item->price_per_day }}" 
                                       min="0" 
                                       step="1000"
                                       required>
                                @error('price_per_day')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Stok --}}
                            <div class="mb-3">
                                <label for="stock" class="form-label">Stok</label>
                                <input type="number" 
                                       name="stock" 
                                       id="stock"
                                       class="form-control @error('stock') is-invalid @enderror" 
                                       value="{{ $item->stock }}" 
                                       min="0" 
                                       required>
                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Deskripsi --}}
                            <div class="mb-3">
                                <label for="description" class="form-label">Deskripsi</label>
                                <textarea name="description" 
                                          id="description" 
                                          class="form-control @error('description') is-invalid @enderror" 
                                          rows="4">{{ $item->description }}</textarea>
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
                                       value="{{ $item->item_photo }}" 
                                       placeholder="nama_file.jpg">
                                <small class="form-text text-muted">
                                    Current: {{ $item->item_photo ?? 'Tidak ada foto' }}
                                </small>
                            </div>

                            {{-- Tombol Submit --}}
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('items.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle"></i> Update Item
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>