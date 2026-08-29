@extends('layouts.admin')

@section('title', 'Dashboard Petugas')

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="wave-divider"></div>
            <div class="card-body">
                <h5>Data User</h5>
                <p class="text-muted mb-3">Lihat data petugas &amp; customer. Tambah/edit/hapus khusus customer.</p>
                <a href="{{ route('users.index') }}" class="btn btn-primary btn-sm">Buka</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="wave-divider"></div>
            <div class="card-body">
                <h5>Keluhan/Saran</h5>
                <p class="text-muted mb-3">Baca dan tanggapi kotak saran dari customer.</p>
                <a href="{{ route('admin.keluhan.index') }}" class="btn btn-primary btn-sm">Lihat</a>
            </div>
        </div>
    </div>
</div>
@endsection
