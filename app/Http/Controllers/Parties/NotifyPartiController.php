<?php

namespace App\Http\Controllers\Parties;

use App\Exports\Excel\NotifyPartiExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\NotifyParti\DeleteRequest;
use App\Http\Requests\NotifyParti\SortRequest;
use App\Http\Requests\NotifyParti\StoreRequest;
use App\Http\Requests\NotifyParti\UpdateRequest;
use App\Models\Parties\NotifyParti;
use App\Models\Street;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

class NotifyPartiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/Parties/NotifyParti');
    }

    public function get(SortRequest $request)
    {
        $buyers = NotifyParti::getAllWithFilter($request->validated())
            ->paginate($request->validated('rowsPerPage'), $request->validated('page'));

        return response()->json($buyers);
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
    public function store(StoreRequest $request)
    {
        $street = Street::firstOrCreate(['name' => $request->validated('street_names')]);

        $buyer = NotifyParti::create($request->validated());

        $buyer->streets()->attach($street->id);

        return redirect()->back()->with('message', __('notify-parti.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(NotifyParti $notifyParti)
    {

    }


    public function update(UpdateRequest $request, NotifyParti $notifyParti, Street $street)
    {
        $streetNames = explode(',', $request->validated('street_names'));

        $streets = collect($streetNames)->map(function ($streetName) use ($street) {
            return $street->firstOrCreate(['name' => $streetName]);
        });

        $notifyParti->streets()->sync($streets->pluck('id'));

        $notifyParti->update($request->validated());

        return redirect()->back()->with('message', __('notify-parti.updated'));
    }


    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request,NotifyParti $notifyParti)
    {
        $notifyParti->delete();

        return redirect()->back()->with('message', __('consignee.deleted'));
    }

    public function exportToExcel(Request $request)
    {
        $fileName = 'consignees_' . now() .'.xlsx';

        return Excel::download(new NotifyPartiExport($request->input()), $fileName);
    }
}
