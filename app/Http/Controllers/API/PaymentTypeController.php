<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\v1\PaymentType\DeleteRequest;
use App\Http\Requests\API\v1\PaymentType\StoreRequest;
use App\Http\Requests\API\v1\PaymentType\UpdateRequest;
use App\Models\PaymentType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $paymentType = PaymentType::create($request->validated());

        return redirect()->back()->with([
            'message' => __('paymentType.created'),
            'data' => $paymentType,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, PaymentType $paymentType)
    {
        $paymentType->update($request->validated());

        return redirect()->back()->with([
            'message' => __('paymentType.updated'),
            'data' => $paymentType,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request)
    {
        DB::transaction(function () use ($request) {
            foreach ($request->validated('items_id') as $id) {
                $paymentType = PaymentType::find($id);
                if ($paymentType) {
                    $paymentType->delete();
                }
            }

            return redirect()->back()->with('message', __('paymentType.deleted'));
        });
    }
}
