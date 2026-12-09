
<h2>Data Order</h2>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<a href="{{ route('order.create') }}">Tambah Order</a>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>ID Order</th>
        <th>Nama Pelanggan</th>
        <th>Nomor WA</th>
        <th>Tanggal</th>
        <th>Layanan</th>
        <th>Berat</th>
        <th>Aksi</th>
    </tr>

    @forelse($orders as $no => $order)
    <tr>
        <td>{{ $no + 1 }}</td>
        <td>{{ $order->id_order }}</td>
        <td>{{ $order->nama_pelanggan }}</td>
        <td>{{ $order->nomor_wa }}</td>
        <td>{{ $order->tanggal }}</td>
        <td>{{ $order->nama_layanan }}</td>
        <td>{{ $order->berat }} kg</td>
        <td>
            <a href="{{ route('order.edit', $order->id_order) }}">Edit</a>

            <form action="{{ route('order.destroy', $order->id_order) }}"
                  method="POST">
                @csrf
                @method('DELETE')

                <button type="submit"
                    onclick="return confirm('Yakin ingin menghapus data?')">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="8">Belum ada data order.</td>
    </tr>
    @endforelse
</table>
