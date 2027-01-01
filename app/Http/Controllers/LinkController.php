<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LinkController extends Controller
{
    public function index(Request $request)
    {
        return view('links', ['links' => $request->user()->links()->orderBy('position')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:60'],
            'url' => ['required', 'url:http,https', 'max:2048'],
            'platform' => ['required', Rule::in(Link::PLATFORMS)],
        ]);

        $data['position'] = $request->user()->links()->max('position') + 1;
        $request->user()->links()->create($data);

        return back()->with('status', 'Tautan ditambahkan.');
    }

    public function destroy(Request $request, int $link)
    {
        $request->user()->links()->findOrFail($link)->delete();

        return back()->with('status', 'Tautan dihapus.');
    }
}