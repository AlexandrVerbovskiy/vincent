<?php

namespace App\Http\Controllers\Certificates;

use App\Http\Controllers\Controller;
use App\Http\Requests\Certificates\LC\DeleteRequest;
use App\Http\Requests\Certificates\LC\StoreRequest;
use App\Models\Certificates\LetterCredit;
use App\Services\FileConvertService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LetterCreditController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request, FileConvertService $fileConvertService)
    {
        $letterCredit = LetterCredit::storeFromRequest($request);

//        $converted = $fileConvertService->convert('https://vince.dev.yeducoders.com/storage/letter_of_credits/LETTER OF CREDIT - ANZ (1).pdf');
//        $converted = $fileConvertService->convert('https://vince.dev.yeducoders.com/storage/letter_of_credits/Export letter of credit - ELC402303115 - 015ITSY120993.pdf');
//        $converted = $fileConvertService->convert('https://vince.dev.yeducoders.com/storage/letter_of_credits/AD5124022000_BOC_LC.pdf');
        $converted = $fileConvertService->convert($letterCredit->original_url);

        if ($converted) {
            $letterCredit->converted($converted);

            return redirect()->back()->with([
                'message' => __('lc.created'),
                'data' => $letterCredit,
            ]);
        } else {
            $letterCredit->deleteWithFiles();
            return redirect()->back()->with('message', __('lc.error'));
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(LetterCredit $letterCredit)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LetterCredit $letterCredit)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LetterCredit $letterCredit)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request,LetterCredit $letterCredit)
    {
        $letterCredit->deleteWithFiles();

        return redirect()->back()->with('message', __('lc.deleted'));
    }
}
