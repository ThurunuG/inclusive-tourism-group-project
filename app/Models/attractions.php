<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class attractions extends Model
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
        return $this->hasMany(planners::class, 'attraction_id');
    }
}
