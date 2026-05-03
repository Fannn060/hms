@extends('layouts.app')

@section('title', 'HMS - Transaction History')

@section('content')
<div class="glass-panel p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-warning"><i class="bi bi-clock-history"></i> Riwayat Transaksi Warnet</h4>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light rounded-pill btn-sm">Kembali ke Monitor</a>
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-hover border-secondary border-opacity-25">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Member</th>
                    <th>PC</th>
                    <th>Detail Paket & F&B</th> <th>Total Bayar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rentals as $rental) <tr>
                    <td class="small text-secondary">{{ $rental->created_at->format('d M Y, H:i') }}</td>
                    <td class="fw-bold">{{ $rental->user->name }}</td>
                    <td>{{ $rental->computer->pc_name }}</td>
                    
                    <td>
                        <div class="fw-bold text-info">{{ $rental->package->package_name }}</div>
                        <hr class="my-1 border-secondary border-opacity-50">
                        <small class="text-secondary">Tambahan F&B:</small><br>
                        @forelse($rental->details as $item)
                            <span class="badge bg-dark border border-secondary mb-1" style="font-size: 0.7rem;">
                                {{ $item->product->product_name }} (x{{ $item->quantity }})
                            </span><br>
                        @empty
                            <small class="text-muted">Tidak ada pesanan</small>
                        @endforelse
                    </td>

                    <td class="text-success fw-bold">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                    <td>
                        @if($rental->end_time > now())
                            <span class="badge bg-warning text-dark">Active</span>
                        @else
                            <span class="badge bg-secondary">Completed</span>
                        @endif
                    </td>
                </tr>
                @endforeach </tbody>
        </table>
    </div>
</div>
@endsection