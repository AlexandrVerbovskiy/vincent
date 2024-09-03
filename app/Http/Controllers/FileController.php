<?php

namespace App\Http\Controllers;

use App\Http\Requests\File\DeleteRequest;
use App\Http\Requests\File\DownloadRequest;
use App\Models\Attachment;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function download(DownloadRequest $request)
    {
        $model = $request->validated('model');
        $fileName = $request->validated('file_name');
        $modelID = $request->validated('id');

        $filePath = "attachments/$model/$modelID/$fileName";

        return Storage::download($filePath);
    }

    public function delete(DeleteRequest $request, Attachment $attachment)
    {
        // get file path from url
        $filePath = explode('/storage',$attachment->path)[1];

        Storage::delete($filePath);

        if (!Storage::exists($filePath)) {
            $attachment->delete();
        }

        return redirect()->back()->with('message', __('file.deleted'));
    }
}
