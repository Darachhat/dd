<?php

namespace App\Models;

use App\Enums\CategoryEnum;
use App\Enums\ContactStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'name',
        'phone',
        'category',
        'message',
        'status'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'category' => CategoryEnum::class,
        'status' => ContactStatusEnum::class,
    ];
    public function scopeByStatus($query, ContactStatusEnum $status)
    {
        return $query->where('status', $status);
    }
    public function scopeByCategory($query, CategoryEnum $category)
    {
        return $query->where('category', $category);
    }
}
