<?php

namespace App\Http\Controllers\Snippets;

use App\Http\Controllers\Controller;
use App\Http\Requests\OtherTerm\StoreRequest;
use App\Models\OtherTerm;
use Illuminate\Http\Request;

class OtherTermController extends Controller
{
    public function store(StoreRequest $request)
    {
        $otherTerm = OtherTerm::create($request->validated());

        return redirect()->back()->with([
            'message' => 'Other term snippet has been created',
            'data' => $otherTerm,
        ]);
    }
}
