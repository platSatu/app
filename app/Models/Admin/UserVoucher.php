<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\User;

class UserVoucher extends Model
{
    protected $table = 'user_vouchers';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $casts = [
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'used_at' => 'datetime',
    ];


    protected $fillable = [
        'id',
        'user_id',
        'package_id',
        'voucher_code',
        'url_code',
        'status',
        'valid_from',
        'valid_until',
        'used_at',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->getKey()) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    // Relasi ke User (asumsi User model ada di Admin)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Package
    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
