<?php

namespace App\Http\Controllers\Snippets;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\Port\DeleteRequest;
use App\Http\Requests\Api\v1\Port\StoreRequest;
use App\Http\Requests\Api\v1\Port\UpdateRequest;
use App\Models\Port;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PortController extends Controller
{
    public function get(Request $request)
    {
        $like = $request->input('like');

        $query = Port::query()->with('country')->skip($request->input('offset'))->take($request->input('limit'));

        if ($like) {
            $query
                ->orWhere('name', 'LIKE', "%$like%")
                ->orWhere('un_code', 'LIKE', "%$like%");
        }

        return response()->json($query->get());
    }

    public function store(StoreRequest $request)
    {
        $port = Port::create([
            'name' => $request->validated('name'),
            'un_code' => $request->validated('un_code'),
            'country_id' => $request->validated('country.id'),
            'port_country_name' => strtoupper(
                $request->validated('name') . ', ' . $request->validated('country.name')
            ),
        ]);

        return redirect()->back()->with([
            'message' => __('port.created'),
            'data' => Port::find($port->id)->toArray(),
        ]);
    }

    public function update(UpdateRequest $request, Port $port)
    {
        $port->update([
            'name' => $request->validated('name'),
            'un_code' => $request->validated('un_code'),
            'country_id' => $request->validated('country.id'),
            'port_country_name' => strtoupper(
                $request->validated('name') . ', ' . $request->validated('country.name')
            ),
        ]);

        return redirect()->back()->with([
            'message' => __('port.updated'),
            'data' => $port,
        ]);
    }

    public function delete(DeleteRequest $request)
    {
        DB::transaction(function () use ($request) {
            $deletedCount = 0;

            foreach ($request->validated('items_id') as $id) {
                $port = Port::find($id);
                $port->delete();
                $deletedCount++;
            }

            return redirect()->back()->with('message', __('port.deleted', ['count' => $deletedCount]));
        });
    }
}
