<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClickLog;

class ClickLogController extends Controller
{
    // Simpan log klik
    public function store(Request $request)
    {
        $request->validate([
            'button_key' => 'required|string|max:150',
            'meta' => 'nullable|array',
        ]);

        ClickLog::create([
            'button_key' => $request->button_key,
            'page'       => $request->page ?? url()->previous(),
            'user_id'    => auth()->id(),
            'session_id' => session()->getId(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'meta'       => $request->meta,
        ]);

        return response()->json(['status' => 'ok']);
    }

    // Ambil tombol yang paling sering diklik
    public function topClicks()
    {
        $data = ClickLog::select('button_key')
            ->selectRaw('COUNT(*) as total_clicks')
            ->groupBy('button_key')
            ->orderByDesc('total_clicks')
            ->limit(10)
            ->get();

        return response()->json($data);
    }
}
