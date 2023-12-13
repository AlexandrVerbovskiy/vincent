<?php

namespace App\Http\Controllers;

use App\Models\TransportCompany;
use Illuminate\Http\Request;

class TransportCompanyController extends Controller
{
    public function get()
    {
        $companies = TransportCompany::all();

        return response()->json($companies);
    }
}
