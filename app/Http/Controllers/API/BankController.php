<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\v1\Bank\DeleteRequest;
use App\Http\Requests\API\v1\Bank\StoreRequest;
use App\Http\Requests\API\v1\Bank\UpdateRequest;
use App\Models\Bank;
use Illuminate\Support\Facades\DB;

class BankController extends Controller
{
    public function store(StoreRequest $request)
    {
        $bank = Bank::create($request->validated());

        return redirect()->back()->with([
            'message' => __('bank.created'),
            'data' => $bank,
        ]);
    }

    public function update(UpdateRequest $request, Bank $bank)
    {
        $bank->update($request->validated());

        return redirect()->back()->with([
            'message' => __('bank.updated'),
            'data' => $bank,
        ]);
    }

    public function delete(DeleteRequest $request)
    {
        DB::transaction(function () use ($request) {
            foreach ($request->validated('items_id') as $id) {
                $bank = Bank::find($id);
                if ($bank){
                    $bank->delete();
                }
            }

            return redirect()->back()->with('message', __('bank.deleted'));
        });
    }
}
