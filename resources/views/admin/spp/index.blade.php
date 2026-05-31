@extends('layouts.app')
@section('title', 'Data SPP')
@section('page-title', 'Data SPP')
@section('sidebar-nav')@include('admin.partials.sidebar')@endsection

@section('content')
<div class="pg-header">
  <div class="pg-titles"><h1>Data SPP</h1><p>Kelola tarif SPP per siswa</p></div>
  <button onclick="openModal('addModal')" class="btn-primary">+ Tambah Tarif</button>
</div>

<div class="stat-card dark" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-radius: 12px; padding: 24px; margin-bottom: 24px; color: #ffffff; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);">
  <div style="display:flex; justify-content:space-between; align-items:center;">
    <div>
      <div style="font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:rgba(255,255,255,.4); margin-bottom:6px;">ACTIVE TUITION CYCLE</div>
      <div style="font-size:20px; font-weight:800; color:#fff">Academic Year {{ $tahunAjaran ?? $spp->max('tahun_ajaran') ?? '-' }}</div>
      <div style="font-size:13px; color:rgba(255,255,255,.5); margin-top:6px;">
        Total Collections: <span style="color: #3b82f6; font-weight: 600;">IDR {{ number_format(($totalKoleksi ?? 0)/1000000, 1) }}M</span> &nbsp;·&nbsp;
        Completion Rate: <span style="color: #10b981; font-weight: 600;">{{ $completionRate ?? 0 }}%</span>
      </div>
    </div>
    <div style="text-align:right">
      <div style="background:rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.1); border-radius: 10px; padding: 12px 16px;">
        <div style="font-size:10px; color:rgba(255,255,255,.4); text-transform:uppercase; letter-spacing:.5px;">Highest Base Tarif</div>
        <div style="font-size:18px; font-weight:800; color:#10b981; font-family: monospace;">Rp {{ number_format($spp->max('nominal') ?? 0, 0, ',', '.') }}</div>
        <span class="badge-green-sm" style="font-size:9px; background: rgba(16, 185, 129, 0.2); color: #10b981; padding: 2px 6px; border-radius: 4px; font-weight: 700;">CURRENT BASE</span>
      </div>
    </div>
  </div>
</div>

<div class="table-card" style="width: 100%; background: #ffffff; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); padding: 16px; margin-bottom: 24px;">
  <div class="tc-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
    <div class="tc-title" style="font-weight: 700; font-size: 16px; color: #1e293b;">Daftar Tarif SPP per Siswa</div>
    <form method="GET" style="display:flex; gap:8px">
      <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari tahun..." style="width:180px; padding:7px 12px; border: 1px solid #cbd5e1; border-radius: 6px;">
      <button type="submit" class="btn-outline" style="padding:7px 12px; border-radius: 6px; cursor: pointer;">Cari</button>
    </form>
  </div>

  <table class="dt" style="width: 100%; border-collapse: collapse; table-layout: fixed;">
    <thead>
      <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
        <th style="width: 25%; padding: 12px 16px; text-align: left; font-size: 12px; text-transform: uppercase; color: #64748b; font-weight: 700;">Siswa</th>
        <th style="width: 15%; padding: 12px 16px; text-align: left; font-size: 12px; text-transform: uppercase; color: #64748b; font-weight: 700;">Kelas</th>
        <th style="width: 20%; padding: 12px 16px; text-align: left; font-size: 12px; text-transform: uppercase; color: #64748b; font-weight: 700;">Nominal Tarif</th>
        <th style="width: 15%; padding: 12px 16px; text-align: left; font-size: 12px; text-transform: uppercase; color: #64748b; font-weight: 700;">Tahun Ajaran</th>
        <th style="width: 10%; padding: 12px 16px; text-align: center; font-size: 12px; text-transform: uppercase; color: #64748b; font-weight: 700;">Status</th>
        <th style="width: 15%; padding: 12px 16px; text-align: center; font-size: 12px; text-transform: uppercase; color: #64748b; font-weight: 700;">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($spp as $s)
      <tr style="border-bottom: 1px solid #e2e8f0; background: #ffffff; transition: background 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#ffffff'">
        <td style="padding: 16px; vertical-align: middle; color: #64748b; font-size: 14px; font-weight: 500;">Semua Siswa</td>
        <td style="padding: 16px; vertical-align: middle; color: #64748b; font-size: 14px; font-weight: 500;">Semua Kelas</td>
        <td style="padding: 16px; vertical-align: middle;">
          <span style="background: #f0fdf4; color: #16a34a; padding: 6px 12px; border-radius: 6px; font-weight: 700; font-size: 13px; border: 1px solid #bbf7d0; font-family: monospace;">
            Rp {{ number_format($s->nominal, 0, ',', '.') }}
          </span>
        </td>
        <td style="padding: 16px; vertical-align: middle; font-weight: 600; color: #1e293b; font-size: 14px;">{{ $s->tahun_ajaran }}</td>
        <td style="padding: 16px; vertical-align: middle; text-align: center;">
          @if($s->is_aktif)
            <span style="background: #f0fdf4; color: #16a34a; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600; border: 1px solid #bbf7d0;">AKTIF</span>
          @else
            <span style="background: #fef2f2; color: #dc2626; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600; border: 1px solid #fca5a5;">NONAKTIF</span>
          @endif
        </td>
        <td style="padding: 16px; vertical-align: middle; text-align: center;">
          <div style="display: flex; gap: 8px; justify-content: center;">
            <button type="button" 
                    onclick="openEditSpp('{{ $s->id }}', '{{ $s->tahun_ajaran }}', '{{ $s->nominal }}')" 
                    style="background: #ffffff; color: #475569; border: 1px solid #cbd5e1; padding: 6px 12px; border-radius: 6px; font-weight: 600; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 4px; transition: all 0.2s;"
                    onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='#ffffff'">
              ✏️ Edit
            </button>
            <button type="button" 
                    onclick="openDeleteSpp('{{ $s->id }}', '{{ $s->tahun_ajaran }}', '{{ number_format($s->nominal, 0, ',', '.') }}')" 
                    style="background: #ef4444; color: #ffffff; border: none; padding: 6px 12px; border-radius: 6px; font-weight: 600; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 4px; transition: opacity 0.2s;"
                    onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
              🗑️ Hapus
            </button>
          </div>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="6" style="text-align: center; padding: 40px; color: #94a3b8; font-size: 14px;">
          📁 Belum ada data tarif SPP.
        </td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection

