<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    // Dashboard admin: akses penuh ke semua modul
    public function adminDashboard()
    {
        return view('admin.dashboard');
    }

    // Dashboard petugas: akses terbatas, fokus kelola data customer
    public function petugasDashboard()
    {
        return view('petugas.dashboard');
    }

    // Dashboard customer: form pelayanan, riwayat, keluhan, profil
    public function customerDashboard()
    {
        return view('customer.dashboard');
    }
}
