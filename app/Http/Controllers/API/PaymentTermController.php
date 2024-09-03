<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\v1\PaymentTerm\DeleteRequest;
use App\Http\Requests\API\v1\PaymentTerm\StoreRequest;
use App\Http\Requests\API\v1\PaymentTerm\UpdateRequest;
use App\Models\PaymentTerm;
use Illuminate\Support\Facades\DB;

class PaymentTermController extends Controller
{
    public function store(StoreRequest $request)
    {
        $paymentTerm = PaymentTerm::create($request->validated());

        return redirect()->back()->with([
            'message' => __('paymentTerm.created'),
            'data' => $paymentTerm,
        ]);
    }

    public function update(UpdateRequest $request, PaymentTerm $paymentTerm)
    {
        $paymentTerm->update($request->validated());

        return redirect()->back()->with([
            'message' => __('paymentTerm.updated'),
            'data' => $paymentTerm,
        ]);
    }

    public function delete(DeleteRequest $request)
    {
        DB::transaction(function () use ($request) {
            foreach ($request->validated('items_id') as $id) {
                $paymentTerm = PaymentTerm::find($id);
                if ($paymentTerm){
                    $paymentTerm->delete();
                }
            }

            return redirect()->back()->with('message', __('paymentTerm.deleted'));
        });
    }
}
