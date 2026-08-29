@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="wave-divider"></div>
            <div class="card-body">
                <h5>Keluhan/Saran</h5>
                <p class="text-muted mb-3">Baca dan tanggapi kotak saran.</p>
                <a href="{{ route('admin.keluhan.index') }}" class="btn btn-primary btn-sm">Lihat</a>
            </div>
        </div>
    </div>
</div>
@endsection
