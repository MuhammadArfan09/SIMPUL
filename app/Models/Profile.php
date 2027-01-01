<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = ['username', 'bio', 'avatar', 'theme', 'accent_color', 'button_style', 'profile_layout'];

    public const OPTIONS = [
        'theme' => ['kertas', 'putih', 'gelap'],
        'accent_color' => ['hijau', 'bata', 'biru'],
        'button_style' => ['garis', 'isi', 'pil'],
        'profile_layout' => ['tengah', 'kiri'],
    ];
    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
