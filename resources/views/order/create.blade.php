
<h2>Tambah Order</h2>

@if($errors->any())
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('order.store') }}" method="POST">
    @csrf

    <label>Nama Pelanggan</label>
    <input type="text" name="nama_pelanggan" required>

    <br><br>

    <label>Nomor WhatsApp</label>
    <input type="text" name="nomor_wa" required>

    <br><br>

    <label>Tanggal</label>
    <input type="date" name="tanggal" required>

    <br><br>

    <label>Layanan</label>
    <select name="id_layanan" required>
        <option value="">Pilih layanan</option>
        @foreach($layanans as $layanan)
            <option value="{{ $layanan->id_layanan }}"
                @selected(old('id_layanan') == $layanan->id_layanan)>
                {{ $layanan->nama_layanan }}
            </option>
        @endforeach
    </select>

    <br><br>

    <label>Berat (kg)</label>
    <input type="number" step="0.01" name="berat" required>

    <br><br>

    <button type="submit">Simpan</button>
    <a href="{{ route('order.index') }}">Kembali</a>
</form>
