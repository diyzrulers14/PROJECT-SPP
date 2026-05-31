@extends('layouts.app')
@section('title', 'Entry Transaksi')
@section('page-title', 'Entry Transaksi')
@section('show-search', true)
@section('sidebar-nav')@include('admin.partials.sidebar')@endsection

@section('content')
<div class="pg-header">
  <div class="pg-titles">
    <h1>Entry Transaksi</h1>
    <p>Catat pembayaran SPP siswa</p>
  </div>
</div>

<div class="table-card" style="margin-bottom:20px">
  <div style="padding:20px">
    <label style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#475569;display:block;margin-bottom:8px">Cari Siswa</label>
    
    <div style="display:flex; gap:10px;">
      <div style="position:relative; flex:1;">
        <input type="text" id="searchSiswa" class="form-control" placeholder="Ketik nama atau NIS (Contoh: Dhikri / 12345678)..." autocomplete="off" style="padding-left:36px; width:100%;">
        <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94a3b8">🔍</span>
      </div>
      
      <button type="button" id="btnCariManual" style="background:#2563eb; color:#fff; border:none; padding:0 20px; border-radius:8px; font-weight:600; font-size:13px; cursor:pointer; transition:background 0.2s;" onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#2563eb'">
        Cari Siswa
      </button>
    </div>

    <div id="searchDropdown" style="display:none;border:1px solid #e2e8f0;border-radius:10px;margin-top:6px;background:#fff;box-shadow:0 8px 24px rgba(0,0,0,.1);max-height:200px;overflow-y:auto"></div>
  </div>
</div>

<div style="display:none; grid-template-columns:340px 1fr; gap:20px;" id="mainContent">
  
  <div>
    <div class="table-card" id="studentCard" style="display:none">
      <div style="padding:20px">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px">
          <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:#059669;background:#dcfce7;padding:3px 10px;border-radius:20px">ACTIVE RECORD</span>
        </div>
        <div style="text-align:center;margin-bottom:16px">
          <div id="studentAvatar" style="width:64px;height:64px;border-radius:50%;background:#2563eb;display:inline-flex;align-items:center;justify-content:center;font-size:24px;font-weight:700;color:#fff;margin-bottom:10px"></div>
          <div id="studentName" style="font-size:16px;font-weight:700"></div>
          <div id="studentNis" style="font-size:12px;color:#94a3b8;margin-top:2px"></div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px">
          <div style="background:#f0f4f8;border-radius:8px;padding:10px;text-align:center">
            <div style="font-size:10px;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px">Kelas</div>
            <div id="studentKelas" style="font-size:13px;font-weight:700;margin-top:2px"></div>
          </div>
          <div style="background:#f0f4f8;border-radius:8px;padding:10px;text-align:center">
            <div style="font-size:10px;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px">Angkatan</div>
            <div id="studentAngkatan" style="font-size:13px;font-weight:700;margin-top:2px"></div>
          </div>
        </div>
        <div style="background:#0d1b3e;border-radius:10px;padding:14px;margin-bottom:10px">
          <div style="font-size:10px;color:rgba(255,255,255,.5);text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px">TAGIHAN TERSISA</div>
          <div id="tagihanTersisa" style="font-size:20px;font-weight:800;color:#fff"></div>
        </div>
        <div style="background:#fef3c7;border-radius:10px;padding:14px">
          <div style="font-size:10px;color:#92400e;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px">BULAN TUNGGAKAN</div>
          <div id="bulanTunggakan" style="display:flex;flex-wrap:wrap;gap:4px"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="table-card" id="paymentForm" style="display:none">
    <div class="tc-header"><div class="tc-title" style="font-weight:700; padding:15px 20px; border-bottom:1px solid #e2e8f0;">Formulir Entry Pembayaran</div></div>
    <div style="padding:24px">
      <form id="formTransaksi">
        @csrf
        <input type="hidden" id="siswaId" name="siswa_id">
        
        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; margin-bottom:16px;">
          <div class="form-group">
            <label style="font-size:12px; font-weight:600; color:#475569; display:block; margin-bottom:6px;">Bulan Pembayaran</label>
            <select name="bulan" id="bulanPembayaran" class="form-control" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1;">
              @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $b)
              <option value="{{ $i+1 }}" {{ ($i+1) == now()->month ? 'selected' : '' }}>{{ $b }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label style="font-size:12px; font-weight:600; color:#475569; display:block; margin-bottom:6px;">Tahun Dibayar</label>
            <input type="number" name="tahun" class="form-control" value="{{ now()->year }}" min="2020" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1;">
          </div>
        </div>

        <div class="form-group" style="margin-bottom:20px;">
          <label style="font-size:12px; font-weight:600; color:#475569; display:block; margin-bottom:6px;">Jumlah Bayar (Rp)</label>
          <input type="number" name="jumlah_bayar" id="jumlahBayar" class="form-control" placeholder="150000" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1;">
          <div id="saranNominal" style="font-size:11px;color:#94a3b8;margin-top:4px"></div>
        </div>

        <div style="background:#f8fafc;border-radius:10px;padding:14px;margin-bottom:16px">
          <div style="display:flex;justify-content:space-between;font-size:12px;color:#64748b;margin-bottom:6px">
            <span>Biaya Admin</span><span>Rp 2.500</span>
          </div>
          <div style="border-top:1px solid #e2e8f0;padding-top:8px;display:flex;justify-content:space-between;font-size:15px;font-weight:800;color:#0d1b3e">
            <span>TOTAL BAYAR</span><span id="totalBayar">Rp 0</span>
          </div>
        </div>

        <button type="submit" class="btn-primary" style="width:100%; justify-content:center; padding:14px; font-size:14px; font-weight:700; background:#2563eb; color:#fff; border:none; border-radius:8px; cursor:pointer;">
          ⚡ Simpan Entry Transaksi
        </button>
      </form>
    </div>
  </div>
</div>

<div class="modal-overlay" id="successModal">
  <div class="modal" style="max-width:400px;text-align:center">
    <div style="padding:32px 24px">
      <div style="font-size:56px;margin-bottom:16px">✅</div>
      <div style="font-size:20px;font-weight:800;margin-bottom:8px">Transaksi Berhasil!</div>
      <button onclick="closeSuccess()" class="btn-primary" style="width:100%;justify-content:center;background:#059669;padding:12px">Selesai</button>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
let selectedSiswa = null;

// Fungsi Inti Pencarian Manual & Auto-Select
function aksiPencarianSiswa() {
    const q = document.getElementById('searchSiswa').value.trim();
    const dropdown = document.getElementById('searchDropdown');
    
    if (q.length < 1) {
        alert('Ketik nama atau NIS siswanya dulu gess!');
        return;
    }

    fetch(`/admin/transaksi/cari-siswa?q=${encodeURIComponent(q)}`, {
        headers: {'X-Requested-With': 'XMLHttpRequest'}
    })
    .then(r => r.json())
    .then(data => {
        if (!data || data.length === 0) {
            alert('❌ Data tidak ditemukan di database school_pay!');
            dropdown.style.display = 'none';
            return;
        }

        if (data.length === 1) {
            selectSiswa(data[0]);
        } else {
            dropdown.innerHTML = data.map(s => `
                <div onclick='selectSiswa(${JSON.stringify(s)})' style="padding:12px 16px;cursor:pointer;border-bottom:1px solid #f1f5f9" class="sr-item">
                    <div style="font-weight:600;font-size:13px">${s.nama}</div>
                    <div style="font-size:11px;color:#94a3b8">${s.nis}</div>
                </div>
            `).join('');
            dropdown.style.display = 'block';
        }
    })
    .catch(err => {
        console.error(err);
        alert('Terjadi kesalahan koneksi atau PHP crash.');
    });
}

// Event Listeners Pencarian
document.getElementById('btnCariManual').addEventListener('click', aksiPencarianSiswa);
document.getElementById('searchSiswa').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        aksiPencarianSiswa();
    }
});

