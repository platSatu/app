<?php

namespace App\Models\Frontend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserDeposit extends Model
{
    use HasFactory;

    // Kalau primary key-nya string (UUID)
    protected $keyType = 'string';

    public $incrementing = false;

    protected $table = 'user_deposits';

    protected $fillable = [
        'id',
        'user_id',
        'amount',
        'payment_method',
        'order_id',
        'payment_status',
        'transaction_type',
        'transaction_date',
        'transaction_id',
        'kredit',
        'debit',
        'saldo',
    ];

    // Jika pakai timestamps, biasanya default sudah true
    public $timestamps = true;

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
    }
}
