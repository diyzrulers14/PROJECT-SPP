@extends('layouts.app')
@section('title', 'Data Kelas')
@section('page-title', 'Data Kelas')
@section('sidebar-nav')@include('admin.partials.sidebar')@endsection
@section('content')
<div class="pg-header">
  <div class="pg-titles"><h1>Data Kelas</h1><p>Kelola data kelas SMKN 7 Baleendah</p></div>
  <button onclick="openModal('addModal')" class="btn-primary">+ Tambah Kelas</button>
</div>

<div style="display:grid;grid-template-columns:260px 1fr;gap:20px">
  <!-- LEFT SIDEBAR -->
  <div>
    <div class="stat-card dark" style="margin-bottom:16px">
      <div class="sc-icon sc-i-dark">🏫</div>
      <div class="sc-val">{{ $kelas->total() }}</div>
      <div class="sc-label">Total Kelas</div>
      <div style="margin-top:8px"><span class="badge-green-sm">+{{ $kelas->total() }} This Semester</span></div>
    </div>
    <div class="table-card">
      <div style="padding:16px">
        <div style="font-size:12px;font-weight:700;color:#0d1b3e;margin-bottom:4px">Sync Status</div>
        <div style="font-size:11px;color:#94a3b8">Last synchronized: 5 mins ago</div>
      </div>
    </div>
  </div>

  <!-- RIGHT: TABLE -->
  <div>
    <div class="table-card" style="width: 100%; background: #ffffff; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); padding: 16px; margin-bottom: 24px;">
      <div class="tc-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <div class="tc-title" style="font-weight: 700; font-size: 16px; color: #1e293b;">Classroom Directory</div>
        <form method="GET" style="display:flex; gap:8px">
          <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari kelas..." style="width:180px; padding:7px 12px; border: 1px solid #cbd5e1; border-radius: 6px;">
          <button type="submit" class="btn-outline" style="padding:7px 12px; border-radius: 6px; cursor: pointer;">Cari</button>
        </form>
      </div>

      <table class="dt" style="width: 100%; border-collapse: collapse; table-layout: fixed;">
        <thead>
          <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
            <th style="width: 15%; padding: 12px 16px; text-align: left; font-size: 12px; text-transform: uppercase; color: #64748b; font-weight: 700;">ID Kelas</th>
            <th style="width: 15%; padding: 12px 16px; text-align: left; font-size: 12px; text-transform: uppercase; color: #64748b; font-weight: 700;">Nama Kelas</th>
            <th style="width: 25%; padding: 12px 16px; text-align: left; font-size: 12px; text-transform: uppercase; color: #64748b; font-weight: 700;">Kompetensi Keahlian</th>
            <th style="width: 25%; padding: 12px 16px; text-align: left; font-size: 12px; text-transform: uppercase; color: #64748b; font-weight: 700;">Wali Kelas</th>
            <th style="width: 20%; padding: 12px 16px; text-align: center; font-size: 12px; text-transform: uppercase; color: #64748b; font-weight: 700;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($kelas as $k)
          <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s; background: #fff;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
            
            <td style="padding: 16px; font-family:monospace; font-size:12px; color: #64748b; vertical-align: middle;">
              #CLS-{{ str_pad($k->id, 2, '0', STR_PAD_LEFT) }}-{{ strtoupper(substr($k->jurusan, 0, 3)) }}
            </td>

            <td style="padding: 16px; font-weight:600; color: #1e293b; vertical-align: middle;">
              {{ $k->nama_kelas }}
            </td>

            <td style="padding: 16px; vertical-align: middle;">
              <span class="badge badge-admin" style="font-size:11px; background: #e0e7ff; color: #4338ca; padding: 4px 8px; border-radius: 6px; font-weight: 600;">
                {{ $k->jurusan }}
              </span>
            </td>

            <td style="padding: 16px; vertical-align: middle; color: #475569; font-size: 13px;">
              👨‍🏫 {{ $k->wali_kelas ?? 'Belum Ditentukan' }}
            </td>

            <td style="padding: 16px; vertical-align: middle; text-align: center;">
              <div style="display:flex; gap:6px; justify-content: center;">
                <button onclick="openEditKelas('{{ $k->id }}', '{{ addslashes($k->nama_kelas) }}', '{{ $k->tingkat }}', '{{ addslashes($k->jurusan) }}', '{{ addslashes($k->wali_kelas) }}')" class="btn-outline" style="padding:6px 12px; font-size:12px; border-radius:6px; cursor:pointer;">✏️ Edit</button>
                <button onclick="openDeleteKelas('{{ $k->id }}', '{{ addslashes($k->nama_kelas) }}')" class="btn-danger" style="padding:6px 12px; font-size:12px; border-radius:6px; background: #ef4444; color: white; border: none; cursor:pointer;">🗑️ Hapus</button>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" style="text-align: center; padding: 30px;">
              @include('partials.empty-state', ['msg'=>'Belum ada data kelas.'])
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
      
      <div class="pagination-info" style="margin-top: 16px; display: flex; justify-content: space-between; align-items: center; font-size: 13px; color: #64748b;">
        <div>Showing {{ $kelas->firstItem() ?? 0 }} of {{ $kelas->total() }} Classrooms</div>
        <div>{{ $kelas->links() }}</div>
      </div>
    </div>

    <div class="table-card" style="width: 100%; background: #ffffff; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); padding: 16px;">
      <div class="tc-header" style="margin-bottom: 16px;"><div class="tc-title" style="font-weight: 700; font-size: 16px; color: #1e293b;">Departmental Distribution</div></div>
      <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:12px;">
        @php
          $jurusanList = [
            ['nama'=>'Rekayasa Perangkat Lunak', 'icon'=>'💻', 'short'=>'RPL'],
            ['nama'=>'Desain Pemodelan dan Informasi Bangunan', 'icon'=>'🏗️', 'short'=>'DPIB'], 
            ['nama'=>'Teknik Kendaraan Ringan Otomotif', 'icon'=>'🚗', 'short'=>'TKRO'],
            ['nama'=>'Teknik Audio Video', 'icon'=>'📻', 'short'=>'TAV'],
          ];
        @endphp
        @foreach($jurusanList as $j)
        @php
          // Menggunakan database query langsung agar count-nya akurat & tidak crash karena pagination
          $jumlahKelas = \App\Models\Kelas::where('jurusan', $j['nama'])->count();
        @endphp
        <div style="background:#f8fafc; border-radius:10px; padding:14px; text-align:center; border: 1px solid #f1f5f9;">
          <div style="font-size:24px; margin-bottom:8px">{{ $j['icon'] }}</div>
          <div style="font-size:12px; font-weight:700; color:#0d1b3e">{{ $j['short'] }}</div>
          <div style="font-size:11px; color:#64748b; margin-top:4px; font-weight: 600;">{{ $jumlahKelas }} Kelas</div>
        </div>
        @endforeach
      </div>
    </div>
