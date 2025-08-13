<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $table = 'roles'; // Nama tabel sesuai migrasi

    protected $fillable = [
        'name',
        'status',
    ];

    // Jika pakai soft deletes, tambahkan ini:
    // use Illuminate\Database\Eloquent\SoftDeletes;
    // use SoftDeletes;
}
