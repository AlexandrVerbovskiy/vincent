<?php

namespace App\Http\Controllers\Parties;

use App\Exports\PartyExport;
use App\Http\Requests\Party\DeleteRequest;
use App\Http\Requests\Party\UpdateRequest;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Party\StoreRequest;
use App\Models\Country;
use App\Models\Parties\Party;
use App\Models\Street;
use Inertia\Inertia;

class PartyController extends Controller
{
    public function index()
    {
        return Inertia::render('Tabs/Parties/Party', [
            'countries' => Country::all()->toArray(),
        ]);
    }

    public function get(Request $request)
    {
        $page = $request->input('page');
        $limit = $request->input('rowsPerPage');
        $sortBy =  $request->input('sortBy');
        $sortType =  $request->input('sortType');
        $searchValue = $request->input('searchValue');

        $query = Party::join('countries', 'countries.id', '=', 'parties_template.country_id')
            ->join('cities', 'cities.id', '=', 'parties_template.city_id')
            ->join('streets', 'streets.id', '=', 'parties_template.street_id')
            ->select('parties_template.*', 'countries.name as country_name','cities.name as city_name','streets.name as street_name');

        if ($searchValue){
            foreach ($searchValue as $key => $value) {
                $query->where($key, 'like', "%$value%");
            }
        }

        $parties = $query->orderBy($sortBy, $sortType)->paginate($limit, ['*'], 'page', $page);

        return response()->json($parties);
    }

    public function store(StoreRequest $request)
    {
        $data = $request->validated();

        $street = Street::firstOrCreate(['name' => $request->validated('street')]);

        $data['street_id'] = $street->id;

        Party::create($data);

        return redirect()->back()->with('message', 'Party has been created');
    }

    public function exportPartyExel(Request $request)
    {
        $sortType = $request->input('sortType');
        $sortBy= $request->input('sortBy');

        $fileName = 'party_' . now() .'.xlsx';

        return Excel::download(new PartyExport($sortType,$sortBy), $fileName);
    }

    public function delete(DeleteRequest $request, Party $party)
    {
        $party->delete();

        return redirect()->back()->with('message', 'party has been deleted');
    }

    public function update(UpdateRequest $request, Party $party, Street $street)
    {
        $street = $street->firstOrCreate([
            'name' => $request->validated('street'),
        ]);

        $data = $request->validated();
        $data['street_id'] = $street->id;

        $party->update($data);

        return redirect()->back()->with('message', 'party has been updated');
    }
}