</div>
@endsection
@section('modals')
<div class="modal-overlay" id="addModal">
  <div class="modal" style="background: #ffffff; padding: 24px; border-radius: 12px; width: 100%; max-width: 450px; margin: 50px auto; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
    <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 15px; border-bottom: 1px solid #e2e8f0; margin-bottom: 20px;">
      <div class="modal-title" style="font-weight: 700; font-size: 1.15rem; color: #1e293b;">➕ Tambah Kelas</div>
      <button onclick="closeModal('addModal')" class="modal-close" style="background: none; border: none; font-size: 20px; cursor: pointer;">✕</button>
    </div>
    <form method="POST" action="{{ route('admin.kelas.store') }}">
      @csrf
      <div class="modal-body" style="display: flex; flex-direction: column; gap: 15px;">
        <div>
          <label style="font-size: 12px; font-weight: 600; color: #64748b; display: block; margin-bottom: 5px;">Nama Kelas</label>
          <input type="text" name="nama_kelas" class="form-control" required placeholder="Contoh: XII RPL 1" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px;">
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 12px;">
          <div>
            <label style="font-size: 12px; font-weight: 600; color: #64748b; display: block; margin-bottom: 5px;">Tingkat</label>
            <select name="tingkat" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; background: white;">
              <option value="X">X</option>
              <option value="XI">XI</option>
              <option value="XII">XII</option>
            </select>
          </div>
          <div>
            <label style="font-size: 12px; font-weight: 600; color: #64748b; display: block; margin-bottom: 5px;">Jurusan / Kompetensi</label>
            <select name="jurusan" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; background: white;">
              <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
              <option value="Desain Pemodelan dan Informasi Bangunan">Desain Pemodelan dan Informasi Bangunan</option>
              <option value="Teknik Kendaraan Ringan Otomotif">Teknik Kendaraan Ringan Otomotif</option>
              <option value="Teknik Audio Video">Teknik Audio Video</option>
            </select>
          </div>
        </div>

        <div>
          <label style="font-size: 12px; font-weight: 600; color: #64748b; display: block; margin-bottom: 5px;">Wali Kelas</label>
          <input type="text" name="wali_kelas" placeholder="Nama Guru Wali Kelas" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px;">
        </div>
      </div>
      <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 25px; border-top: 1px solid #e2e8f0; padding-top: 15px;">
        <button type="button" onclick="closeModal('addModal')" class="btn-outline" style="padding: 10px 20px; border-radius: 8px; border: 1px solid #cbd5e1; background: white; cursor: pointer;">Batal</button>
        <button type="submit" class="btn-primary" style="padding: 10px 20px; border-radius: 8px; border: none; background: #10b981; color: white; font-weight: 600; cursor: pointer;">Simpan</button>
      </div>
    </form>
  </div>
</div>

