@extends('layouts.app')
@section('title', 'Data Petugas')
@section('page-title', 'Data Petugas')
@section('sidebar-nav')@include('admin.partials.sidebar')@endsection

@section('content')
<style>
    .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); display: grid; place-items: center; opacity: 0; pointer-events: none; transition: opacity 0.3s ease; z-index: 9999; }
    .modal-overlay.show { opacity: 1; pointer-events: auto; }
    .modal { background: #ffffff; padding: 24px; border-radius: 12px; width: 100%; max-width: 500px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); transform: translateY(-20px); transition: transform 0.3s ease; }
    .modal-overlay.show .modal { transform: translateY(0); }

    /* Styling Modal yang lebih rapi */
.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 15px;
    border-bottom: 1px solid #e2e8f0;
    margin-bottom: 20px;
    font-weight: 700;
    font-size: 1.25rem;
}

.modal-body {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.form-control {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 14px;
    transition: border 0.2s;
}

.form-control:focus {
    border-color: #3b82f6;
    outline: none;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 25px;
}

.btn-primary {
    background: #3b82f6;
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
}

.btn-danger {
    background: #ef4444;
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    border: none;
}
</style>

<div class="pg-header">
    <div class="pg-titles">
        <h1>Petugas & Administrator</h1>
        <p>Staff Management Overview</p>
    </div>
    <button onclick="openModal('addModal')" class="btn-primary">+ Tambah Petugas</button>
</div>

<div class="stats-grid-3">
    <div class="stat-card"><div class="sc-icon sc-i-blue">👤</div><div class="sc-val">{{ $totalPetugas ?? 0 }}</div><div class="sc-label">Total Petugas</div></div>
    <div class="stat-card"><div class="sc-icon sc-i-amber">🛡️</div><div class="sc-val">{{ $totalAdmin ?? 0 }}</div><div class="sc-label">Admin Accounts</div></div>
    <div class="stat-card"><div class="sc-icon sc-i-green">🟢</div><div class="sc-val">{{ $activeToday ?? 0 }}</div><div class="sc-label">Active Today</div></div>
</div>

<div class="table-card">
    <table class="dt">
        <thead>
        <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
            <th style="width: 10%; padding: 12px 16px; text-align: left; font-size: 12px; text-transform: uppercase; color: #64748b; font-weight: 700;">ID</th>
            <th style="width: 15%; padding: 12px 16px; text-align: left; font-size: 12px; text-transform: uppercase; color: #64748b; font-weight: 700;">Username</th>
            <th style="width: 25%; padding: 12px 16px; text-align: left; font-size: 12px; text-transform: uppercase; color: #64748b; font-weight: 700;">Nama Petugas</th>
            <th style="width: 15%; padding: 12px 16px; text-align: left; font-size: 12px; text-transform: uppercase; color: #64748b; font-weight: 700;">Jabatan</th>
            <th style="width: 20%; padding: 12px 16px; text-align: left; font-size: 12px; text-transform: uppercase; color: #64748b; font-weight: 700;">Kontak</th>
            <th style="width: 15%; padding: 12px 16px; text-align: center; font-size: 12px; text-transform: uppercase; color: #64748b; font-weight: 700;">Aksi</th>
        </tr>
    </thead>
    <tbody>
            @forelse($petugas as $p)
<tr>
    <td style="font-family: monospace; font-size: 13px; font-weight: bold; color: #64748b; vertical-align: middle;">
        #PTG-{{ str_pad($p->id_petugas, 3, '0', STR_PAD_LEFT) }}
    </td>

    <td style="vertical-align: middle; color: #334155;">
        {{ $p->username }}
    </td>

    <td style="vertical-align: middle;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 14px; box-shadow: 0 2px 4px rgba(59, 130, 246, 0.2);">
                {{ strtoupper(substr($p->nama_petugas, 0, 1)) }}
            </div>
            <div style="font-weight: 600; color: #1e293b;">{{ $p->nama_petugas }}</div>
        </div>
    </td>

    <td style="vertical-align: middle;">
        <span class="badge" style="background: #e0e7ff; color: #4338ca; padding: 6px 10px; border-radius: 6px; font-size: 11px; font-weight: 600; text-transform: uppercase; display: inline-block;">
            {{ $p->role ?? 'Petugas' }} </span>
    </td>

    <td style="vertical-align: middle;">
        <div style="font-size: 12px; color: #475569; margin-bottom: 2px;">✉️ {{ $p->email ?? '-' }}</div>
        <div style="font-size: 12px; color: #64748b;">📞 {{ $p->no_hp ?? '-' }}</div>
    </td>

    <td style="vertical-align: middle; text-align: center;">
        <div style="display: flex; gap: 8px; justify-content: center; align-items: center;">
            <button type="button" class="btn-outline btn-edit-petugas" 
                style="padding: 7px 14px; font-size: 12px; border-radius: 6px; font-weight: 500; cursor: pointer; transition: all 0.2s;"
                data-id="{{ $p->id_petugas }}"
                data-nama="{{ $p->nama_petugas }}"
                data-username="{{ $p->username }}"
                data-email="{{ $p->email }}"
                data-jabatan="{{ $p->jabatan }}"
                data-nohp="{{ $p->no_hp }}">
                ✏️ Edit
            </button>
            <button onclick="openDelete({{ $p->id_petugas }}, '{{ addslashes($p->nama_petugas) }}')" 
                class="btn-danger" 
                style="padding: 7px 14px; font-size: 12px; border-radius: 6px; font-weight: 500; background: #ef4444; color: white; border: none; cursor: pointer; transition: all 0.2s;">
                🗑️ Hapus
            </button>
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="6" style="text-align: center; padding: 40px; color: #94a3b8; font-size: 14px;">
        <div>📁</div>
        <div style="margin-top: 8px;">Belum ada data petugas yang terdaftar.</div>
    </td>
</tr>
@endforelse
        </tbody>
    </table>
</div>
@endsection

@section('modals')
<div class="modal-overlay" id="addModal">
    <div class="modal">
        <div class="modal-header">Tambah Petugas <button onclick="closeModal('addModal')">✕</button></div>
        <form method="POST" action="{{ route('admin.petugas.store') }}">
            @csrf
            <div class="modal-body">
                <input type="text" name="nama_petugas" placeholder="Nama Lengkap" class="form-control" required>
                <input type="text" name="username" placeholder="Username" class="form-control" required>
                <input type="password" name="password" placeholder="Password" class="form-control" required>
                <input type="email" name="email" placeholder="Email" class="form-control">
                <input type="text" name="jabatan" placeholder="Jabatan" class="form-control">
                <input type="text" name="no_hp" placeholder="No HP" class="form-control">
            </div>
            <button type="submit" class="btn-primary">Simpan</button>
        </form>
    </div>
</div>

<div class="modal-overlay" id="editModal">
    <div class="modal">
        <div class="modal-header">Edit Petugas <button onclick="closeModal('editModal')">✕</button></div>
        <form method="POST" id="editFormPetugas">
            @csrf @method('PUT')
            <div class="modal-body">
                <input type="text" name="nama_petugas" id="editNama" class="form-control" required>
                <input type="text" name="username" id="editUsername" class="form-control" required>
                <input type="email" name="email" id="editEmail" class="form-control">
                <input type="text" name="jabatan" id="editJabatan" class="form-control">
                <input type="text" name="no_hp" id="editNoHp" class="form-control">
            </div>
            <button type="submit" class="btn-primary">Update</button>
        </form>
    </div>
</div>

<div class="modal-overlay" id="deleteModal">
    <div class="modal">
        <p id="deleteInfo"></p>
        <form method="POST" id="deleteForm">
            @csrf @method('DELETE')
            <button type="button" onclick="closeModal('deleteModal')">Batal</button>
            <button type="submit" class="btn-danger">Hapus</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openModal(id) { document.getElementById(id).classList.add('show'); }
    function closeModal(id) { document.getElementById(id).classList.remove('show'); }

    document.querySelectorAll('.btn-edit-petugas').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('editNama').value = this.dataset.nama;
            document.getElementById('editUsername').value = this.dataset.username;
            document.getElementById('editEmail').value = this.dataset.email;
            document.getElementById('editJabatan').value = this.dataset.jabatan;
            document.getElementById('editNoHp').value = this.dataset.nohp;
            document.getElementById('editFormPetugas').action = '/admin/petugas/' + this.dataset.id;
            openModal('editModal');
        });
    });

    function openDelete(id, nama) {
        document.getElementById('deleteInfo').innerText = "Yakin hapus " + nama + "?";
        document.getElementById('deleteForm').action = '/admin/petugas/' + id;
        openModal('deleteModal');
    }
</script>
@endsection