<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Movie extends Model
{
    protected $fillable = ['titulo', 'director', 'anio', 'genero',
        'duracion', 'synopsis', 'rating', 'user_id'];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function updateAverageRating()
    {
        $average = $this-> ratings()-> avg('puntuacion');
        $this-> update([
            'rating' => $average ? round($average, 2) : 0
        ]);
    }
}
