@extends('layouts.app')
@section('title', 'Data Siswa')
@section('page-title', 'Data Siswa')
@section('show-search', true)
@section('sidebar-nav')@include('admin.partials.sidebar')@endsection
@section('content')
<div class="pg-header">
    <div class="pg-titles"><h1>Data Siswa</h1><p>Kelola data siswa SMKN 7 Baleendah</p></div>
    <button type="button" onclick="openModal('addModal')" class="btn-primary" style="cursor: pointer; padding: 10px 16px; border-radius: 8px; font-weight:600;">
        ➕ Tambah Siswa
    </button>
</div>

<!-- HEADER STATS -->
<div class="stats-grid-3">
    <div class="stat-card"><div class="sc-icon sc-i-blue">🎓</div><div class="sc-val">{{ $totalSiswa }}</div><div class="sc-label">Total Students</div></div>
    <div class="stat-card"><div class="sc-icon sc-i-green">✅</div><div class="sc-val">{{ $activeCount }}</div><div class="sc-label">Active Enrollment</div></div>
    <div class="stat-card"><div class="sc-icon sc-i-amber">⚠️</div><div class="sc-val">{{ $pendingCount }}</div><div class="sc-label">Pending Verification</div></div>
</div>

<!-- TABLE -->
<div class="table-card">
    <div class="tc-header">
    <div>
        <div class="tc-title">Daftar Siswa</div>
    </div>
    <div style="display:flex;gap:8px;align-items:center">
        <form method="GET" style="display:flex;gap:8px">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama/NIS..." style="width:180px;padding:7px 12px">
        <select name="kelas_id" class="form-control" style="width:130px;padding:7px 12px">
            <option value="">ALL CLASSES</option>
            @foreach($kelas as $k)
            <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-outline" style="padding:7px 12px">≡ Filter</button>
      </form>
      <a href="{{ route('admin.laporan.excel-siswa') }}" class="btn-outline" style="padding:7px 12px">↓ Export</a>
    </div>
  </div>
  <table class="dt">
    <thead><tr>
      <th>NISN</th><th>Nama Lengkap</th><th>Kelas</th><th>No. HP</th><th>Status</th><th>Aksi</th>
    </tr></thead>
    <tbody>
      @forelse($siswa as $s)
<tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s; background: #fff;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
    
    <td style="padding: 16px; font-family: monospace; font-size: 13px; font-weight: bold; color: #64748b; vertical-align: middle;">
        {{ $s->nis }}
    </td>

    <td style="padding: 16px; vertical-align: middle;">
        <div style="display: flex; align-items: center; gap: 12px; width: 100%;">
            <div style="flex-shrink: 0; width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #10b981, #047857); color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 14px; box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2);">
                {{ strtoupper(substr($s->nama, 0, 1)) }}
            </div>
            <div style="font-weight: 600; color: #1e293b; font-size: 13px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                {{ $s->nama }}
            </div>
        </div>
    </td>

    <td style="padding: 16px; vertical-align: middle;">
        <span class="badge" style="background: #ecfdf5; color: #065f46; padding: 6px 10px; border-radius: 6px; font-size: 11px; font-weight: 600; text-transform: uppercase; display: inline-block;">
            {{ $s->kelas->nama_kelas ?? $s->kelas_id }}
        </span>
    </td>

    <td style="padding: 16px; vertical-align: middle;">
        <div style="width: 100%; overflow: hidden;">
            <div style="font-size: 12px; color: #475569; margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">📱 {{ $s->no_hp ?? '-' }}</div>
            <div style="font-size: 11px; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $s->alamat }}">📍 {{ $s->alamat ?? '-' }}</div>
        </div>
    </td>

    <td style="padding: 16px; vertical-align: middle; text-align: center;">
        <div style="display: flex; gap: 8px; justify-content: center; align-items: center; width: 100%;">
            <button type="button" 
                class="btn-outline" 
                style="padding: 6px 12px; font-size: 12px; border-radius: 6px; cursor: pointer;"
                onclick="openEditSiswa('{{ $s->nis }}', '{{ addslashes($s->nama) }}', '{{ $s->kelas_id }}', '{{ $s->no_hp }}', '{{ addslashes($s->alamat) }}', '{{ $s->jenis_kelamin }}')">
              ✏️ Edit
            </button>
            <button onclick="openDeleteSiswa('{{ $s->nis }}', '{{ addslashes($s->nama) }}')" 
                class="btn-danger" 
                style="padding: 6px 12px; font-size: 12px; border-radius: 6px; font-weight: 500; background: #ef4444; color: white; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
                🗑️ Hapus
            </button>
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="5" style="text-align: center; padding: 40px; color: #94a3b8; font-size: 14px; background: #fff;">
        <div style="font-size: 24px;">📁</div>
        <div style="margin-top: 8px;">Belum ada data siswa yang terdaftar.</div>
    </td>
</tr>
@endforelse
    </tbody>
  </table>
  <div class="pagination-info">SHOWING {{ $siswa->firstItem() ?? 0 }} OF {{ $siswa->total() }} RECORDS &nbsp; {{ $siswa->links() }}</div>
</div>

<!-- IMPORT SECTION -->
<div class="stat-card dark" style="margin-bottom:16px">
  <div style="display:flex;justify-content:space-between;align-items:center">
    <div>
      <div style="font-size:13px;font-weight:700;color:#fff;margin-bottom:4px">Advanced Import</div>
      <div style="font-size:12px;color:rgba(255,255,255,.5)">Bulk upload data siswa via Excel atau CSV dengan auto-validasi.</div>
    </div>
    <button onclick="openModal('importModal')" class="btn-outline" style="background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.2);color:#fff">Upload File</button>
  </div>
