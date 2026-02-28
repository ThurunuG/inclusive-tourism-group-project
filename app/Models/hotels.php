<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class hotels extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'website',
        'phone_number',
        'description',
        'audio_path',
        'images',
        'accessibility'
    ];

    protected $casts = [
        'images' => 'array',
        'accessibility' => 'array',
    ];

    public function planners()
    {
        return $this->hasMany(planners::class, 'hotel_id');
    }

    public function reviews()
    {
        return $this->hasMany(reviews::class, 'hotel_id');
    }
}
