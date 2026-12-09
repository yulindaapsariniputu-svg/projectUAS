
<h2>Data Admin</h2>

@if(session('success'))
    <p style="color: green">{{ session('success') }}</p>
@endif

<a href="{{ route('admin.create') }}">Tambah Admin</a>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>ID Admin</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Aksi</th>
    </tr>

    @foreach($admin as $no => $data)
    <tr>
        <td>{{ $no + 1 }}</td>
        <td>{{ $data->id_admin }}</td>
        <td>{{ $data->nama }}</td>
        <td>{{ $data->email }}</td>
        <td>
            <a href="{{ route('admin.edit', $data->id_admin) }}">
                Edit
            </a>

            <form action="{{ route('admin.destroy', $data->id_admin) }}"
                  method="POST" style="display:inline">
                @csrf
                @method('DELETE')

                <button type="submit"
                    onclick="return confirm('Hapus data admin?')">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
