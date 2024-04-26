<?php

namespace App\Http\Controllers\Parties;

use App\Exports\Excel\PartyExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Party\DeleteRequest;
use App\Http\Requests\Party\SortRequest;
use App\Http\Requests\Party\StoreRequest;
use App\Http\Requests\Party\UpdateRequest;
use App\Models\Attachment;
use App\Models\Parties\Party;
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
        return Inertia::render('Tabs/Parties/Party/PartyView');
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
    public function store(StoreRequest $request, Attachment $attachment)
    {
        $data = $request->validated();
        $data['other_information'] =
            $request->validated('other_information') ? htmlspecialchars($data['other_information']) : null;

        $data['country_id'] = $request->validated('country.id');
        $data['city_id'] = $request->validated('city.id');

        $party = Party::create($data);
        $party->createNote($request->validated('internal_note'));
        $party->attachStreets($request->validated('street_names'));
        $party->types()->attach($request->validated('party_types_id'));

        $attachment->store($request->file('attachment'),'party',$party->id);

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
    public function update(UpdateRequest $request, Party $party, Attachment $attachment)
    {
        $data = $request->validated();
        $data['country_id'] = $request->validated('country.id');
        $data['city_id'] = $request->validated('city.id');

        $party->types()->sync($request->validated('party_types_id'));
        $party->update($data);
        $party->attachStreets($request->validated('street_names'));
        $party->updateNote($request->validated(['internal_note']));

        $attachment->store($request->file('attachment'),'party',$party->id);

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
