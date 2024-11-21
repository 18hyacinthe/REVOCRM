<?php
// This file use for handle company setting page

namespace Workdo\Twilio\Http\Controllers\Company;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\Notification;

class SettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($settings)
    {
        $notification_modules = Notification::where('type','Twilio')->groupBy('module')->pluck('module');
        $notify = Notification::where('type','Twilio')->get();
        return view('twilio::company.settings.index',compact('settings','notification_modules','notify'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }
}