@section('modals')
<div class="modal-overlay" id="editModal">
  <div class="modal" style="background: #ffffff; padding: 24px; border-radius: 12px; width: 100%; max-width: 400px; margin: 50px auto; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
    <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 15px; border-bottom: 1px solid #e2e8f0; margin-bottom: 20px;">
      <div class="modal-title" style="font-weight: 700; font-size: 1.15rem; color: #1e293b;">✏️ Edit Tarif SPP</div>
      <button type="button" onclick="closeModal('editModal')" style="background: none; border: none; font-size: 20px; cursor: pointer; color: #64748b;">✕</button>
    </div>
    <form method="POST" id="editForm">
      @csrf
      @method('PUT')
      <div class="modal-body" style="display: flex; flex-direction: column; gap: 16px;">
        <div>
          <label style="font-size: 12px; font-weight: 600; color: #64748b; display: block; margin-bottom: 5px;">Nominal Tarif Bulanan (Rp)</label>
          <input type="number" name="nominal" id="editNominal" class="form-control" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px;">
        </div>
        <div>
          <label style="font-size: 12px; font-weight: 600; color: #64748b; display: block; margin-bottom: 5px;">Tahun Ajaran</label>
          <input type="text" name="tahun_ajaran" id="editTahun" class="form-control" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px;">
        </div>
      </div>
      <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 25px; border-top: 1px solid #e2e8f0; padding-top: 15px;">
        <button type="button" onclick="closeModal('editModal')" style="padding: 10px 20px; border-radius: 8px; border: 1px solid #cbd5e1; background: white; cursor: pointer;">Batal</button>
        <button type="submit" style="padding: 10px 20px; border-radius: 8px; border: none; background: #3b82f6; color: white; font-weight: 600; cursor: pointer;">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<div class="modal-overlay" id="deleteModal">
  <div class="modal" style="background: #ffffff; padding: 24px; border-radius: 12px; width: 100%; max-width: 400px; margin: 50px auto; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
    <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 15px; border-bottom: 1px solid #e2e8f0; margin-bottom: 20px;">
      <div class="modal-title" style="font-weight: 700; font-size: 1.15rem; color: #ef4444;">🗑️ Hapus Tarif SPP</div>
      <button type="button" onclick="closeModal('deleteModal')" style="background: none; border: none; font-size: 20px; cursor: pointer; color: #64748b;">✕</button>
    </div>
    <form method="POST" id="deleteForm">
      @csrf
      @method('DELETE')
      <div class="modal-body">
        <p id="deleteInfo" style="font-size: 14px; color: #475569; line-height: 1.5;"></p>
        <p style="font-size: 12px; color: #ef4444; font-weight: 600; margin-top: 10px;">⚠️ Perhatian: Tindakan ini tidak dapat dibatalkan!</p>
      </div>
      <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 25px; border-top: 1px solid #e2e8f0; padding-top: 15px;">
        <button type="button" onclick="closeModal('deleteModal')" style="padding: 10px 20px; border-radius: 8px; border: 1px solid #cbd5e1; background: white; cursor: pointer;">Batal</button>
        <button type="submit" style="padding: 10px 20px; border-radius: 8px; border: none; background: #ef4444; color: white; font-weight: 600; cursor: pointer;">Ya, Hapus Data</button>
      </div>
    </form>
  </div>
</div>
@endsection

@section('scripts')
<script>
function openModal(id) { 
    const modal = document.getElementById(id);
    if(modal) {
        modal.classList.add('show'); 
    } else {
        console.error('Modal dengan ID ' + id + ' tidak ditemukan, Syha!');
    }
}

function closeModal(id) { 
    const modal = document.getElementById(id);
    if(modal) {
        modal.classList.remove('show'); 
    }
}

function openEditSpp(id, tahun, nominal) {
    const inputTahun = document.getElementById('editTahun');
    const inputNominal = document.getElementById('editNominal');
    const formEdit = document.getElementById('editForm');

    if(inputTahun && inputNominal && formEdit) {
        inputTahun.value = tahun;
        inputNominal.value = nominal;
        formEdit.action = `/admin/spp/${id}`;
        openModal('editModal');
    } else {
        console.error('Ada elemen input modal edit yang hilang di HTML lu!');
    }
}

function openDeleteSpp(id, tahun, nominalFormat) {
    const deleteInfo = document.getElementById('deleteInfo');
    const deleteForm = document.getElementById('deleteForm');
    
    if(deleteInfo && deleteForm) {
        deleteInfo.textContent = `Apakah Anda yakin ingin menghapus Tarif SPP Tahun Ajaran ${tahun} dengan nominal Rp ${nominalFormat}?`;
        deleteForm.action = `/admin/spp/${id}`;
        openModal('deleteModal');
    }
}

document.querySelectorAll('.modal-overlay').forEach(o => {
    o.addEventListener('click', e => { 
        if (e.target === o) o.classList.remove('show'); 
    });
});
</script>
@endsection