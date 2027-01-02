<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    public const OPTIONS = [
        'theme' => ['kertas', 'putih', 'gelap'],
        'accent_color' => ['hijau', 'bata', 'biru'],
        'button_style' => ['garis', 'isi', 'pil', 'hitam', 'putih', 'kaca'],
        'profile_layout' => ['tengah', 'kiri'],
    ];

    protected $fillable = ['username', 'bio', 'avatar', 'wallpaper', 'theme', 'accent_color', 'button_style', 'profile_layout'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
