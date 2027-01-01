<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ProfileDetailsRequest;

class ProfileDetailsController extends Controller
{
    public function edit(Request $request)
    {
    return view('profile-details', ['profile' => $request->user()->profile]);
    }

    public function update(ProfileDetailsRequest $request)
    {
        // user_id diisi dari user yang login, bukan dari form
        $request->user()->profile()->updateOrCreate([], $request->validated());

        return back()->with('status', 'Profil disimpan.');
    }
}
