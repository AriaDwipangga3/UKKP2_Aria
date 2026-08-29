@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h2>Dashboard</h2>
<p class="text-muted mb-4">Halo, {{ Auth::user()->name }} 👋</p>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="wave-divider"></div>
            <div class="card-body">
                <h5>Kirim Keluhan/Saran</h5>
                <p class="text-muted mb-3">Sampaikan keluhan atau saran Anda.</p>
                <a href="{{ route('customer.keluhan.form') }}" class="btn btn-primary btn-sm">Kirim</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="wave-divider"></div>
            <div class="card-body">
                <h5>Riwayat Keluhan/Saran</h5>
                <p class="text-muted mb-3">Lihat status dan tanggapan admin.</p>
                <a href="{{ route('customer.keluhan.riwayat') }}" class="btn btn-primary btn-sm">Lihat Riwayat</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="wave-divider"></div>
            <div class="card-body">
                <h5>Profil Saya</h5>
                <p class="text-muted mb-3">Ubah nama, username, email, atau password.</p>
                <a href="{{ route('customer.profile.edit') }}" class="btn btn-primary btn-sm">Edit Profil</a>
            </div>
        </div>
    </div>
</div>
@endsection
