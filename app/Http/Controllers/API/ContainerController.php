<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\v1\Container\DeleteRequest;
use App\Http\Requests\API\v1\Container\StoreRequest;
use App\Http\Requests\API\v1\Container\UpdateRequest;
use App\Models\Container;
use Illuminate\Support\Facades\DB;

class ContainerController extends Controller
{
    public function store(StoreRequest $request)
    {
        $container = Container::create($request->validated());

        return redirect()->back()->with([
            'message' => __('container.created'),
            'data' => $container,
        ]);
    }

    public function update(UpdateRequest $request, Container $container)
    {
        $container->update($request->validated());

        return redirect()->back()->with([
            'message' => __('container.updated'),
            'data' => $container,
        ]);
    }

    public function delete(DeleteRequest $request)
    {
        DB::transaction(function () use ($request) {
            foreach ($request->validated('items_id') as $id) {
                $container = Container::find($id);
                $container->delete();
            }

            return redirect()->back()->with('message', __('container.deleted'));
        });
    }
}
