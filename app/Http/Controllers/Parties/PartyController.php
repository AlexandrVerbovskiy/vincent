<?php

namespace App\Http\Controllers\Parties;

use App\Exports\PartyExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Party\StoreRequest;
use App\Models\Country;
use App\Models\Parties\Party;
use App\Models\Street;
use Inertia\Inertia;
use Barryvdh\DomPDF\Facade\Pdf;
use Dompdf\Dompdf;

class PartyController extends Controller
{
    public function index()
    {
        return Inertia::render('Tabs/Parties/Party', [
            'parties' => Party::with('country', 'city', 'street')->get(),
            'countries' => Country::all()->toArray(),
        ]);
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
    public function exportPartyPdf(Request $request)
    {
//        $models = Party::with('city', 'country', 'street')->limit(100)->get();
        $models = DB::table('parties_template')->get();

        $html = view('pdf.test', compact('models'))->render();

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream();

//        dd($models)

//        $pdf = PDF::loadView('pdf.test', compact('models'))->setPaper('A4', 'landscape');
    }
}
