<?php

namespace App\Models\Apps;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CategoryProduct extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'category_products';

    protected $fillable = [
        'user_id',
        'store_id',
        'name',
        'slug',
        'status',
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

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
    }

    // Relasi ke UserStore
    public function store()
    {
        return $this->belongsTo(\App\Models\Frontend\UserStore::class, 'store_id', 'id');
    }
}
