<?php

namespace App\Http\Controllers\Parties;

use App\Exports\Excel\PartnerExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Partner\DeleteRequest;
use App\Http\Requests\Partner\SortRequest;
use App\Http\Requests\Partner\StoreRequest;
use App\Http\Requests\Partner\UpdateRequest;
use App\Models\Attachment;
use App\Models\Parties\Partner;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

class PartnerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/Parties/Partner/PartnerView');
    }

    public function get(SortRequest $request)
    {
        $parties = Partner::getAllWithFilter($request->validated())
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
        $data['other_information'] = htmlspecialchars($data['other_information']);
        $data['country_id'] = $request->validated('country.id');
        $data['city_id'] = $request->validated('city.id');

        $partner = Partner::create($data);
        $partner->createNote($request->validated('internal_note'));
        $partner->attachStreets($request->validated('street_names'));
        $partner->types()->attach($request->validated('partner_types_id'));

        $attachment->store($request->file('attachment'),'partner',$partner->id);

        return redirect()->back()->with('message', __('partner.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Partner $partner)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Partner $partner)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Partner $partner, Attachment $attachment)
    {
        $data = $request->validated();
        $data['country_id'] = $request->validated('country.id');
        $data['city_id'] = $request->validated('city.id');

        $partner->types()->sync($request->validated('partner_types_id'));
        $partner->update($data);
        $partner->attachStreets($request->validated('street_names'));
        $partner->updateNote($request->validated(['internal_note']));

        $attachment->store($request->file('attachment'),'partner',$partner->id);

        return redirect()->back()->with('message', __('partner.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request,Partner $partner)
    {
        $partner->delete();

        return redirect()->back()->with('message', __('partner.deleted'));
    }

    public function exportToExcel(Request $request)
    {
        $fileName = 'buyers_' . now() . '.xlsx';

        return Excel::download(new PartnerExport($request->input()), $fileName);
    }
}
