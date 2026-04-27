<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Snapshot;  
use Illuminate\Http\Request;

class SnapshotController extends Controller
{
    /* Get snapshot data */
    public function index(Request $request)
    {
        $query = Snapshot::query();

        if ($request->filled(['from', 'to'])) {
            $query->whereBetween('snapshot_date', [
                $request->from,
                $request->to
            ]);
        }

        return response()->json(
            $query->orderBy('snapshot_date', 'desc')->first()
        );
    }

    /* Update editable - headcount*/
    public function update(Request $request, $id)
    {
        $request->validate([
            'headcount' => 'required|integer|min:0'
        ]);

        $snapshot = Snapshot::findOrFail($id);
        $snapshot->update([
            'headcount' => $request->headcount
        ]);

        return response()->json($snapshot);
    }
}
