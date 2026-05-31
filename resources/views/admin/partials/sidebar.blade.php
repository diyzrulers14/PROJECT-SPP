<a href="/dashboard" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
    <span class="nav-icon">📊</span> Dashboard
</a>

<a href="/admin/petugas" class="nav-item {{ request()->routeIs('admin.petugas.*') || request()->segment(2) == 'petugas' ? 'active' : '' }}">
    <span class="nav-icon">👤</span> Data Petugas
</a>

<a href="/admin/siswa" class="nav-item {{ request()->routeIs('admin.siswa.*') || request()->segment(2) == 'siswa' ? 'active' : '' }}">
    <span class="nav-icon">🎓</span> Data Siswa
</a>

<a href="{{ route('admin.kelas.index') }}" class="nav-item {{ request()->routeIs('admin.kelas.*') || request()->segment(2) == 'kelas' ? 'active' : '' }}">
    <span class="nav-icon">🏫</span> Data Kelas
</a>

<a href="{{ route('admin.spp.index') }}" class="nav-item {{ request()->routeIs('admin.spp.*') || request()->segment(2) == 'spp' ? 'active' : '' }}">
    <span class="nav-icon">💰</span> Data SPP
</a>

<a href="{{ route('admin.transaksi.index') }}" class="nav-item {{ request()->routeIs('admin.transaksi.*') || request()->segment(2) == 'transaksi' ? 'active' : '' }}">
    <span class="nav-icon">📝</span> Entry Transaksi
</a>

<a href="{{ route('admin.history.index') }}" class="nav-item {{ request()->routeIs('admin.history.*') || request()->segment(2) == 'history' ? 'active' : '' }}">
    <span class="nav-icon">📋</span> History Pembayaran
</a>

<a href="{{ route('admin.profile') }}" class="nav-item {{ request()->routeIs('admin.profile.*') || request()->segment(2) == 'profile' ? 'active' : '' }}">
    <span class="nav-icon">⚙️</span> Profil Saya
</a>