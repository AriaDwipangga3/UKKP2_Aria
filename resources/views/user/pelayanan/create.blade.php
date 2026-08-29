@extends('layouts.app')

@section('title', 'Form Pelayanan')

@section('content')
<h2>Form Pengajuan Pelayanan</h2>
<form method="POST" action="{{ route('user.pelayanan.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Jenis Pelayanan</label>
        <input type="text" name="jenis_pelayanan" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
    </div>
    <div class="mb-3">
        <label>Upload Bukti Foto</label>
        <input type="file" name="bukti_foto" class="form-control" accept="image/*">
    </div>
    <button type="submit" class="btn btn-primary">Kirim</button>
</form>
@endsection