<?php

namespace App\Models\Admin;

use App\Models\Admin\CategoryPackage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use User;

class Package extends Model
{
    // Disable auto increment karena pakai UUID
    public $incrementing = false;

    // Tipe primary key string (UUID)
    protected $keyType = 'string';

    // Mass assignable attributes
    protected $fillable = [
        'user_id',
        'category_packages_id',
        'name',
        'description',
        'price',
        'code_vouchers',
        'status',
        'slug',
        'duration_days',
        
    ];

    // Cast tipe data tanggal
    protected $casts = [
        'valid_from' => 'date',
        'valid_until' => 'date',
        'price' => 'decimal:2',
    ];

    // Otomatis generate UUID saat create record baru
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke CategoryPackage
    public function categoryPackage()
    {
        return $this->belongsTo(CategoryPackage::class, 'category_packages_id');
    }
}