<div class="modal-overlay" id="editModal">
  <div class="modal" style="background: #ffffff; padding: 24px; border-radius: 12px; width: 100%; max-width: 450px; margin: 50px auto; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
    <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 15px; border-bottom: 1px solid #e2e8f0; margin-bottom: 20px;">
      <div class="modal-title" style="font-weight: 700; font-size: 1.15rem; color: #1e293b;">✏️ Edit Kelas</div>
      <button onclick="closeModal('editModal')" class="modal-close" style="background: none; border: none; font-size: 20px; cursor: pointer;">✕</button>
    </div>
    <form method="POST" id="editForm">
      @csrf 
      @method('PUT')
      <div class="modal-body" style="display: flex; flex-direction: column; gap: 15px;">
        <div>
          <label style="font-size: 12px; font-weight: 600; color: #64748b; display: block; margin-bottom: 5px;">Nama Kelas</label>
          <input type="text" name="nama_kelas" id="editNama" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px;" required>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 12px;">
          <div>
            <label style="font-size: 12px; font-weight: 600; color: #64748b; display: block; margin-bottom: 5px;">Tingkat</label>
            <select name="tingkat" id="editTingkat" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; background: white;">
              <option value="X">X</option>
              <option value="XI">XI</option>
              <option value="XII">XII</option>
            </select>
          </div>
          <div>
            <label style="font-size: 12px; font-weight: 600; color: #64748b; display: block; margin-bottom: 5px;">Jurusan / Kompetensi</label>
            <select name="jurusan" id="editJurusan" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; background: white;">
              <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
              <option value="Desain Pemodelan dan Informasi Bangunan">Desain Pemodelan dan Informasi Bangunan</option>
              <option value="Teknik Kendaraan Ringan Otomotif">Teknik Kendaraan Ringan Otomotif</option>
              <option value="Teknik Audio Video">Teknik Audio Video</option>
            </select>
          </div>
        </div>
        
        <div>
          <label style="font-size: 12px; font-weight: 600; color: #64748b; display: block; margin-bottom: 5px;">Wali Kelas</label>
          <input type="text" name="wali_kelas" id="editWali" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px;">
        </div>
      </div>
      <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 25px; border-top: 1px solid #e2e8f0; padding-top: 15px;">
        <button type="button" onclick="closeModal('editModal')" class="btn-outline" style="padding: 10px 20px; border-radius: 8px; border: 1px solid #cbd5e1; background: white; cursor: pointer;">Batal</button>
        <button type="submit" class="btn-primary" style="padding: 10px 20px; border-radius: 8px; border: none; background: #3b82f6; color: white; font-weight: 600; cursor: pointer;">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<div class="modal-overlay" id="deleteModal">
  <div class="modal" style="background: #ffffff; padding: 24px; border-radius: 12px; width: 100%; max-width: 380px; margin: 50px auto; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
    <div class="modal-body" style="text-align:center; padding:10px">
      <div style="font-size:40px; margin-bottom:12px">⚠️</div>
      <div style="font-size:16px; font-weight:800; margin-bottom:8px; color: #1e293b;">Hapus Kelas?</div>
      <div id="deleteInfo" style="font-size:13px; color:#dc2626; font-weight:600; margin-bottom:20px; background: #fef2f2; padding: 8px; border-radius: 6px; border: 1px solid #fee2e2;"></div>
      <form method="POST" id="deleteForm">
        @csrf 
        @method('DELETE')
        <div style="display:flex; gap:10px; justify-content:center">
          <button type="button" onclick="closeModal('deleteModal')" class="btn-outline" style="padding: 10px 20px; border-radius: 8px; border: 1px solid #cbd5e1; background: white; cursor: pointer;">Batal</button>
          <button type="submit" class="btn-danger" style="padding: 10px 20px; border-radius: 8px; border: none; background: #ef4444; color: white; font-weight: 600; cursor: pointer;">Hapus</button>
        </div>
      </form>
    </div>
  </div>
</div>@endsection
@section('scripts')
<script>
// Fungsi dasar untuk memunculkan dan menyembunyikan modal
function openModal(id) { 
    document.getElementById(id).classList.add('show'); 
}
function closeModal(id) { 
    document.getElementById(id).classList.remove('show'); 
}

// 1. REVISI FUNGSI EDIT KELAS (Disesuaikan dengan tombol tabel & ID Modal baru)
function openEditKelas(id, namaKelas, tingkat, jurusan, waliKelas) {
    document.getElementById('editNama').value = namaKelas;
    document.getElementById('editTingkat').value = tingkat;
    document.getElementById('editJurusan').value = jurusan;
    document.getElementById('editWali').value = waliKelas || ''; // Amankan jika wali kelas kosong

    // Set action form update ke route /admin/kelas/{id}
    document.getElementById('editForm').action = `/admin/kelas/${id}`;
    
    // Buka Modalnya
    openModal('editModal');
}

// 2. REVISI FUNGSI HAPUS KELAS
function openDeleteKelas(id, namaKelas) {
    document.getElementById('deleteInfo').textContent = `Menghapus Kelas: ${namaKelas} (ID: ${id})`;
    
    // Set action form delete ke route /admin/kelas/{id}
    document.getElementById('deleteForm').action = `/admin/kelas/${id}`;
    
    // Buka Modalnya
    openModal('deleteModal');
}

// 3. TUTUP MODAL SAAT KLIK DI LUAR AREA BOX (OVERLAY)
document.querySelectorAll('.modal-overlay').forEach(o => {
    o.addEventListener('click', e => { 
        if (e.target === o) o.classList.remove('show'); 
    });
});
</script>
@endsection
