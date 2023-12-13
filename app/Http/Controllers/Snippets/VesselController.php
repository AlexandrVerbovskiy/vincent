<?php

namespace App\Http\Controllers\Snippets;

use App\Http\Controllers\Controller;
use App\Http\Requests\Vessel\StoreRequest;
use App\Models\VesselCodeLiner;
use Illuminate\Http\Request;

class VesselController extends Controller
{
    public function store(StoreRequest $request)
    {
        $vessel = VesselCodeLiner::create($request->validated());

        return redirect()->back()->with([
            'message' => 'Vessel has been created',
            'data' => $vessel,
        ]);
    }
}
