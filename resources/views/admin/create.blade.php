
<h2>Tambah Admin</h2>

<form action="{{ route('admin.store') }}" method="POST">
    @csrf

    <label>Nama</label>
    <input type="text" name="nama" required>

    <br><br>

    <label>Email</label>
    <input type="email" name="email" required>

    <br><br>

    <button type="submit">Simpan</button>
</form>
