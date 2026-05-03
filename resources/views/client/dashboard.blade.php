@extends('layouts.app')

@section('title', 'HMS - Client Session')

@section('content')
<div class="container d-flex align-items-center justify-content-center" style="min-height: 80vh;">
    @php
        // Ambil sesi rental aktif milik user ini
        $rental = \App\Models\Rental::where('user_id', Auth::id())
                    ->where('end_time', '>', \Carbon\Carbon::now())
                    ->latest()->first();
        $endTimeJs = $rental ? \Carbon\Carbon::parse($rental->end_time)->toIso8601String() : '';
    @endphp

    <div class="glass-panel p-5 text-center shadow-lg" style="max-width: 600px; width: 100%; border: 2px solid rgba(59, 130, 246, 0.5);">
        <h1 class="fw-bold mb-4">HELLO, <span class="text-primary text-uppercase">{{ Auth::user()->name }}</span>! 🔥</h1>
        
        <div class="py-4 mb-4 border-top border-bottom border-secondary border-opacity-25">
            <small class="text-secondary d-block mb-2">SISA WAKTU BERMAIN</small>
            <h1 class="display-1 fw-bold text-white mb-0" id="client-timer">00:00:00</h1>
        </div>

        <div class="row g-3 mb-4 text-start">
            <div class="col-6">
                <div class="p-3 rounded bg-dark bg-opacity-50 border border-secondary border-opacity-25">
                    <small class="text-secondary d-block">Total Tagihan</small>
                    <span class="fw-bold text-warning">Rp {{ number_format($rental->total_price ?? 0, 0, ',', '.') }}</span>
                </div>
            </div>
            <div class="col-6">
                <div class="p-3 rounded bg-dark bg-opacity-50 border border-secondary border-opacity-25">
                    <small class="text-secondary d-block">Status PC</small>
                    <span class="fw-bold text-success">VERIFIED</span>
                </div>
            </div>
        </div>
<div class="card glass-panel mb-4" style="border: 1px solid rgba(16, 185, 129, 0.3);">
    <div class="card-body d-flex align-items-center justify-content-between py-3">
        <div class="d-flex align-items-center">
            <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3">
                <i class="bi bi-wallet2 text-success fs-4"></i>
            </div>
            <div>
                <p class="text-secondary small mb-0">Saldo Tersedia</p>
                <h4 class="fw-bold text-white mb-0">
                    Rp {{ number_format(Auth::user()->balance, 0, ',', '.') }}
                </h4>
            </div>
        </div>
        <div class="text-end">
            <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3">
                <i class="bi bi-patch-check-fill me-1"></i> Akun Terverifikasi
            </span>
        </div>
    </div>
</div>
        <div class="d-grid gap-3">
            <button class="btn btn-warning py-3 fw-bold rounded-pill" data-bs-toggle="modal" data-bs-target="#modalKirimPesanan">
                <i class="bi bi-cup-hot-fill"></i> PESAN MAKANAN / MINUMAN
            </button>
            <div class="mt-4 p-3 glass-panel text-start" style="max-height: 200px; overflow-y: auto;">
    <p class="small text-secondary mb-2 uppercase fw-bold" style="font-size: 0.6rem;">Konfirmasi Pesanan Anda:</p>
    @php
        $activeRental = \App\Models\Rental::where('user_id', Auth::id())->where('end_time', '>', now())->latest()->first();
    @endphp
    
    @if($activeRental && $activeRental->details->count() > 0)
        @foreach($activeRental->details as $detail)
            <div class="d-flex justify-content-between align-items-center mb-2 border-bottom border-secondary border-opacity-25 pb-1">
                <span class="small">🍜 {{ $detail->product->product_name }}</span>
                <span class="badge bg-primary">x{{ $detail->quantity }}</span>
            </div>
        @endforeach
    @else
        <p class="text-muted small italic">Belum ada pesanan F&B saat ini.</p>
    @endif
</div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100 rounded-pill">LOGOUT (STOP SESSION)</button>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalKirimPesanan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-panel text-white">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-warning">🍜 Menu Kantin HMS</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ url('/admin/order/store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="computer_id" value="{{ $rental->computer_id ?? '' }}">
                    <div class="mb-3">
                        <label class="form-label small">Pilih Menu</label>
                        <select class="form-select bg-dark text-white border-secondary" name="product_id" required>
                            @foreach(\App\Models\Product::all() as $product)
                                <option value="{{ $product->id }}">{{ $product->product_name }} (Rp {{ number_format($product->price, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Jumlah</label>
                        <input type="number" name="quantity" class="form-control bg-dark text-white border-secondary" value="1" min="1">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-warning w-100 fw-bold text-dark rounded-pill">KONFIRMASI PESANAN</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const endTimeStr = "{{ $endTimeJs }}";
    if(endTimeStr) {
        const endTime = new Date(endTimeStr).getTime();
        setInterval(function() {
            const now = new Date().getTime();
            const distance = endTime - now;
            if (distance < 0) {
                document.getElementById("client-timer").innerHTML = "HABIS";
                location.reload();
            } else {
                let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                let seconds = Math.floor((distance % (1000 * 60)) / 1000);
                document.getElementById("client-timer").innerHTML = 
                    (hours < 10 ? "0"+hours : hours) + ":" + 
                    (minutes < 10 ? "0"+minutes : minutes) + ":" + 
                    (seconds < 10 ? "0"+seconds : seconds);
            }
        }, 1000);
    }
</script>
@endsection