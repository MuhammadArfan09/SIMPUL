<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;
use Illuminate\Validation\Rule;

class AppearanceController extends Controller
{
        public function edit(Request $request)
    {
        $profile = $request->user()->profile;

        return $profile
            ? view('appearance', compact('profile'))
            : redirect()->route('profile-details.edit')->with('status', 'Buat username dulu.');
    }

    public function update(Request $request)
    {
        $rules = [];
        foreach (Profile::OPTIONS as $field => $options) {
            $rules[$field] = ['required', Rule::in($options)];
        }

        $profile = $request->user()->profile()->firstOrFail();
        $profile->update($request->validate($rules));

        return back()->with('status', 'Tampilan disimpan.');
    }
}
