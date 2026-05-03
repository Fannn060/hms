<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'computer_id',
        'package_id',
        'start_time',
        'end_time',
        'total_price',
    ];

    // JEMBATAN KE TABEL USER (Member)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // JEMBATAN KE TABEL COMPUTER (PC)
    public function computer()
    {
        return $this->belongsTo(Computer::class);
    }

    // JEMBATAN KE TABEL PACKAGE (Paket)
    public function package()
    {
        return $this->belongsTo(Package::class);
    }
    public function details()
{
    return $this->hasMany(OrderDetail::class);
}
}