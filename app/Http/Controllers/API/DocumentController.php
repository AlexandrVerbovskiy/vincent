<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\v1\Document\DeleteRequest;
use App\Http\Requests\API\v1\Document\StoreRequest;
use App\Http\Requests\API\v1\Document\UpdateRequest;
use App\Models\Document;
use Illuminate\Support\Facades\DB;

class DocumentController extends Controller
{
    public function store(StoreRequest $request)
    {
        $document = Document::create($request->validated());

        return redirect()->back()->with([
            'message' => __('document.created'),
            'data' => $document,
        ]);
    }

    public function update(UpdateRequest $request, Document $document)
    {
        $document->update([
            'name' => $request->validated('name'),
        ]);

        return redirect()->back()->with([
            'message' => __('document.updated'),
            'data' => $document,
        ]);
    }

    public function delete(DeleteRequest $request)
    {
        DB::transaction(function () use ($request) {
            $deletedCount = 0;

            foreach ($request->validated('items_id') as $id) {
                $document = Document::find($id);
                if ($document){
                    $document->delete();
                    $deletedCount++;
                }
            }

            return redirect()->back()->with('message', __('document.deleted', ['count' => $deletedCount]));
        });
    }
}
