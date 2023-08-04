<?php

namespace App\Http\Controllers;

use App\Http\Requests\File\DownloadRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function download(DownloadRequest $request)
    {
        $model = $request->validated('model');
        $fileName = $request->validated('file_name');
        $modelID = $request->validated('id');

        $filePath = "$model/$modelID/$fileName";

        return Storage::download($filePath);
    }
}
