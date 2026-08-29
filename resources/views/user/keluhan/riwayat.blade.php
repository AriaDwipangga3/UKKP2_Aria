@extends('layouts.app')

@section('title', 'Riwayat Keluhan/Saran')

@section('content')
<h2>Riwayat Keluhan/Saran</h2>
@foreach($data as $item)
<div class="card mb-3">
    <div class="card-body">
        <h5>{{ $item->kategori }}</h5>
        <p>{{ $item->isi }}</p>
        <small>Status: {{ $item->status }}</small>
        @if($item->respon_admin)
            <div class="alert alert-info mt-2">
                <strong>Respon Admin:</strong> {{ $item->respon_admin }}
            </div>
        @endif
        <small class="text-muted">{{ $item->created_at->diffForHumans() }}</small>
    </div>
</div>
@endforeach
@endsection