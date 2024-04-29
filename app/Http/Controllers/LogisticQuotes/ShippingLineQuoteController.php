<?php

namespace App\Http\Controllers\LogisticQuotes;

use App\Actions\LogisticQuotes\Import\CheckImportValueAction;
use App\Actions\LogisticQuotes\Import\PrepareSheetToImportAction;
use App\Actions\LogisticQuotes\ShippingLineQuotes\CalculateOverallFreightRateAction;
use App\Exports\Excel\ShippingLineQuoteExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\LogisticQuotes\ShippingLineQuote\DeleteRequest;
use App\Http\Requests\LogisticQuotes\ShippingLineQuote\FindMatchesRequest;
use App\Http\Requests\LogisticQuotes\ShippingLineQuote\ImportRequest;
use App\Http\Requests\LogisticQuotes\ShippingLineQuote\SortRequest;
use App\Http\Requests\LogisticQuotes\ShippingLineQuote\StoreRequest;
use App\Http\Requests\LogisticQuotes\ShippingLineQuote\UpdateRequest;
use App\Models\ChargeUnit;
use App\Models\Commodity;
use App\Models\Container;
use App\Models\Currency;
use App\Models\LogisticQuotes\ShippingLineQuote;
use App\Models\Port;
use App\Models\Rates\Bunker;
use App\Models\Rates\CargoReleaseFee;
use App\Models\Rates\CarrierSecurityFee;
use App\Models\Rates\CleaningChargeDestination;
use App\Models\Rates\CustomsDocFeeDestination;
use App\Models\Rates\DestinationDocFee;
use App\Models\Rates\DestinationLandFreight;
use App\Models\Rates\DestinationThc;
use App\Models\Rates\DocumentFee;
use App\Models\Rates\EmsScc;
use App\Models\Rates\EquipmentMaintenanceFee;
use App\Models\Rates\LocalSupplementaryChargeDest;
use App\Models\Rates\Othc;
use App\Models\Rates\Sea;
use App\Models\Rates\SealingChargeDestination;
use App\Models\Rates\TaxImport;
use App\Models\ShippingCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

class ShippingLineQuoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/LogisticQuotes/ShippingLineQuote/ShippingLineQuoteView');
    }

    /**
     * Display the all resources.
     */
    public function get(SortRequest $request)
    {
        $parties = ShippingLineQuote::getAllWithFilter($request->validated())
            ->paginate($request->validated('rowsPerPage'), $request->validated('page'));

        return response()->json($parties);
    }

    function getMatches(FindMatchesRequest $request)
    {
        $containerType = $request->validated('container_type');
        $loadPortName = $request->validated('load_port.name');
        $destinationPortName = $request->validated('destination_port.name');
        $shippingCompanyName = $request->validated('shipping_company.name');

        $shippingLineQuotes = ShippingLineQuote::whereHas('container', function ($query) use ($containerType) {
            $query->where('name', $containerType);
        })
            ->whereHas('loadPort', function ($query) use ($loadPortName) {
                $query->where('name', $loadPortName);
            })
            ->whereHas('destinationPort', function ($query) use ($destinationPortName) {
                $query->where('name', $destinationPortName);
            })
            ->whereHas('shippingCompany', function ($query) use ($shippingCompanyName) {
                $query->where('name', $shippingCompanyName);
            })
            ->get();

        if (count($shippingLineQuotes)){
            $message = __('shippingLineQuote.matches.found',['count' => count($shippingLineQuotes)]);
        }else{
            $message = __('shippingLineQuote.matches.not.found');
        }

        return redirect()->back()->with([
            'message' => $message,
            'data' => $shippingLineQuotes,
        ]);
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
        DB::transaction(function () use ($request) {
            ShippingLineQuote::create([
                'shipping_company_id' => ShippingCompany::updateOrCreate([
                    'name' => $request->validated('shipping_company.name'),
                ], $request->validated(['shipping_company']))->id,

                'rate_start_date' => $request->validated('rate_start_date'),
                'rate_end_date' => $request->validated('rate_end_date'),
                'quote_contract_reference' => $request->validated('quote_contract_reference'),
                'routing_party' => $request->validated('routing_party'),
                'origin_country' => $request->validated('origin_country'),

                'load_port_id' => $request->validated('load_port.id') ?: null,
                'transshipment_port_id' => $request->validated('transshipment_port.id') ?: null,
                'destination_port_id' => $request->validated('destination_port.id') ?: null,

                'destination_country' => $request->validated('destination_country'),
                'free_time_port_of_loading' => $request->validated('free_time_port_of_loading'),
                'commodity_type_id' => $request->validated('commodity_type_id'),
                'container_id' =>
                    $request->validated('container') ?
                        Container::firstOrCreate(['name' => $request->validated('container')])->id : null,

                'currency_id' => $request->validated('currency.id'),

                'sea_id' => Sea::createOrUpdateAndGetId($request),
                'bunker_id' => Bunker::createOrUpdateAndGetId($request),
                'othc_id' => Othc::createOrUpdateAndGetId($request),
                'carrier_security_fee_id' => CarrierSecurityFee::createOrUpdateAndGetId($request),
                'ems_scc_id' => EmsScc::createOrUpdateAndGetId($request),
                'destination_land_freight_id' => DestinationLandFreight::createOrUpdateAndGetId($request),
                'document_fee_id' => DocumentFee::createOrUpdateAndGetId($request),
                'destination_thc_id' => DestinationThc::createOrUpdateAndGetId($request),
                'destination_doc_fee_id' => DestinationDocFee::createOrUpdateAndGetId($request),
                'equipment_maintenance_fee_id' => EquipmentMaintenanceFee::createOrUpdateAndGetId($request),
                'cleaning_charge_destination_id' => CleaningChargeDestination::createOrUpdateAndGetId($request),
                'customs_doc_fee_destination_id' => CustomsDocFeeDestination::createOrUpdateAndGetId($request),
                'local_supplementary_charge_dest_id' => LocalSupplementaryChargeDest::createOrUpdateAndGetId($request),
                'cargo_release_fee_id' => CargoReleaseFee::createOrUpdateAndGetId($request),
                'sealing_charge_destination_id' => SealingChargeDestination::createOrUpdateAndGetId($request),
                'tax_import_id' => TaxImport::createOrUpdateAndGetId($request),
                'overall_freight_rate' => $request->validated('overall_freight_rate'),
                'overall_freight_selected_rate' => json_encode($request->validated('overall_freight_selected_rate')),
            ]);
        });

        return redirect()->back()->with('message', __('shippingLineQuote.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(ShippingLineQuote $shippingLine)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ShippingLineQuote $shippingLine)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, ShippingLineQuote $shippingLine,)
    {
        DB::transaction(function () use ($shippingLine, $request) {
            $shippingLine->update([
                'shipping_company_id' => ShippingCompany::updateOrCreate([
                    'name' => $request->validated('shipping_company.name'),
                ], $request->validated(['shipping_company']))->id,

                'rate_start_date' => $request->validated('rate_start_date'),
                'rate_end_date' => $request->validated('rate_end_date'),
                'quote_contract_reference' => $request->validated('quote_contract_reference'),
                'routing_party' => $request->validated('routing_party'),
                'origin_country' => $request->validated('origin_country'),

                'load_port_id' => $request->validated('load_port.id') ?: null,
                'transshipment_port_id' => $request->validated('transshipment_port.id') ?: null,
                'destination_port_id' => $request->validated('destination_port.id') ?: null,

                'destination_country' => $request->validated('destination_country'),
                'free_time_port_of_loading' => $request->validated('free_time_port_of_loading'),
                'commodity_type_id' => $request->validated('commodity_type_id'),
                'container_id' =>
                    $request->validated('container') ?
                        Container::firstOrCreate(['name' => $request->validated('container')])->id : null,

                'currency_id' => $request->validated('currency.id'),

                'sea_id' => Sea::createOrUpdateAndGetId($request),
                'bunker_id' => Bunker::createOrUpdateAndGetId($request),
                'othc_id' => Othc::createOrUpdateAndGetId($request),
                'carrier_security_fee_id' => CarrierSecurityFee::createOrUpdateAndGetId($request),
                'ems_scc_id' => EmsScc::createOrUpdateAndGetId($request),
                'destination_land_freight_id' => DestinationLandFreight::createOrUpdateAndGetId($request),
                'document_fee_id' => DocumentFee::createOrUpdateAndGetId($request),
                'destination_thc_id' => DestinationThc::createOrUpdateAndGetId($request),
                'destination_doc_fee_id' => DestinationDocFee::createOrUpdateAndGetId($request),
                'equipment_maintenance_fee_id' => EquipmentMaintenanceFee::createOrUpdateAndGetId($request),
                'cleaning_charge_destination_id' => CleaningChargeDestination::createOrUpdateAndGetId($request),
                'customs_doc_fee_destination_id' => CustomsDocFeeDestination::createOrUpdateAndGetId($request),
                'local_supplementary_charge_dest_id' => LocalSupplementaryChargeDest::createOrUpdateAndGetId($request),
                'cargo_release_fee_id' => CargoReleaseFee::createOrUpdateAndGetId($request),
                'sealing_charge_destination_id' => SealingChargeDestination::createOrUpdateAndGetId($request),
                'tax_import_id' => TaxImport::createOrUpdateAndGetId($request),

                'overall_freight_rate' => $request->validated('overall_freight_rate'),
                'overall_freight_selected_rate' => $request->validated('overall_freight_selected_rate'),
            ]);
        });

        return redirect()->back()->with('message', __('shippingLineQuote.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request, ShippingLineQuote $shippingLine)
    {
        $shippingLine->delete();

        return redirect()->back()->with('message', __('shippingLineQuote.deleted'));
    }

    public function exportToExcel(Request $request)
    {
        $fileName = 'shipping_lines_' . now() . '.xlsx';

        return Excel::download(new ShippingLineQuoteExport($request->input()), $fileName);
    }

    public function import(ImportRequest $request)
    {
        $offset = $request->validated('header_offset');
        $file = $request->file('file')[0]->getRealPath();

        $defaultCurrency = Currency::where('code', $request->validated('default_currency'))->first();

        $data = PrepareSheetToImportAction::run($file, $offset);

        foreach ($data as $item) {
            $mergedArray = [];
            $mergedArray['rate_start_date'] = $request->validated('validity')[0];
            $mergedArray['rate_end_date'] = $request->validated('validity')[0];
            $mergedArray['shipping_company_id'] = ShippingCompany::firstOrCreate(['name' => $request->validated('headers.shipping_company')])->id;
            $mergedArray['currency_id'] = $request->validated('currency.id');

            foreach ($request->validated('headers') as $header => $currentHeader) {
                if (array_key_exists($currentHeader, $item)) {
                    $mergedArray[$header] = CheckImportValueAction::run($item[$currentHeader], $currentHeader, $defaultCurrency);
                }
            }

            $mergedArray = CalculateOverallFreightRateAction::run($mergedArray);

            DB::transaction(function () use ($mergedArray,$defaultCurrency){
                ShippingLineQuote::create([
                    'shipping_company_id' => $mergedArray['shipping_company_id'],

                    'rate_start_date' => $mergedArray['rate_start_date'],
                    'rate_end_date' => $mergedArray['rate_end_date'],

                    'routing_party' => $mergedArray['routing_party'],
                    'origin_country' => $mergedArray['origin_country'],

                    // need update ports logic
                    // 'load_port_id' => $request->validated('load_port.id') ?: null,
                    // 'transshipment_port_id' => $request->validated('transshipment_port.id') ?: null,
                    // 'destination_port_id' => $request->validated('destination_port.id') ?: null,

                    'destination_country' => $mergedArray['destination_country'],
                    'free_time_port_of_loading' => $mergedArray['free_time_port_of_loading'],
                    'commodity_id' => Commodity::firstOrCreate(['name' => $mergedArray['commodity']])->id,
                    'container_size' => $mergedArray['container_size'],
                    'container_type' => $mergedArray['container_type'],

                    'currency_id' => $defaultCurrency->id,

                    'sea_id' => Sea::createAndGetId($mergedArray),
                    'bunker_id' => Bunker::createAndGetId($mergedArray),
                    'othc_id' => Othc::createAndGetId($mergedArray),
                    'carrier_security_fee_id' => CarrierSecurityFee::createAndGetId($mergedArray),
                    'ems_scc_id' => EmsScc::createAndGetId($mergedArray),

                    'destination_land_freight_id' => DestinationLandFreight::createAndGetId($mergedArray),
                    'document_fee_id' => DocumentFee::createAndGetId($mergedArray),
                    'destination_thc_id' => DestinationThc::createAndGetId($mergedArray),
                    'destination_doc_fee_id' => DestinationDocFee::createAndGetId($mergedArray),
                    'equipment_maintenance_fee_id' => EquipmentMaintenanceFee::createAndGetId($mergedArray),
                    'cleaning_charge_destination_id' => CleaningChargeDestination::createAndGetId($mergedArray),
                    'customs_doc_fee_destination_id' => CustomsDocFeeDestination::createAndGetId($mergedArray),
                    'local_supplementary_charge_dest_id' => LocalSupplementaryChargeDest::createAndGetId($mergedArray),
                    'cargo_release_fee_id' => CargoReleaseFee::createAndGetId($mergedArray),
                    'sealing_charge_destination_id' => SealingChargeDestination::createAndGetId($mergedArray),
                    'tax_import_id' => TaxImport::createAndGetId($mergedArray),

                    'overall_freight_rate' => $mergedArray['overall_freight_rate'],
                ]);

            });
        };

        return redirect()->back()->with('message', __('shippingLineQuote.imported'));
    }
}
