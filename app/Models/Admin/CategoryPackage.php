<?php

namespace App\Models\Admin;

use App\Models\Admin\Package;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class CategoryPackage extends Model
{
    protected $table = 'category_packages';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'user_id',
        'name',
        'status',
        'slug',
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

    protected static function booted()
    {
        static::creating(function ($category) {
            // Auto set user_id
            $category->user_id = Auth::id();

            // Generate unique slug
            $slug = Str::slug($category->name);
            $originalSlug = $slug;
            $counter = 1;

            while (self::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $counter++;
            }

            $category->slug = $slug;
        });
    }

    public function user()
    {
        // Relasi ke model User di folder Admin
        return $this->belongsTo(User::class);
    }

    public function packages()
    {
        // Relasi ke model Package di folder Admin
        return $this->hasMany(Package::class, 'category_packages_id');
    }
}
