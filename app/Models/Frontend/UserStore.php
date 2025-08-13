<?php

namespace App\Models\Frontend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class UserStore extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'user_stores';

    protected $fillable = [
        'user_id',
        'store_id',
        'name',
        'description',
        'status',
        'location',
        'address',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    // Relasi ke user (asumsi user model di App\Models\User)
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
    }

    // Kalau nanti ada model Store, kamu bisa tambahkan relasi ini
    // public function store()
    // {
    //     return $this->belongsTo(\App\Models\Store::class, 'store_id', 'id');
    // }
}
