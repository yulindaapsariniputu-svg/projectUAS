
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Layanan</title>
</head>
<body>
    <main>
        <h1>Data Layanan</h1>

        @if (session('success'))
            <p role="status">{{ session('success') }}</p>
        @endif

        <p><a href="{{ route('layanan.create') }}">Tambah Layanan</a></p>

        @if ($layanan->isEmpty())
            <p>Belum ada data layanan.</p>
        @else
            <table border="1" cellpadding="10">
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">ID Layanan</th>
                        <th scope="col">Nama Layanan</th>
                        <th scope="col">Harga Layanan</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($layanan as $no => $data)
                        <tr>
                            <td>{{ $no + 1 }}</td>
                            <td>{{ $data->id_layanan }}</td>
                            <td>{{ $data->nama_layanan }}</td>
                            <td>{{ $data->harga_layanan }}</td>
                            <td>
                                <a href="{{ route('layanan.edit', $data->id_layanan) }}">Edit</a>

                                <form
                                    action="{{ route('layanan.destroy', $data->id_layanan) }}"
                                    method="POST"
                                    style="display: inline"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        onclick="return confirm('Hapus data layanan ini?')"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </main>
</body>
</html>
