<?php
// This file use for handle company setting page

namespace Workdo\Mailchimp\Http\Controllers\Company;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($settings)
    {
        $mailchimp_modules =  \Workdo\Mailchimp\Entities\Mailchimp::where('type', 'mailchimp')->groupBy('module')->pluck('module');
        $mail =  \Workdo\Mailchimp\Entities\Mailchimp::where('type', 'mailchimp')->get();
        $active_module =  ActivatedModule();
        $dependency = explode(',', 'Mailchimp');
        $list = [];
        $list_id = [];
        $status = 0;
        if (!empty(company_setting('mailchimp_api_key'))) {
            $status = 1;
            try {
                $mailchimp =  \Workdo\Mailchimp\Entities\MailchimpUtility::mailchimp_api_call();
                $mailchimp_msg = $mailchimp['mailchimp']->ping->get();
                $api_key = $mailchimp['api_key'];
                $responsee = $mailchimp['mailchimp']->lists->getAllLists();
                $list = array_column($responsee->lists, 'name');
                $lists = array_column($responsee->lists, 'id');
                $list = array_combine(array_map(function ($el) use ($lists) {
                    return $lists[$el];
                }, array_keys($list)), array_values($list));
            } catch (\Exception $e) {
                $status = 0;
            }
        }
        return view('mailchimp::company.settings.index',compact('settings','mailchimp_modules', 'mail', 'list', 'list_id', 'status'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }
}
