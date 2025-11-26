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
}
