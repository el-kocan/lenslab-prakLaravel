<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku</title>
</head>
<body>
    <h1>Daftar Buku</h1>
    <form method="GET" action="/buku">
        <label for="penulis">Filter Penulis:</label>
        <select name="penulis" id="penulis" onchange="this.form.submit()">
            <option value="all">Semua Penulis</option>
            @foreach($penulis as $p)
                <option value="{{ $p }}" {{ ($nama_penulis == $p) ? 'selected' : '' }}>
                    {{ $p }}
                </option>
            @endforeach
            <option value="clear" {{ ($nama_penulis == 'clear') ? 'selected' : '' }}>Bersihkan Filter</option>
        </select>
    </form>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Harga</th>
                <th>Tanggal Terbit</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data_buku as $buku)
            <tr>
                <td>{{ $buku->id }}</td>
                <td>{{ $buku->judul }}</td>
                <td>{{ $buku->penulis }}</td>
                <td>Rp {{ number_format($buku->harga, 2, ',', '.') }}</td>
                <td>{{ $buku->tgl_terbit }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <hr>

    <h3>Statistik Buku</h3>
    <div style="display: flex; gap: 20px;">
        <div style="padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            <strong>Total Buku:</strong> {{ $total_buku }}
        </div>
        <div style="padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            <strong>Total Harga:</strong> Rp {{ number_format($total_harga, 0, ',', '.') }}
        </div>
        <div style="padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            <strong>Harga Tertinggi:</strong> Rp {{ number_format($harga_max, 0, ',', '.') }}
        </div>
        <div style="padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            <strong>Harga Terendah:</strong> Rp {{ number_format($harga_min, 0, ',', '.') }}
        </div>
    </div>
</body>
</html>