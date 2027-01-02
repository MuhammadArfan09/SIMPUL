<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function __invoke(Request $request)
    {
        return view('analytics', [
            'visits' => $request->user()->visits()->count(),
            'links' => $request->user()->links()->withCount('clicks')->orderByDesc('clicks_count')->get(),
        ]);
    }
}
