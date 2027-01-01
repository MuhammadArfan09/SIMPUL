<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ProfileDetailsRequest;
use Illuminate\Support\Facades\Storage;

class ProfileDetailsController extends Controller
{
    public function edit(Request $request)
    {
    return view('profile-details', ['profile' => $request->user()->profile]);
    }

    public function update(ProfileDetailsRequest $request)
    {
        $data = $request->safe()->except('avatar');
        $lama = $request->user()->profile?->avatar;

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $request->user()->profile()->updateOrCreate([], $data);

        if ($lama && isset($data['avatar'])) {
            Storage::disk('public')->delete($lama);
        }

        return back()->with('status', 'Profil disimpan.');
    }
}
