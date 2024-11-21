<?php
// This file use for handle company setting page

namespace Workdo\Plaid\Http\Controllers\Company;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Workdo\Plaid\Http\Controllers\PlaidController;

class SettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($settings)
    {
        $plaid_country=PlaidController::plaid_country();
        $plaid_lang=PlaidController::plaid_lang();
        return view('plaid::company.settings.index',compact('settings','plaid_country','plaid_lang'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }
}
