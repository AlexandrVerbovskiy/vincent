<?php

namespace App\Http\Controllers\Product;

use App\Exports\Excel\ProductExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\DeleteRequest;
use App\Http\Requests\Product\SortRequest;
use App\Http\Requests\Product\StoreRequest;
use App\Http\Requests\Product\UpdateRequest;
use App\Models\Attachment;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/Products/Product/ProductView');
    }

    public function get(SortRequest $request)
    {
        $parties = Product::getAllWithFilter($request->validated())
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
    public function store(StoreRequest $request , Attachment $attachment)
    {
        $data = $request->validated();
        $productDescription = $request->validated('product_description');
        $vendorProductDescription = $request->validated('vendor_product_description');

        $data['origin_country_id'] = $request->validated('origin_country.id');
        $data['purchasing_currency_id'] = $request->validated('purchasing_currency.id');
        $data['selling_currency_id'] = $request->validated('selling_currency.id');

        $data['product_description'] = $productDescription ? htmlspecialchars($productDescription) : null;
        $data['vendor_product_description'] = $vendorProductDescription ? htmlspecialchars($vendorProductDescription) : null;

        $product = Product::create($data);

        $attachment->store($request->file('attachment'), 'product', $product->id);

        return redirect()->back()->with('message', __('product.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Product $product, Attachment $attachment)
    {
        $data = $request->validated();
        $data['origin_country_id'] = $request->validated('origin_country.id');
        $data['purchasing_currency_id'] = $request->validated('purchasing_currency.id');
        $data['selling_currency_id'] = $request->validated('selling_currency.id');

        $product->update($data);

        $attachment->store($request->file('attachment'),'product',$product->id);

        return redirect()->back()->with('message', __('product.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request,Product $product)
    {
        $product->delete();

        return redirect()->back()->with('message', __('product.deleted'));
    }

    public function exportToExcel(Request $request)
    {
        $fileName = 'products' . now() . '.xlsx';

        return Excel::download(new ProductExport($request->input()), $fileName);
    }
}
