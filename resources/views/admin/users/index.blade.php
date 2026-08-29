@extends('layouts.admin')

@section('title', 'Data User')

@section('content')
<a href="{{ route('users.create') }}" class="btn btn-primary mb-3">Tambah User</a>

<table class="table">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $u)
        <tr>
            <td>{{ $u->name }}</td>
            <td>{{ $u->username }}</td>
            <td>{{ $u->email }}</td>
            <td><span class="status-badge status-selesai">{{ $u->role }}</span></td>
            <td>
                {{--
                    Admin bisa kelola siapa saja.
                    Petugas (isAdmin = false) hanya boleh kelola baris dengan role customer;
                    baris lain (petugas) hanya tampil sebagai info, tanpa tombol aksi.
                --}}
                @if($isAdmin || $u->role === 'customer')
                    <a href="{{ route('users.edit', $u->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('users.destroy', $u->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus user ini?')">Hapus</button>
                    </form>
                @else
                    <span class="text-muted">— (khusus admin)</span>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
