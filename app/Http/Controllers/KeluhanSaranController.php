<?php

namespace App\Http\Controllers;

use App\Models\KeluhanSaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeluhanSaranController extends Controller
{
    // Customer: form kirim keluhan/saran
    public function create()
    {
        return view('customer.keluhan.create');
    }

    // Customer: simpan keluhan/saran (dengan bukti foto opsional)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori' => 'required|string|max:50',
            'isi' => 'required|string',
            'bukti_foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('bukti_foto')) {
            $file = $request->file('bukti_foto');
            $namaAsli = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $namaAsliBersih = preg_replace('/[^A-Za-z0-9\-_]/', '_', $namaAsli);
            $namaFile = time() . '_' . $namaAsliBersih . '.' . $file->getClientOriginalExtension();

            $file->storeAs('bukti_keluhan', $namaFile, 'public');
            $validated['bukti_foto'] = $namaFile;
        } else {
            $validated['bukti_foto'] = null;
        }

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'baru';

        KeluhanSaran::create($validated);
        return redirect()->route('customer.keluhan.riwayat')->with('success', 'Keluhan/saran berhasil dikirim.');
    }

    // Customer: lihat riwayat dan respon admin
    public function riwayatUser()
    {
        $data = KeluhanSaran::with(['user', 'respondedBy'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('customer.keluhan.riwayat', compact('data'));
    }

    // Admin/petugas: lihat semua keluhan/saran
    public function index()
    {
        $data = KeluhanSaran::with(['user', 'respondedBy'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.keluhan.index', compact('data'));
    }

    // Admin/petugas: beri respon
    public function respond(Request $request, $id)
    {
        $validated = $request->validate([
            'respon_admin' => 'required|string',
        ]);

        $keluhan = KeluhanSaran::findOrFail($id);
        $keluhan->update([
            'respon_admin' => $validated['respon_admin'],
            'status' => 'direspon',
            'responded_by' => Auth::id(),
        ]);

        return back()->with('success', 'Respon berhasil dikirim.');
    }
}
