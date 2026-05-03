<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Computer;
use App\Models\User;
use App\Models\Package;
use App\Models\Rental;
use App\Models\Product; // Pastikan ini terpanggil
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
   public function index()
{
    // 1. Hitung Revenue Hari Ini (Sewa PC + F&B)
    $todayRevenue = \App\Models\Rental::whereDate('created_at', \Carbon\Carbon::today())
                        ->sum('total_price');

    // 2. Hitung Member Aktif (Yang lagi main)
    $activeMembers = \App\Models\Rental::where('end_time', '>', now())->count();

    // 3. Hitung PC Available
    $pcAvailable = \App\Models\Computer::where('status', 'Available')->count();

    // 4. Data buat Grafik (7 Hari Terakhir)
    $chartData = \App\Models\Rental::selectRaw('DATE(created_at) as date, SUM(total_price) as total')
                    ->where('created_at', '>=', now()->subDays(7))
                    ->groupBy('date')
                    ->get();

    $computers = \App\Models\Computer::all();
    $users = \App\Models\User::where('role', 'member')->get();
    $packages = \App\Models\Package::all();
    $products = \App\Models\Product::all();

    return view('admin.dashboard', compact(
        'todayRevenue', 'activeMembers', 'pcAvailable', 
        'computers', 'users', 'packages', 'products', 'chartData'
    ));
}

    public function startBilling(Request $request)
    {
        $request->validate([
            'computer_id' => 'required',
            'user_id' => 'required',
            'package_id' => 'required',
        ]);

        $user = User::find($request->user_id);
        $package = Package::find($request->package_id);
        $pc = Computer::find($request->computer_id);

        if ($user->balance < $package->price) {
            return back()->withErrors(['error' => 'Saldo member tidak cukup!']);
        }

        $user->decrement('balance', $package->price);
        $pc->update(['status' => 'In-Use']);

        Rental::create([
            'user_id' => $user->id,
            'computer_id' => $pc->id,
            'package_id' => $package->id,
            'start_time' => Carbon::now(),
            'end_time' => Carbon::now()->addMinutes($package->duration),
            'total_price' => $package->price,
        ]);

        return back()->with('success', 'Billing dimulai! PC ' . $pc->pc_name . ' menyala.');
    }

    public function stopBilling(Request $request)
    {
        $pc = Computer::find($request->computer_id);
        if ($pc) {
            $pc->update(['status' => 'Available']);
            return back()->with('success', 'Sesi PC berhasil dihentikan.');
        }
        return back()->withErrors(['error' => 'PC tidak ditemukan!']);
    }

 public function storeOrder(Request $request)
{
    // Validasi input
    $request->validate([
        'computer_id' => 'required',
        'product_id' => 'required',
        'quantity' => 'required|integer|min:1',
    ]);

    // 1. CARI RENTAL (Ini yang tadi ketinggalan)
    $rental = \App\Models\Rental::where('computer_id', $request->computer_id)
                    ->where('end_time', '>', now()) // Pastikan sesinya masih aktif
                    ->latest()
                    ->first();

    if (!$rental) {
        return back()->withErrors(['error' => 'Waduh, nggak ada sesi aktif di PC ini bang!']);
    }

    // 2. CARI PRODUK
    $product = \App\Models\Product::find($request->product_id);
    
    if ($product->stock < $request->quantity) {
        return back()->withErrors(['error' => 'Stok ' . $product->product_name . ' nggak cukup cuy!']);
    }

    // 3. SIMPAN KE DETAIL PESANAN
    \App\Models\OrderDetail::create([
        'rental_id' => $rental->id,
        'product_id' => $product->id,
        'quantity' => $request->quantity,
        'price_at_time' => $product->price
    ]);

    // 4. UPDATE STOK & HARGA RENTAL
    $product->decrement('stock', $request->quantity);
    $rental->increment('total_price', $product->price * $request->quantity);

    return back()->with('success', 'Pesanan ' . $product->product_name . ' berhasil dicatat!');
    return back()->with('success', 'Pesanan ' . $product->product_name . ' sebanyak ' . $request->quantity . ' porsi berhasil dikirim ke PC!');
}
public function history()
{
    // Ambil semua riwayat rental, urutkan dari yang terbaru
    $rentals = \App\Models\Rental::with(['user', 'computer', 'package'])->latest()->get();
    
    return view('admin.history', compact('rentals'));
}
}