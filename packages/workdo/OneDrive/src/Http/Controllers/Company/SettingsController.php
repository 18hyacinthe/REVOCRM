<?php
// This file use for handle company setting page

namespace Workdo\OneDrive\Http\Controllers\Company;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($settings)
    {
        return view('one-drive::company.settings.index',compact('settings'));
    }

}
