@extends('layouts.app')

@section('title', 'Riwayat Keluhan/Saran')

@section('content')
<h2>Riwayat Keluhan/Saran</h2>
@forelse($data as $item)
<div class="card mb-3">
    <div class="card-body">
        <h5>{{ ucfirst($item->kategori) }}</h5>
        <p>{{ $item->isi }}</p>

        @if($item->bukti_foto)
            <img src="{{ asset('storage/bukti_keluhan/' . $item->bukti_foto) }}" width="120" class="rounded mb-2" alt="Bukti foto">
        @endif

        <div>
            <span class="status-badge status-{{ $item->status }}">{{ $item->status }}</span>
        </div>

        @if($item->respon_admin)
            <div class="alert alert-info mt-2">
                <strong>Tanggapan{{ $item->respondedBy ? ' dari ' . $item->respondedBy->name : '' }}:</strong>
                {{ $item->respon_admin }}
            </div>
        @else
            <p class="text-muted mt-2 mb-0"><em>Menunggu tanggapan admin/petugas.</em></p>
        @endif

        <small class="text-muted d-block mt-2">{{ $item->created_at->diffForHumans() }}</small>
    </div>
</div>
@empty
    <p class="text-muted">Belum ada keluhan/saran yang dikirim.</p>
@endforelse
@endsection