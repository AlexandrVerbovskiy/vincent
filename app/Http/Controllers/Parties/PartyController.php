<?php

namespace App\Http\Controllers\Parties;

use App\Exports\Excel\PartyExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Party\DeleteRequest;
use App\Http\Requests\Party\SortRequest;
use App\Http\Requests\Party\StoreRequest;
use App\Http\Requests\Party\UpdateRequest;
use App\Models\Parties\Party;
use App\Models\Street;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

class PartyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/Parties/Party');
    }

    public function get(SortRequest $request)
    {
        $parties = Party::getAllWithFilter($request->validated())
            ->paginate($request->validated('rowsPerPage'), $request->validated('page'));

        return response()->json($parties);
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
        $data = $request->validated();
        $data['other_information'] = htmlspecialchars($data['other_information']);
        $data['internal_note'] = htmlspecialchars($data['internal_note']);

        $street = Street::firstOrCreate(['name' => $request->validated('street_names')]);

        $party = Party::create($data);

        $party->streets()->attach($street->id);
        $party->types()->attach($request->validated('party_types_id'));

        return redirect()->back()->with('message', __('party.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Party $party)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Party $party)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Party $party, Street $street)
    {
        $streetNames = explode(',', $request->validated('street_names'));

        // Создаем или находим улицы в базе данных
        $streets = collect($streetNames)->map(function ($streetName) use ($street) {
            return $street->firstOrCreate(['name' => $streetName]);
        });

        $party->streets()->sync($streets->pluck('id')->toArray());
        $party->types()->sync($request->validated('party_types_id'));

        $party->update($request->validated());

        return redirect()->back()->with('message', __('party.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request, Party $party)
    {
        $party->delete();

        return redirect()->back()->with('message', __('party.deleted'));
    }

    public function exportToExcel(Request $request)
    {
        $fileName = 'buyers_' . now() . '.xlsx';

        return Excel::download(new PartyExport($request->input()), $fileName);
    }
}
