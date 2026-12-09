
<h2>Edit Admin</h2>

<form action="{{ route('admin.update', $admin->id_admin) }}"
      method="POST">
    @csrf
    @method('PUT')

    <label>Nama</label>
    <input type="text" name="nama"
           value="{{ $admin->nama }}" required>

    <br><br>

    <label>Email</label>
    <input type="email" name="email"
           value="{{ $admin->email }}" required>

    <br><br>

    <button type="submit">Update</button>
</form>