</div>

<!-- STUDENT ID GENERATOR -->
<div class="table-card">
  <div class="tc-header">
    <div>
      <div class="tc-title">Student ID Generator</div>
      <div class="tc-sub">Generate dan cetak kartu identitas digital dengan QR code.</div>
    </div>
  </div>
  <div style="padding:16px;display:flex;gap:10px;flex-wrap:wrap">
    @foreach($siswa->take(5) as $s)
    <a href="{{ route('admin.siswa.id-card', $s) }}" class="btn-outline" style="font-size:12px;padding:7px 12px">🪪 {{ $s->nama }}</a>
    @endforeach
  </div>
</div>
@endsection

<div class="modal-overlay" id="addModal">
    <div class="modal" style="background: #ffffff; padding: 24px; border-radius: 12px; width: 100%; max-width: 500px; margin: 50px auto; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
        <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px;">
            <span style="font-weight: bold; font-size: 18px; color: #1e293b;">➕ Tambah Siswa Baru</span>
            <button type="button" onclick="closeModal('addModal')" style="background: none; border: none; font-size: 20px; cursor: pointer; color: #64748b;">✕</button>
        </div>
        
        <form method="POST" action="/admin/siswa">
            @csrf
            <div style="display: flex; flex-direction: column; gap: 15px;">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <div>
                        <label style="font-size: 12px; font-weight: 600; color: #64748b; display: block; margin-bottom: 5px;">NIS</label>
                        <input type="text" name="nis" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px;" placeholder="Contoh: 20260101" required>
                    </div>
                    <div>
                        <label style="font-size: 12px; font-weight: 600; color: #64748b; display: block; margin-bottom: 5px;">NISN</label>
                        <input type="text" name="nisn" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px;" placeholder="Contoh: 0082345612" required>
                    </div>
                </div>

                <div>
                    <label style="font-size: 12px; font-weight: 600; color: #64748b; display: block; margin-bottom: 5px;">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px;" placeholder="Nama lengkap siswa" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <div>
                        <label style="font-size: 12px; font-weight: 600; color: #64748b; display: block; margin-bottom: 5px;">Kelas</label>
                        <select name="kelas_id" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; background: white;" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas ?? $k->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="font-size: 12px; font-weight: 600; color: #64748b; display: block; margin-bottom: 5px;">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; background: white;" required>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label style="font-size: 12px; font-weight: 600; color: #64748b; display: block; margin-bottom: 5px;">No. HP</label>
                    <input type="text" name="no_hp" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px;" placeholder="08xxxxxxxxxx" required>
                </div>

                <div>
                    <label style="font-size: 12px; font-weight: 600; color: #64748b; display: block; margin-bottom: 5px;">Password Akun Siswa</label>
                    <input type="password" name="password" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px;" value="siswa123" placeholder="Default: siswa123" required>
                    <small style="color: #94a3b8; font-size: 11px;">Siswa dapat menggunakan password ini untuk login aplikasi.</small>
                </div>

                <div>
                    <label style="font-size: 12px; font-weight: 600; color: #64748b; display: block; margin-bottom: 5px;">Alamat Tempat Tinggal</label>
                    <textarea name="alamat" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; height: 65px;" placeholder="Alamat lengkap..." required></textarea>
                </div>
            </div>
            
            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; border-top: 1px solid #e2e8f0; padding-top: 15px;">
                <button type="button" onclick="closeModal('addModal')" style="padding: 10px 20px; border-radius: 8px; border: 1px solid #cbd5e1; background: white; cursor: pointer;">Batal</button>
                <button type="submit" style="padding: 10px 20px; border-radius: 8px; border: none; background: #10b981; color: white; font-weight: 600; cursor: pointer;">Simpan Data</button>
            </div>
        </form>
    </div>
</div>
@section('scripts')
<script>
// 1. Fungsi untuk ngebuka modal (Tambah, Edit, atau Hapus)
function openModal(id) { 
    const modal = document.getElementById(id);
    if(modal) {
        modal.classList.add('show'); 
    }
}

// 2. Fungsi untuk menutup modal
function closeModal(id) { 
    const modal = document.getElementById(id);
    if(modal) {
        modal.classList.remove('show'); 
    }
}

// 3. Fungsi otomatis mindahin data dari tabel ke dalam inputan Modal Edit
function openEditSiswa(nis, nama, kelasId, noHp, alamat, jenisKelamin) {
    document.getElementById('editNis').value = nis;
    document.getElementById('editNama').value = nama;
    document.getElementById('editKelas').value = kelasId;
    document.getElementById('editNoHp').value = noHp;
    document.getElementById('editAlamat').value = alamat;
    document.getElementById('editJenisKelamin').value = jenisKelamin;

    // Ngatur ke mana form edit ini bakal ngirim data (Route Update Laravel)
    document.getElementById('editForm').action = `/admin/siswa/${nis}`;
    
    // Buka modal editnya
    openModal('editModal');
}

// 4. Fungsi untuk ngatur modal hapus siswa
function openDeleteSiswa(nis, nama) {
    const deleteInfo = document.getElementById('deleteInfo');
    const deleteForm = document.getElementById('deleteForm');
    
    if(deleteInfo && deleteForm) {
        deleteInfo.textContent = `Menghapus Siswa: ${nama} (${nis})`;
        deleteForm.action = `/admin/siswa/${nis}`;
        openModal('deleteModal');
    }
}

// 5. Fitur tambahan: Kalau ngeklik area hitam di luar modal, modalnya otomatis ketutup
document.querySelectorAll('.modal-overlay').forEach(o => {
    o.addEventListener('click', e => { 
        if (e.target === o) o.classList.remove('show'); 
    });
});
</script>
@endsection