// FUNGSI UTAMA KASIR ENTRY TRANSAKSI
function selectSiswa(s) {
    selectedSiswa = s;
    
    // 1. Reset & Sembunyikan elemen dropdown pencarian
    const dropdown = document.getElementById('searchDropdown');
    if (dropdown) dropdown.style.display = 'none';
    document.getElementById('searchSiswa').value = s.nama;
    
    // 2. Pasang data profile siswa ke UI Sisi Kiri
    document.getElementById('siswaId').value = s.id;
    document.getElementById('studentAvatar').textContent = s.nama.charAt(0).toUpperCase();
    document.getElementById('studentName').textContent = s.nama;
    document.getElementById('studentNis').textContent = 'NIS: ' + s.nis;
    document.getElementById('studentKelas').textContent = s.kelas;
    document.getElementById('studentAngkatan').textContent = s.tahun_angkatan;
    document.getElementById('tagihanTersisa').textContent = 'Rp ' + (s.tagihan_tersisa || 0).toLocaleString('id-ID');
    
    // 3. Masukkan nominal SPP default ke input Form Kanan otomatis
    const inputJumlahBayar = document.getElementById('jumlahBayar');
    if (inputJumlahBayar) {
        inputJumlahBayar.value = s.nominal_spp || 150000;
    }
    
    const saranNominal = document.getElementById('saranNominal');
    if (saranNominal) {
        saranNominal.textContent = '*Saran: Rp ' + (s.nominal_spp || 150000).toLocaleString('id-ID');
    }
    
    // 4. Hitung akumulasi awal total pembayaran + biaya admin
    updateTotal();
    
    // ⚡ 5. SAKLAR UTAMA: Paksa buka layout utama membelah dua secara bersamaan!
    const mainContent = document.getElementById('mainContent');
    const studentCard = document.getElementById('studentCard');
    const paymentForm = document.getElementById('paymentForm');

    if (mainContent) mainContent.style.setProperty('display', 'grid', 'important');
    if (studentCard) studentCard.style.display = 'block';
    if (paymentForm) paymentForm.style.setProperty('display', 'block', 'important');
}

function updateTotal() {
    const j = parseInt(document.getElementById('jumlahBayar').value) || 0;
    document.getElementById('totalBayar').textContent = 'Rp ' + (j + 2500).toLocaleString('id-ID');
}

const jbInput = document.getElementById('jumlahBayar');
if (jbInput) { jbInput.addEventListener('input', updateTotal); }

// Submit Form Menyimpan Transaksi SPP ke Database Laragon
document.getElementById('formTransaksi').addEventListener('submit', function(e) {
    e.preventDefault();
    fetch('/admin/transaksi', {
        method: 'POST',
        headers: { 
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
            'Accept': 'application/json'
        },
        body: new FormData(this)
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            document.getElementById('successModal').classList.add('show');
        } else {
            alert(data.error || 'Gagal menyimpan.');
        }
    })
    .catch(err => {
        console.error(err);
        alert('Gagal memproses transaksi.');
    });
});

function closeSuccess() {
    location.reload();
}
</script>
@endsection