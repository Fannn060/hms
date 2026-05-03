@extends('layouts.app')

@section('title', 'HMS - Command Center')

@section('content')
<style>
    :root {
        --glass-bg: rgba(30, 41, 59, 0.6);
        --neon-blue: #3b82f6;
        --neon-green: #10b981;
        --neon-orange: #f59e0b;
    }
    body { background: radial-gradient(circle at top right, #1e293b, #0f172a); }
    .glass-panel {
        background: var(--glass-bg);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 20px;
        box-shadow: 0 8px 32px 0 rgba(0,0,0,0.37);
    }
    .stat-card {
        border-radius: 16px;
        padding: 1.25rem 1.5rem;
        background: var(--glass-bg);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.08);
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }
    .stat-icon {
        width: 52px; height: 52px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem; flex-shrink: 0;
    }
    .pc-card-pure {
        border-radius: 18px; padding: 18px;
        transition: all 0.4s cubic-bezier(0.175,0.885,0.32,1.275);
        border: 1px solid rgba(255,255,255,0.05);
        position: relative; overflow: hidden;
    }
    .pc-card-pure:hover { transform: scale(1.04); box-shadow: 0 0 20px rgba(59,130,246,0.3); }
    .pulse-active { animation: pulse-border 2s infinite; }
    @keyframes pulse-border {
        0%   { border-color: rgba(59,130,246,0.2); }
        50%  { border-color: rgba(59,130,246,0.8); }
        100% { border-color: rgba(59,130,246,0.2); }
    }
    .status-badge {
        font-size: 0.68rem; padding: 3px 10px;
        border-radius: 50px; text-transform: uppercase; letter-spacing: 1px;
    }
    .action-btn { border-radius: 50px; width: 100%; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.6rem; }
</style>

{{-- ALERTS --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4"
     style="background:rgba(16,185,129,0.2);color:#10b981;" role="alert">
    <strong>Berhasil!</strong> {{ session('success') }}
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
</div>
@endif
@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4"
     style="background:rgba(239,68,68,0.2);color:#ef4444;" role="alert">
    <strong>Error!</strong> {{ $errors->first() }}
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- STAT CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card border-start border-success border-4 d-flex align-items-center gap-3">
            <div class="stat-icon bg-success bg-opacity-25">💰</div>
            <div>
                <p class="text-secondary small mb-1">Total Revenue (Hari Ini)</p>
                <h4 class="fw-bold mb-0">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card border-start border-primary border-4 d-flex align-items-center gap-3">
            <div class="stat-icon bg-primary bg-opacity-25">👥</div>
            <div>
                <p class="text-secondary small mb-1">Member Aktif</p>
                <h4 class="fw-bold mb-0">{{ $activeMembers }} User</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card border-start border-info border-4 d-flex align-items-center gap-3">
            <div class="stat-icon bg-info bg-opacity-25">🖥️</div>
            <div>
                <p class="text-secondary small mb-1">PC Tersedia</p>
                <h4 class="fw-bold mb-0">{{ $pcAvailable }} Unit</h4>
            </div>
        </div>
    </div>
</div>

{{-- CHART --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="glass-panel p-4">
            <h5 class="fw-bold mb-4 text-warning">
                <i class="bi bi-graph-up-arrow me-2"></i>Statistik Pendapatan 7 Hari Terakhir
            </h5>
            <canvas id="revenueChart" style="max-height:280px;"></canvas>
        </div>
    </div>
</div>

{{-- MONITOR + QUICK ACTIONS --}}
<div class="row g-4">
    <div class="col-lg-9">
        <div class="glass-panel p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0"><span class="text-primary">#</span> Monitor Real-time</h5>
                <input type="text" id="searchPC"
                       class="form-control form-control-sm bg-dark border-secondary text-white"
                       style="max-width:200px;" placeholder="🔍 Cari PC / Member...">
            </div>
            <div class="row g-3" id="pcGrid">
                @foreach($computers as $pc)
                <div class="col-6 col-md-3 pc-grid-item">
                    @if($pc->status == 'Available')
                        <div class="pc-card-pure bg-dark bg-opacity-50 text-center h-100">
                            <span class="text-secondary fw-bold d-block mb-1">{{ $pc->pc_name }}</span>
                            <div class="my-3 opacity-25"><h1 class="mb-0">💤</h1></div>
                            <span class="status-badge bg-secondary">{{ $pc->type }} · Offline</span>
                        </div>
                    @elseif($pc->status == 'In-Use')
                        @php
                            $activeRental = \App\Models\Rental::where('computer_id', $pc->id)->latest()->first();
                            $endTimeJs    = $activeRental ? \Carbon\Carbon::parse($activeRental->end_time)->toIso8601String() : '';
                            $userName     = ($activeRental && $activeRental->user) ? $activeRental->user->name : 'MEMBER';
                        @endphp
                        <div class="pc-card-pure pulse-active h-100 active-pc-card"
                             data-endtime="{{ $endTimeJs }}"
                             style="background:linear-gradient(145deg,rgba(245,158,11,0.2),rgba(120,53,15,0.4));
                                    border-color:rgba(245,158,11,0.3);">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold text-warning">{{ $pc->pc_name }}</span>
                                <span class="status-badge bg-warning text-dark">In Use</span>
                            </div>
                            <h5 class="fw-bold text-uppercase text-truncate mb-2">{{ $userName }}</h5>
                            <div class="progress mb-2" style="height:4px;background:rgba(0,0,0,0.3);">
                                <div class="progress-bar bg-warning progress-bar-striped progress-bar-animated" style="width:100%"></div>
                            </div>
                            <div class="d-flex justify-content-between" style="font-size:0.7rem;">
                                <span>Sisa: <strong class="text-white countdown-timer">Menghitung...</strong></span>
                                <span class="text-warning">Aktif</span>
                            </div>
                        </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="glass-panel p-4 h-100 d-flex flex-column">
            <h6 class="fw-bold mb-4">⚡ Aksi Cepat</h6>
            <button class="btn btn-primary action-btn" data-bs-toggle="modal" data-bs-target="#modalTambahWaktu">➕ Mulai Sesi PC</button>
            <button class="btn btn-outline-warning action-btn" data-bs-toggle="modal" data-bs-target="#modalKirimPesanan">🍜 Kirim Pesanan</button>
            <button class="btn btn-outline-danger action-btn" data-bs-toggle="modal" data-bs-target="#modalMatikanPC">🚫 Matikan PC</button>
            <button class="btn btn-outline-success action-btn" data-bs-toggle="modal" data-bs-target="#modalTopUp">💰 Top Up Saldo</button>
            <a href="{{ route('admin.history') }}" class="btn btn-outline-info action-btn">📜 Riwayat Transaksi</a>
            <hr class="border-secondary mt-2 mb-3">
            <h6 class="fw-bold small text-secondary text-uppercase mb-3">Log Aktivitas</h6>
            <div class="small flex-grow-1">
                <div class="mb-2 pb-2 border-bottom border-secondary border-opacity-25">
                    <span class="text-success">●</span>
                    <span class="text-light ms-1">Sistem memuat {{ $computers->count() }} PC</span>
                </div>
                <div class="mb-2 pb-2 border-bottom border-secondary border-opacity-25">
                    <span class="text-warning">●</span>
                    <span class="text-light ms-1">{{ $computers->where('status','In-Use')->count() }} PC sedang aktif</span>
                </div>
                <div class="mb-2">
                    <span class="text-info">●</span>
                    <span class="text-light ms-1">Menunggu koneksi klien...</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- CHART JS + COUNTDOWN + SEARCH --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode($chartData->pluck('date')) !!},
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: {!! json_encode($chartData->pluck('total')) !!},
            borderColor: '#10b981',
            backgroundColor: 'rgba(16,185,129,0.1)',
            fill: true, tension: 0.4,
            pointBackgroundColor: '#10b981', pointRadius: 4
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.07)' }, ticks: { color: '#94a3b8' } },
            x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
        }
    }
});

