<?php

namespace App\Http\Controllers\Snippets;

use App\Http\Controllers\Controller;
use App\Http\Requests\Snippets\Document\StoreRequest;
use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function store(StoreRequest $request)
    {
        $document = Document::create($request->validated());

        return redirect()->back()->with([
            'message' => 'Document has been created',
            'data' => $document,
        ]);
    }
}
