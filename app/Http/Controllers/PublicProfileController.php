<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;

class PublicProfileController extends Controller
{
    public function __invoke(Request $request, string $username)
    {
        $profile = Profile::with('user')->where('username', strtolower($username))->firstOrFail();
        $links = $profile->user->links()->where('is_active', true)->orderBy('position')->get();

        // kunjungan pemilik sendiri tidak dihitung
        if ($request->user()?->id !== (int) $profile->user_id) {
            $profile->user->visits()->create(['visited_at' => now()]);
        }

        return view('public-profile', compact('profile', 'links'));
    }
}
