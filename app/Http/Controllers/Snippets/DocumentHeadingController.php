<?php

namespace App\Http\Controllers\Snippets;

use App\Http\Controllers\Controller;
use App\Http\Requests\DocumentHeading\StoreRequest;
use App\Models\DocumentTitle;

class DocumentHeadingController extends Controller
{
    public function store(StoreRequest $request)
    {
        $documentHeading = DocumentTitle::create($request->validated('heading'));

        return redirect()->back()->with([
                'message' => 'Heading has been created',
                'data' => $documentHeading,
                ]);
    }
}
