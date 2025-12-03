<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ComplaintType;

class ComplaintTypeController extends Controller
{
    public function forAgency($agencyId)
    {
        $types = ComplaintType::where('government_agency_id', $agencyId)->get();
        return response()->json($types);
    }

    public function store(Request $request)
    {
    $validated = $request->validate([
        'agency_id' => 'required|exists:government_agencies,id',
        'name' => 'required|string|max:255'
    ]);

    $type = ComplaintType::create($validated);

    return response()->json(['message' => 'Created', 'data' => $type]);
    }

    public function update(Request $request, $id)
    {
    $validated = $request->validate([
        'name' => 'required|string|max:255'
    ]);

    $type = ComplaintType::find($id);
    if (!$type) return response()->json(['message' => 'Not found'], 404);

    $type->name = $validated['name'];
    $type->save();

    return response()->json(['message' => 'Updated', 'data' => $type]);
    }

    public function destroy($id)
    {
    $type = ComplaintType::find($id);
    if (!$type) return response()->json(['message' => 'Not found'], 404);

    $type->delete();

    return response()->json(['message' => 'Deleted']);
    }

}
