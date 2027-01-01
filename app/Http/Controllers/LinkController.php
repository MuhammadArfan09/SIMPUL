<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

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
    public function update(Request $request, int $link)
    {
        $item = $request->user()->links()->findOrFail($link);

        // "edit{id}" memisahkan pesan error tiap tautan
        $item->update($request->validateWithBag("edit{$link}", [
            'title' => ['required', 'string', 'max:60'],
            'url' => ['required', 'url:http,https', 'max:2048'],
            'platform' => ['required', Rule::in(Link::PLATFORMS)],
        ]));

        return back()->with('status', 'Tautan diperbarui.');
    }

    public function toggle(Request $request, int $link)
    {
        $item = $request->user()->links()->findOrFail($link);
        $item->is_active = ! $item->is_active;
        $item->save();

        return back()->with('status', 'Status tautan diubah.');
    }

    public function move(Request $request, int $link)
    {
        $arah = $request->validate(['arah' => ['required', 'in:naik,turun']])['arah'];
        $ids = $request->user()->links()->orderBy('position')->pluck('id')->all();

        $i = array_search($link, $ids);
        abort_if($i === false, 404);
        $j = $arah === 'naik' ? $i - 1 : $i + 1;

        if (isset($ids[$j])) {
            [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];

            DB::transaction(function () use ($request, $ids) {
                foreach ($ids as $n => $id) {
                    $request->user()->links()->whereKey($id)->update(['position' => $n + 1]);
                }
            });
        }

        return back();
    }
}