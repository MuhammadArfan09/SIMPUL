<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Link;

class LinkClickController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, int $link)
    {
        $item = Link::where('is_active', true)->findOrFail($link);

        if ($request->user()?->id !== (int) $item->user_id) {
            $item->clicks()->create(['clicked_at' => now()]);
        }

        return redirect()->away($item->url); // URL sudah divalidasi saat disimpan
    }
}
