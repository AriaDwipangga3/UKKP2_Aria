@extends('layouts.app')

@section('title', 'Keluhan/Saran')

@section('content')
<h2>Kirim Keluhan/Saran</h2>
<form method="POST" action="{{ route('customer.keluhan.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Kategori</label>
        <select name="kategori" class="form-control" required>
            <option value="pelayanan">Pelayanan</option>
            <option value="makanan">Makanan</option>
            <option value="minuman">Minuman</option>
            <option value="fasilitas">Fasilitas</option>
            <option value="lainnya">Lainnya</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Isi Keluhan/Saran</label>
        <textarea name="isi" class="form-control" rows="5" required></textarea>
    </div>
    <div class="mb-3">
        <label>Bukti Foto (opsional)</label>
        <input type="file" name="bukti_foto" class="form-control" accept="image/*">
        <small class="text-muted">Format JPG/PNG, maksimal 2MB.</small>
    </div>
    <button type="submit" class="btn btn-primary">Kirim</button>
</form>
@endsection