setInterval(function() {
    document.querySelectorAll('.active-pc-card').forEach(function(card) {
        let endTimeString = card.getAttribute('data-endtime');
        if (!endTimeString) return;
        let distance = new Date(endTimeString).getTime() - Date.now();
        let timer = card.querySelector('.countdown-timer');
        if (distance < 0) {
            timer.innerHTML = "<span class='text-danger'>HABIS!</span>";
            card.classList.remove('pulse-active');
            setTimeout(() => window.location.reload(), 2000);
        } else {
            let h = String(Math.floor(distance / 3600000)).padStart(2, '0');
            let m = String(Math.floor((distance % 3600000) / 60000)).padStart(2, '0');
            let s = String(Math.floor((distance % 60000) / 1000)).padStart(2, '0');
            timer.textContent = h + ':' + m + ':' + s;
        }
    });
}, 1000);

document.getElementById('searchPC').addEventListener('input', function() {
    let q = this.value.toLowerCase();
    document.querySelectorAll('.pc-grid-item').forEach(function(item) {
        item.style.display = item.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>

{{-- MODAL: TOP UP --}}
<div class="modal fade" id="modalTopUp" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-panel text-white" style="border:1px solid rgba(16,185,129,0.3);">
            <div class="modal-header border-secondary border-opacity-25">
                <h5 class="modal-title fw-bold text-success">💰 Top Up Saldo Member</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.topup') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small text-secondary">Pilih Member</label>
                        <select class="form-select bg-dark text-white border-secondary" name="user_id" required>
                            <option value="">-- Pilih Member --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} (Saldo: Rp {{ number_format($user->balance, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-secondary">Nominal Top Up (Rp)</label>
                        <input type="number" name="amount" class="form-control bg-dark text-white border-secondary" placeholder="Contoh: 50000" min="1000" required>
                    </div>
                </div>
                <div class="modal-footer border-secondary border-opacity-25">
                    <button type="button" class="btn btn-outline-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold">Proses Top Up</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL: MULAI SESI --}}
<div class="modal fade" id="modalTambahWaktu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-panel text-white" style="border:1px solid rgba(59,130,246,0.3);">
            <div class="modal-header border-secondary border-opacity-25">
                <h5 class="modal-title fw-bold text-primary">➕ Mulai Sesi PC</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ url('/admin/billing/start') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small text-secondary">Pilih PC (Yang Tersedia)</label>
                        <select class="form-select bg-dark text-white border-secondary" name="computer_id" required>
                            <option value="">-- Pilih Komputer --</option>
                            @foreach($computers->where('status', 'Available') as $pc)
                                <option value="{{ $pc->id }}">{{ $pc->pc_name }} ({{ $pc->type }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-secondary">Pilih Member</label>
                        <select class="form-select bg-dark text-white border-secondary" name="user_id" required>
                            <option value="">-- Pilih Member --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} — Saldo: Rp {{ number_format($user->balance, 0, ',', '.') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-secondary">Pilih Paket Billing</label>
                        <select class="form-select bg-dark text-white border-secondary" name="package_id" required>
                            <option value="">-- Pilih Paket --</option>
                            @foreach($packages as $pkg)
                                <option value="{{ $pkg->id }}">{{ $pkg->package_name }} (Rp {{ number_format($pkg->price, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-secondary border-opacity-25">
                    <button type="button" class="btn btn-outline-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Mulai Billing 🚀</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL: MATIKAN PC --}}
<div class="modal fade" id="modalMatikanPC" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-panel text-white" style="border:1px solid rgba(239,68,68,0.3);">
            <div class="modal-header border-secondary border-opacity-25">
                <h5 class="modal-title fw-bold text-danger">🚫 Hentikan Sesi PC</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ url('/admin/billing/stop') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small text-secondary">Pilih PC yang Ingin Dimatikan</label>
                        <select class="form-select bg-dark text-white border-secondary" name="computer_id" required>
                            <option value="">-- Pilih Komputer Aktif --</option>
                            @foreach($computers->where('status', 'In-Use') as $pc)
                                <option value="{{ $pc->id }}">{{ $pc->pc_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <p class="text-warning small mb-0">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Sisa waktu member akan hangus dan PC kembali tersedia.
                    </p>
                </div>
                <div class="modal-footer border-secondary border-opacity-25">
                    <button type="button" class="btn btn-outline-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold">Matikan PC</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL: KIRIM PESANAN --}}
<div class="modal fade" id="modalKirimPesanan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-panel text-white" style="border:1px solid rgba(245,158,11,0.3);">
            <div class="modal-header border-secondary border-opacity-25">
                <h5 class="modal-title fw-bold text-warning">🍜 Kirim Pesanan F&amp;B</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ url('/admin/order/store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small text-secondary">Kirim ke PC</label>
                        <select class="form-select bg-dark text-white border-secondary" name="computer_id" required>
                            <option value="">-- Pilih PC Aktif --</option>
                            @foreach($computers->where('status', 'In-Use') as $pc)
                                <option value="{{ $pc->id }}">{{ $pc->pc_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-secondary">Pilih Menu</label>
                        <select class="form-select bg-dark text-white border-secondary" name="product_id" required>
                            <option value="">-- Pilih Makanan/Minuman --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->product_name }} (Rp {{ number_format($product->price, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-secondary">Jumlah Pesanan (Qty)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-secondary">
                                <i class="bi bi-cart-plus"></i>
                            </span>
                            <input type="number" name="quantity" class="form-control bg-dark text-white border-secondary" value="1" min="1" required>
                        </div>
                        <small class="text-muted" style="font-size:0.65rem;">Minimal pembelian 1 porsi/gelas</small>
                    </div>
                </div>
                <div class="modal-footer border-secondary border-opacity-25">
                    <button type="button" class="btn btn-outline-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold text-dark">
                        Kirim Pesanan <i class="bi bi-send-fill ms-1"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
