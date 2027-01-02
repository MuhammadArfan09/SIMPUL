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

        if ($request->user()?->id === (int) $profile->user_id) {
            // pratinjau: hanya mengubah tampilan, tidak disimpan
            foreach (Profile::OPTIONS as $field => $options) {
                if (in_array($request->query($field), $options, true)) {
                    $profile->$field = $request->query($field);
                }
            }
        } else {
            $profile->user->visits()->create(['visited_at' => now()]);
        }

        return view('public-profile', compact('profile', 'links'));
    }
}
