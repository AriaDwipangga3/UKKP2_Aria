@extends('layouts.admin')

@section('title', 'Keluhan/Saran')

@section('content')
@forelse($data as $item)
<div class="card mb-3">
    <div class="card-body">
        <h5>{{ ucfirst($item->kategori) }} — <small class="text-muted">{{ $item->user->name ?? '-' }}</small></h5>
        <p>{{ $item->isi }}</p>

        @if($item->bukti_foto)
            <img src="{{ asset('storage/bukti_keluhan/' . rawurlencode($item->bukti_foto)) }}" width="140" class="rounded mb-2" alt="Bukti foto">
        @endif

        <div class="mb-2">
            <span class="status-badge status-{{ $item->status }}">{{ $item->status }}</span>
        </div>

        @if($item->respon_admin)
            <div class="alert alert-info mt-2">
                <strong>Tanggapan{{ $item->respondedBy ? ' oleh ' . $item->respondedBy->name : '' }}:</strong>
                {{ $item->respon_admin }}
            </div>
        @else
            <form action="{{ route('admin.keluhan.respond', $item->id) }}" method="POST" class="mt-2">
                @csrf
                <div class="mb-2">
                    <textarea name="respon_admin" class="form-control" rows="2" placeholder="Tulis tanggapan..." required></textarea>
                </div>
                <button type="submit" class="btn btn-sm btn-primary">Kirim Tanggapan</button>
            </form>
        @endif

        <small class="text-muted d-block mt-2">{{ $item->created_at->diffForHumans() }}</small>
    </div>
</div>
@empty
    <p class="text-muted">Belum ada keluhan/saran masuk.</p>
@endforelse
@endsection