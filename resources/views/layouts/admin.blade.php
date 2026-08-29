<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel — Pemantapan')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
</head>
<body>
    @php
        $role = auth()->user()->role; // admin | petugas
    @endphp
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <span class="brand-font">🍵 Pemantapan</span>
            <nav class="nav flex-column">

                @if($role === 'admin')
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                @else
                    <a class="nav-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}" href="{{ route('petugas.dashboard') }}">Dashboard</a>
                @endif

                {{-- Menu ini muncul untuk admin & petugas (isinya dibatasi di dalam controller/view) --}}
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">Data User</a>
                <a class="nav-link {{ request()->routeIs('admin.keluhan.*') ? 'active' : '' }}" href="{{ route('admin.keluhan.index') }}">Keluhan/Saran</a>
            </nav>
        </aside>

        <div class="admin-content">
            <div class="admin-topbar">
                <div>
                    <h2 class="mb-0">@yield('title', 'Dashboard')</h2>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm">Logout</button>
                </form>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
