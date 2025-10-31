<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index(Request $request)
    {

        return response()->json($request->user()->histories()->latest()->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'ip' => 'required|ip',
        ]);

        $history = $request->user()->histories()->create([
            'ip' => $request->ip,
        ]);

        return response()->json($history, 201);
    }

    public function destroy(Request $request)
    {
        $ids = $request->input('ids');

        $request->user()->histories()->whereIn('id', $ids)->delete();

        return response()->json(['message' => 'Selected history records deleted.'], 200);
    }
}
