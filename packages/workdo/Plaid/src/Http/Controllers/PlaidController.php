<?php

namespace Workdo\Plaid\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\Setting;
use GuzzleHttp\Client;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Workdo\Account\Entities\Bill;
use Workdo\Account\Entities\BillPayment;
use Workdo\Account\Entities\Payment;
use Workdo\Account\Entities\Revenue;
use Workdo\Account\Entities\Transfer;

class PlaidController extends Controller
{
    public function setting(Request $request)
    {
        if(Auth::user()->isAbleTo('plaid manage'))
        {
            $getActiveWorkSpace = getActiveWorkSpace();
            $creatorId = creatorId();
            if($request->has('plaid_is_on'))
            {
                $post = $request->all();
                unset($post['_token']);
                foreach ($post as $key => $value) {
                    // Define the data to be updated or inserted
                    $data = [
                        'key' => $key,
                        'workspace' => $getActiveWorkSpace,
                        'created_by' => $creatorId,
                    ];

                    // Check if the record exists, and update or insert accordingly
                    Setting::updateOrInsert($data, ['value' => $value]);
                }
            }else{
                $data = [
                    'key' => 'plaid_is_on',
                    'workspace' => $getActiveWorkSpace,
                    'created_by' => $creatorId,
                ];
                // Check if the record exists, and update or insert accordingly
                Setting::updateOrInsert($data, ['value' => 'off']);
            }
            // Settings Cache forget
            comapnySettingCacheForget();
            return redirect()->back()->with('success','Plaid setting save sucessfully.');

        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    public function authenticate(Request $request)
    {

        Session::put('start-date',$request->start_date);
        Session::put('end-date',$request->end_date);
        if(\Auth::user()->isAbleTo('plaid auth'))
        {
            $company_settings = getCompanyAllSetting();
            try {
                $client = new Client();
                if((isset($company_settings['plaid_is_on']) ? $company_settings['plaid_is_on'] : 'off') == "on")
                {
                    if(isset($company_settings['company_plaid_mode']) && $company_settings['company_plaid_mode']=='live')
                    {
                        $url='https://api.plaid.com/link/token/create';
                    }
                    else
                    {
                        $url='https://sandbox.plaid.com/link/token/create';
                    }
                    $response = $client->post($url, [
                        'headers' => [
                            'Content-Type' => 'application/json',
                        ],
                        'json' => [
                            'client_id' => isset($company_settings['plaid_client_id']) ? $company_settings['plaid_client_id'] : '',
                            'secret' => isset($company_settings['plaid_secret_id']) ? $company_settings['plaid_secret_id'] : '',
                            'client_name' => isset($company_settings['plaid_user_name']) ? $company_settings['plaid_user_name'] : '',
                            'country_codes' => [isset($company_settings['plaid_country_code']) ? $company_settings['plaid_country_code'] : ''],
                            'language' => isset($company_settings['plaid_lang_code']) ? $company_settings['plaid_lang_code'] : '',
                            'user' => [
                                'client_user_id' => isset($company_settings['plaid_user_id']) ? $company_settings['plaid_user_id'] : '',
                            ],
                            'products' => ['transactions'],

                        ],
                    ]);
                    $data = json_decode($response->getBody()->getContents(), true);
                    return redirect()->route('plaid.token.link',[$data['link_token']]);
                }else{
                    return redirect()->back()->with('error', __('Set proper configuration in setting page.'));
                }
            } catch (\Throwable $th) {

                    return redirect()->back()->with('error',str_replace( array( '\'', '"', '`','{',"\n"), ' ', $th->getMessage()));
            }

        }
        else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }
    public function link($link_token)
    {
        $transactions=array();
        return view('plaid::plaid.transactions')->with('transactions', $transactions)->with('token',$link_token);
    }
    public function callback(Request $request)
    {
        $publicToken = $request->input('public_token');
        $client = new Client();
        $company_settings = getCompanyAllSetting();
        if( isset($company_settings['company_plaid_mode']) && $company_settings['company_plaid_mode']=='live')
        {
            $url='https://api.plaid.com/item/public_token/exchange';
        }
        else
        {
            $url='https://sandbox.plaid.com/item/public_token/exchange';
        }
        $response = $client->post($url, [
            'headers' => [
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'client_id' => isset($company_settings['plaid_client_id']) ? $company_settings['plaid_client_id'] : '',
                'secret' => isset($company_settings['plaid_secret_id']) ? $company_settings['plaid_secret_id'] : '',
                'public_token' => $publicToken,
            ],
        ]);
        $data = json_decode($response->getBody()->getContents(), true);
        $accessToken = $data['access_token'];
        Session::put('accessToken',$accessToken);
        return redirect()->route('plaid.bank.transactions');
    }

    public function transactions($accessToken = '')
    {
        if(\Auth::user()->isAbleTo('plaid transaction manage'))
        {
            try {
                $start_date=Session::get('start-date');
                $end_date=Session::get('end-date');
                $company_settings = getCompanyAllSetting();
                $getActiveWorkSpace = getActiveWorkSpace();
                $Transfer = Transfer::where('workspace',$getActiveWorkSpace)->get();
                $accessToken =Session::get('accessToken');
                $client = new Client();
                if(isset($company_settings['company_plaid_mode']) && $company_settings['company_plaid_mode']=='live')
                {
                    $url='https://api.plaid.com/transactions/get';
                }
                else
                {
                    $url='https://sandbox.plaid.com/transactions/get';
                }
                $response = $client->post($url, [
                    'headers' => [
                        'Content-Type' => 'application/json',
                    ],
                    'json' => [
                        'client_id' => isset($company_settings['plaid_client_id']) ? $company_settings['plaid_client_id'] : '',
                        'secret' => isset($company_settings['plaid_secret_id']) ? $company_settings['plaid_secret_id'] : '',
                        'access_token' => $accessToken,
                        'start_date' => $start_date,
                        'end_date' => $end_date
                    ],
                ]);
                $data = json_decode($response->getBody()->getContents(), true);

                $transactions = $data['transactions'];
                $invoice=Invoice::where('workspace',$getActiveWorkSpace)->get();
                $bill=Bill::where('workspace',$getActiveWorkSpace)->get();
                foreach ($transactions as $key => $value) {
                    foreach($value as $k => $val)
                    {
                        if($k=='date')
                        {
                            $date=$val;
                        }
                        if($k=='amount')
                        {
                            $amount=$val;
                        }
                    }
                    $Transfer = Transfer::where('workspace',$getActiveWorkSpace)->where('date',$date)->where('amount',$amount)->first();
                    $Payment = Payment::where('workspace', '=', $getActiveWorkSpace)->where('date',$date)->where('amount',$amount)->first();
                    $Revenue = Revenue::where('workspace', '=', $getActiveWorkSpace)->where('date',$date)->where('amount',$amount)->first();
                    if($Transfer)
                    {
                        $transactions[$key]['plaid_trans_status']='1';
                    }
                    elseif($Payment){
                        $transactions[$key]['plaid_trans_status']='1';
                    }
                    elseif($Revenue)
                    {
                        $transactions[$key]['plaid_trans_status']='1';
                    }
                    else
                    {
                        $transactions[$key]['plaid_trans_status']='0';
                    }

                    if(count($bill)>0)
                    {
                        foreach($bill as  $b_val)
                        {
                            $BillPayment = BillPayment::where('bill_id', '=',$b_val->id)->where('date',$date)->where('amount',$amount)->first();
                            if($BillPayment)
                            {
                                $transactions[$key]['plaid_trans_status']='1';
                            }
                        }
                    }
                    if(count($invoice)>0)
                    {
                        foreach($invoice as  $invoice_val)
                        {
                            $InvoicePayment = InvoicePayment::where('invoice_id', '=',$invoice_val->id)->where('date',$date)->where('amount',$amount)->first();
                            if($InvoicePayment)
                            {
                                $transactions[$key]['plaid_trans_status']='1';
                            }
                        }
                    }
                }
                return view('plaid::plaid.transactions')->with('transactions', $transactions);
            } catch (\Throwable $th) {
                $transactions=array();
                return view('plaid::plaid.transactions')->with('transactions', $transactions)->with('error', $th);
            }
        }
        else
        {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }

    }
    public function create(Request $request)
    {
        return view('plaid::plaid.create');
    }

    public function add_deatil($json)
    {
        $json=\Illuminate\Support\Facades\Crypt::decrypt($json);
        $transactions=json_decode($json);
        $getActiveWorkSpace = getActiveWorkSpace();
        $invoice = Invoice::where('workspace', '=', $getActiveWorkSpace)->where('status', '!=', 4)->get();
        $bill = Bill::where('workspace', '=', $getActiveWorkSpace)->where('status', '!=', 4)->get();
        return view('plaid::plaid.add-detail')->with('transactions',$transactions)->with('invoice',$invoice)->with('bill',$bill);
    }

    public function data_url(Request $request)
    {
        if($request->type=='invoice')
        {
            $data=route('invoice.payment',$request->id);
        }
        elseif($request->type=='bill')
        {
            $data=route('bill.payment',$request->id);
        }
        else{
            $data="";
        }
        return $data;
    }
    public static function plaid_country()
    {
        $data = [
            'US' => __('USA'),
            'GB'=> __('United Kingdom'),
            'DE'=> __('Germany'),
            'FR'=> __('France'),
            'NL'=> __('Netherlands'),
            'IE'=> __('Ireland'),
            'ES'=> __('Spain'),
            'SE'=> __('Sweden'),
            'DK'=> __('Denmark'),
            'PL'=> __('Poland'),
            'PT'=> __('Portugal'),
            'CA'=> __('Canada'),
        ];

        return $data;
    }
    public static function plaid_lang()
    {
        $data = [
            'da' => __('Danish'),
            'nl'=> __('Dutch'),
            'en'=> __('English'),
            'et'=> __('Estonian'),
            'fr'=> __('French'),
            'de'=> __('German'),
            'it'=> __('Italian'),
            'lv'=> __('Latvian'),
            'lt'=> __('Lithuanian'),
            'no'=> __('Norwegian'),
            'pl'=> __('Polish'),
            'pt'=> __('Portuguese'),
            'ro'=> __('Romanian'),
            'es'=> __('Spanish'),
            'se'=> __('Swedish'),
        ];

        return $data;
    }

    public function index()
    {
        return view('plaid::index');
    }


    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('plaid::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('plaid::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
