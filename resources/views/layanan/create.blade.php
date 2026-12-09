
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Layanan</title>
</head>
<body>
    <main>
        <h1>Tambah Layanan</h1>

        <form action="{{ route('layanan.store') }}" method="POST">
            @csrf

            <div>
                <label for="nama_layanan">Nama layanan</label>
                <input
                    id="nama_layanan"
                    type="text"
                    name="nama_layanan"
                    value="{{ old('nama_layanan') }}"
                    maxlength="100"
                    required
                >
                @error('nama_layanan')
                    <p role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="harga_layanan">Harga layanan</label>
                <input
                    id="harga_layanan"
                    type="number"
                    name="harga_layanan"
                    value="{{ old('harga_layanan') }}"
                    min="0"
                    step="any"
                    required
                >
                @error('harga_layanan')
                    <p role="alert">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">Simpan</button>
            <a href="{{ route('layanan.index') }}">Kembali</a>
        </form>
    </main>
</body>
</html>
