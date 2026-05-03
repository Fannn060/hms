<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Computer extends Model
{
    use HasFactory;

    // Tambahkan baris ini biar kolom status (dan pc_name/type) boleh diupdate
    protected $fillable = [
        'pc_name',
        'type',
        'status',
    ];
}