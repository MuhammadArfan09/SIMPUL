<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
        $rules = ['wallpaper' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']];
        foreach (Profile::OPTIONS as $field => $options) {
            $rules[$field] = ['required', Rule::in($options)];
        }

        $data = $request->validate($rules);
        unset($data['wallpaper']);

        $profile = $request->user()->profile()->firstOrFail();
        $lama = $profile->wallpaper;

        if ($request->hasFile('wallpaper')) {
            $data['wallpaper'] = $request->file('wallpaper')->store('wallpapers', 'public');
        } elseif ($request->boolean('hapus_wallpaper')) {
            $data['wallpaper'] = null;
        }

        $profile->update($data);

        if ($lama && array_key_exists('wallpaper', $data)) {
            Storage::disk('public')->delete($lama);
        }

        return back()->with('status', 'Tampilan disimpan.');
    }
}
