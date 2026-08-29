@extends('layouts.app')

@section('title', 'Riwayat Pelayanan')

@section('content')
<h2>Riwayat Pelayanan</h2>
<table class="table">
    <thead>
        <tr>
            <th>Jenis</th>
            <th>Deskripsi</th>
            <th>Status</th>
            <th>Bukti</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $item)
        <tr>
            <td>{{ $item->jenis_pelayanan }}</td>
            <td>{{ $item->deskripsi }}</td>
            <td>{{ $item->status }}</td>
            <td>
                @if($item->bukti_foto)
                    <img src="{{ asset('storage/bukti/' . $item->bukti_foto) }}" width="80" alt="bukti">
                @else
                    -
                @endif
            </td>
            <td>{{ $item->created_at->format('d-m-Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection