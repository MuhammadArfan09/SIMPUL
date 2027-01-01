<?php

namespace App\Http\Controllers;

use App\Models\Profile;

class PublicProfileController extends Controller
{
    public function __invoke(string $username)
    {
        $profile = Profile::with('user')->where('username', strtolower($username))->firstOrFail();
        $links = $profile->user->links()->where('is_active', true)->orderBy('position')->get();

        return view('public-profile', compact('profile', 'links'));
    }
}