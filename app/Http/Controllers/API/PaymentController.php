<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Payment\CreateRequest;
use App\Http\Requests\API\Payment\DeleteRequest;
use App\Http\Requests\API\Payment\UpdateRequest;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function store(CreateRequest $request)
    {
        $commodity = Payment::create($request->validated());

        return redirect()->back()->with([
            'message' => __('payment.created'),
            'data' => $commodity,
        ]);
    }

    public function update(UpdateRequest $request, Payment $payment)
    {
        $payment->update([
            'name' => $request->validated('name'),
            'description' => $request->validated('description'),
        ]);

        return redirect()->back()->with([
            'message' => __('payment.updated'),
            'data' => $payment,
        ]);
    }

    public function delete(DeleteRequest $request)
    {
        DB::transaction(function () use ($request) {
            foreach ($request->validated('items_id') as $id) {
                $payment = Payment::find($id);
                if ($payment) {
                    $payment->delete();
                }
            }

            return redirect()->back()->with('message', __('payment.deleted'));
        });
    }
}
