<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Link extends Model
{
    public const PLATFORMS = ['website', 'portofolio', 'instagram', 'github', 'whatsapp', 'youtube', 'tiktok', 'linkedin'];
    protected $fillable = ['title', 'url', 'platform', 'position'];
    public function clicks(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(LinkClick::class);
    }
}