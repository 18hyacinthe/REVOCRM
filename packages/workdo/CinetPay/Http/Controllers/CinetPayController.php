<?php

namespace Modules\CinetPay\Http\Controllers;

use App\Models\Order;
use App\Models\Plan;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Modules\CinetPay\Events\CinetPayPaymentStatus;

class CinetPayController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public $cinetpay_api_key;
    public $cinetpay_site_id;
    public $cinetpay_is_on;
    public $currancy;

    public function setting(Request $request)
    {
        if (Auth::user()->isAbleTo('cinetpay manage')) {
            if ($request->has('cinetpay_is_on')) {
                $validator = Validator::make($request->all(), [
                    'cinetpay_api_key' => 'required|string',
                    'cinetpay_site_id' => 'required|string'
                ]);
                if ($validator->fails()) {
                    $messages = $validator->getMessageBag();

                    return redirect()->back()->with('error', $messages->first());
                }
            }
            $getActiveWorkSpace = getActiveWorkSpace();
            $creatorId = creatorId();
            if ($request->has('cinetpay_is_on')) {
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
            } else {
                $data = [
                    'key' => 'cinetpay_is_on',
                    'workspace' => $getActiveWorkSpace,
                    'created_by' => $creatorId,
                ];
                // Check if the record exists, and update or insert accordingly
                Setting::updateOrInsert($data, ['value' => 'off']);
            }
            // Settings Cache forget
            AdminSettingCacheForget();
            comapnySettingCacheForget();
            return redirect()->back()->with('success', 'Cinet setting save sucessfully.');
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function planPayWithCinetPay(Request $request)
    {
        $user = User::find(Auth::user()->id);
        $plan = Plan::find($request->plan_id);
        $admin_settings = getAdminAllSetting();
        $admin_currancy = !empty($admin_settings['defult_currancy']) ? $admin_settings['defult_currancy'] : 'INR';
        $authuser = Auth::user();
        $user_counter = !empty($request->user_counter_input) ? $request->user_counter_input : 0;
        $workspace_counter = !empty($request->workspace_counter_input) ? $request->workspace_counter_input : 0;
        $user_module = !empty($request->user_module_input) ? $request->user_module_input : '';
        $duration = !empty($request->time_period) ? $request->time_period : 'Month';
        $user_module_price = 0;
        if (!empty($user_module) && $plan->custom_plan == 1) {
            $user_module_array = explode(',', $user_module);
            foreach ($user_module_array as $key => $value) {
                $temp = ($duration == 'Year') ? ModulePriceByName($value)['yearly_price'] : ModulePriceByName($value)['monthly_price'];
                $user_module_price = $user_module_price + $temp;
            }
        }
        $user_price = 0;
        if ($user_counter > 0) {
            $temp = ($duration == 'Year') ? $plan->price_per_user_yearly : $plan->price_per_user_monthly;
            $user_price = $user_counter * $temp;
        }
        $workspace_price = 0;
        if ($workspace_counter > 0) {
            $temp = ($duration == 'Year') ? $plan->price_per_workspace_yearly : $plan->price_per_workspace_monthly;
            $workspace_price = $workspace_counter * $temp;
        }
        $plan_price = ($duration == 'Year') ? $plan->package_price_yearly : $plan->package_price_monthly;
        $counter = [
            'user_counter' => $user_counter,
            'workspace_counter' => $workspace_counter,
        ];
        $stripe_session = '';
        $orderID = strtoupper(str_replace('.', '', uniqid('', true)));
        if ($plan) {
            /* Check for code usage */
            $plan->discounted_price = false;
            $payment_frequency = $plan->duration;
            if ($request->coupon_code) {
                $plan_price = CheckCoupon($request->coupon_code, $plan_price);
            }
            $price = $plan_price + $user_module_price + $user_price + $workspace_price;
            if ($price <= 0) {
                $assignPlan = DirectAssignPlan($plan->id, $duration, $user_module, $counter, 'STRIPE', $request->coupon_code);
                if ($assignPlan['is_success']) {
                    return redirect()->route('plans.index')->with('success', __('Plan activated Successfully!'));
                } else {
                    return redirect()->route('plans.index')->with('error', __('Something went wrong, Please try again,'));
                }
            }
            try {

                if (
                    $admin_currancy != 'XOF' &&
                    $admin_currancy != 'CDF' &&
                    $admin_currancy != 'USD' &&
                    $admin_currancy != 'KMF' &&
                    $admin_currancy != 'GNF'
                ) {
                    return redirect()->route('plans.index')->with('error', __('Availabe currencies: XOF, CDF, USD, KMF, GNF'));
                }
                $company_settings = getCompanyAllSetting();

                $cinetpay_data =  [
                    "amount" => $price,
                    "currency" => $admin_currancy,
                    "apikey" => $admin_settings['cinetpay_api_key'],
                    "site_id" => $admin_settings['cinetpay_site_id'],
                    "transaction_id" => $orderID,
                    "description" => "Plan purchase",
                    "return_url" => route('plan.cinetpay.return'),
                    "notify_url" => route('plan.cinetpay.notify'),
                    "metadata" => "user001",
                    'customer_name' => isset($company_settings['company_name']) ? $company_settings['company_name'] : '',
                    'customer_surname' => isset($company_settings['company_name']) ? $company_settings['company_name'] : '',
                    'customer_email' => isset($company_settings['company_email']) ? $company_settings['company_email'] : '',
                    'customer_phone_number' => isset($company_settings['company_telephone']) ? $company_settings['company_telephone'] : '',
                    'customer_address' => isset($company_settings['company_address']) ? $company_settings['company_address']  : '',
                    'customer_city' => 'texas',
                    'customer_country' => 'BF',
                    'customer_state' => 'USA',
                    'customer_zip_code' => isset($company_settings['company_zipcode']) ? $company_settings['company_zipcode'] : '',
                ];

                $curl = curl_init();

                curl_setopt_array($curl, array(
                    CURLOPT_URL => 'https://api-checkout.cinetpay.com/v2/payment',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => "",
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 45,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS => json_encode($cinetpay_data),
                    CURLOPT_SSL_VERIFYPEER => 0,
                    CURLOPT_HTTPHEADER => array(
                        "content-type:application/json"
                    ),
                ));
                $response = curl_exec($curl);
                $err = curl_error($curl);
                curl_close($curl);

                //On recupère la réponse de CinetPay
                $response_body = json_decode($response, true);

                if ($response_body['code'] == '201') {
                    $cinetpaySession = [
                        'order_id' => $orderID,
                        'plan_id' => $plan->id,
                        'user_module' => $user_module,
                        'duration' => $duration,
                        'counter' => $counter,
                        'coupon_code' => $request->coupon_code
                    ];

                    $request->session()->put('cinetpaySession', $cinetpaySession);

                    Order::create(
                        [
                            'order_id' => $orderID,
                            'name' => null,
                            'email' => null,
                            'card_number' => null,
                            'card_exp_month' => null,
                            'card_exp_year' => null,
                            'plan_name' => !empty($plan->name) ? $plan->name : 'Basic Package',
                            'plan_id' => $plan->id,
                            'price' => !empty($price) ? $price : 0,
                            'price_currency' => $admin_currancy,
                            'txn_id' => '',
                            'payment_type' => __('STRIPE'),
                            'payment_status' => 'pending',
                            'receipt' => null,
                            'user_id' => $authuser->id,
                        ]
                    );

                    $payment_link = $response_body["data"]["payment_url"]; // Retrieving the payment URL
                    return redirect($payment_link);
                } else {
                    return back()->with('error', $response_body["description"]);
                }
            } catch (\Exception $e) {
                Log::debug($e->getMessage());
                return redirect()->route('plans.index')->with('error', $e->getMessage());
            }
            return view('stripe::plan.request', compact('stripe_session'));
        } else {
            return redirect()->route('plans.index')->with('error', __('Plan is deleted.'));
        }
    }

    public function planCinetPayReturn(Request $request)
    {
        $cinetpaySession = $request->session()->get('cinetpaySession');
        $request->session()->forget('cinetpaySession');

        if (isset($request->transaction_id) || isset($request->token)) {
            $admin_settings = getAdminAllSetting();

            $cinetpay_check = [
                "apikey" => $admin_settings['cinetpay_api_key'],
                "site_id" => $admin_settings['cinetpay_site_id'],
                "transaction_id" => $request->transaction_id
            ];

            $response = $this->getPayStatus($cinetpay_check);

            $response_body = json_decode($response, true);

            if ($response_body['code'] == '00') {


                $Order = Order::where('order_id', $request->order_id)->first();
                $Order->payment_status = 'succeeded';
                $Order->save();

                $user = User::find(Auth::user()->id);
                $plan = Plan::find($request->plan_id);
                $assignPlan = $user->assignPlan($plan->id, $cinetpaySession['duration'], $cinetpaySession['user_module'], $cinetpaySession['counter']);
                if ($request->coupon_code) {
                    UserCoupon($request->coupon_code, $request->order_id);
                }
                $type = 'Subscription';
                event(new CinetPayPaymentStatus($plan, $type, $Order));

                if ($assignPlan['is_success']) {
                    return redirect()->route('plans.index')->with('success', __('Plan activated Successfully!'));
                } else {
                    return redirect()->route('plans.index')->with('error', __($assignPlan['error']));
                }
            } else {

                return redirect()->route('plans.index')->with('error', __('Your Payment has failed!'));
            }
        } else {
            return redirect()->route('plans.index')->with('error', __('Your Payment has failed!'));
        }
    }


    public function planCinetPayNotify(Request $request)
    {
        /* 1- Recovery of parameters posted on the URL by CinetPay
         * https://docs.cinetpay.com/api/1.0-fr/checkout/notification#les-etapes-pour-configurer-lurl-de-notification
         * */
        if (isset($request->cpm_trans_id)) {
            // Using your transaction identifier, check that the order has not yet been processed
            $VerifyStatusCmd = "1"; // status value to retrieve from your database
            if ($VerifyStatusCmd == '00') {
                //The order has already been processed
                // Scarred you script
                die();
            }
            $admin_settings = getAdminAllSetting();

            /* 2- Otherwise, we check the status of the transaction in the event of a payment attempt on CinetPay
            * https://docs.cinetpay.com/api/1.0-fr/checkout/notification#2-verifier-letat-de-la-transaction */
            $cinetpay_check = [
                "apikey" => $admin_settings['cinetpay_api_key'],
                "site_id" => $admin_settings['cinetpay_site_id'],
                "transaction_id" => $request->cpm_trans_id
            ];

            $response = $this->getPayStatus($cinetpay_check); // call query function to retrieve status

            //We get the response from CinetPay
            $response_body = json_decode($response, true);
            if ($response_body['code'] == '00') {
                /* correct, on délivre le service
                 * https://docs.cinetpay.com/api/1.0-fr/checkout/notification#3-delivrer-un-service*/
                echo 'Congratulations, your payment has been successfully completed';
            } else {
                // transaction a échoué
                echo 'Failure, code:' . $response_body['code'] . ' Description' . $response_body['description'] . ' Message: ' . $response_body['message'];
            }
            // Update the transaction in your database
            /*  $order->update(); */
        } else {
            print("cpm_trans_id non found");
        }
    }
    public function getPayStatus($data)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api-checkout.cinetpay.com/v2/payment/check',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 45,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_HTTPHEADER => array(
                "content-type:application/json"
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        if ($err)
            return redirect()->route('plans.index')->with('error', __('Something went wrong!'));

        else
            return ($response);
    }
    public function payment_setting($id = null, $wokspace = Null)
    {
        if (!empty($id) && empty($wokspace)) {
            $company_settings = getCompanyAllSetting($id);
        } elseif (!empty($id) && !empty($wokspace)) {
            $company_settings = getCompanyAllSetting($id, $wokspace);
        } else {
            $company_settings = getCompanyAllSetting();
        }
        $this->currancy = !empty($company_settings['defult_currancy']) ? $company_settings['defult_currancy'] : 'INR';
        $this->cinetpay_is_on = ($company_settings['cinetpay_is_on']) ? $company_settings['cinetpay_is_on'] : 'off';
        $this->cinetpay_api_key = ($company_settings['cinetpay_api_key']) ? $company_settings['cinetpay_api_key'] : '';
        $this->cinetpay_site_id = ($company_settings['cinetpay_site_id']) ? $company_settings['cinetpay_site_id'] : '';
    }
    public function invoicePayWithCinetPay(Request $request)
    {
        if ($request->type == "invoice") {
            $invoice = \App\Models\Invoice::find($request->invoice_id);
            $user_id = $invoice->created_by;
            $wokspace = $invoice->workspace;
        } elseif ($request->type == "retainer") {
            $invoice = \Modules\Retainer\Entities\Retainer::find($request->invoice_id);
            $user_id = $invoice->created_by;
            $wokspace = $invoice->workspace;
        }

        self::payment_setting($user_id, $wokspace);

        if (isset($this->cinetpay_is_on) && $this->cinetpay_is_on == 'on' && !empty($this->cinetpay_api_key) && !empty($this->cinetpay_site_id)) {

            $validator = Validator::make(
                $request->all(),
                [
                    'amount' => 'required|numeric',
                    'invoice_id' => 'required',
                ]
            );
            if ($validator->fails()) {
                return redirect()->back()->with('error', $validator->errors()->first());
            }
            $invoice_id = $request->input('invoice_id');
            if ($request->type == "invoice") {

                $invoice = \App\Models\Invoice::find($invoice_id);
                $invoice_payID = $invoice->invoice_id;
                $invoiceID = $invoice->id;
            } elseif ($request->type == "retainer") {
                $invoice = \Modules\Retainer\Entities\Retainer::find($invoice_id);
                $invoice_payID = $invoice->invoice_id;
                $invoiceID = $invoice->id;
            }
            if ($invoice) {

                /* Check for code usage */
                $price = $request->amount;

                try {

                    if (
                        $this->currancy != 'XOF' &&
                        $this->currancy != 'CDF' &&
                        $this->currancy != 'USD' &&
                        $this->currancy != 'KMF' &&
                        $this->currancy != 'GNF'
                    ) {

                        if ($request->type == 'invoice') {

                            return redirect()->route('pay.invoice', encrypt($invoiceID))->with('error', __('Availabe currencies: XOF, CDF, USD, KMF, GNF.'));

                        }elseif ($request->type == 'retainer') {

                            return redirect()->route('pay.retainer', encrypt($invoiceID))->with('error', __('Availabe currencies: XOF, CDF, USD, KMF, GNF.'));

                        }
                    }
                    $company_settings = getCompanyAllSetting($user_id);
                    $orderID = strtoupper(str_replace('.', '', uniqid('', true)));

                    $cinetpay_data =  [
                        "amount" => $price,
                        "currency" => $this->currancy,
                        "apikey" => $this->cinetpay_api_key,
                        "site_id" => $this->cinetpay_site_id,
                        "transaction_id" => $orderID,
                        "description" => "Plan purchase",
                        "return_url" => route('invoice.cinetpay.return'),
                        "notify_url" => route('invoice.cinetpay.notify'),
                        "metadata" => "user001",
                        'customer_name' => isset($company_settings['company_name']) ? $company_settings['company_name'] : '',
                        'customer_surname' => isset($company_settings['company_name']) ? $company_settings['company_name'] : '',
                        'customer_email' => isset($company_settings['company_email']) ? $company_settings['company_email'] : '',
                        'customer_phone_number' => isset($company_settings['company_telephone']) ? $company_settings['company_telephone'] : '',
                        'customer_address' => isset($company_settings['company_address']) ? $company_settings['company_address']  : '',
                        'customer_city' => 'texas',
                        'customer_country' => 'BF',
                        'customer_state' => 'USA',
                        'customer_zip_code' => isset($company_settings['company_zipcode']) ? $company_settings['company_zipcode'] : '',
                    ];

                    $curl = curl_init();

                    curl_setopt_array($curl, array(
                        CURLOPT_URL => 'https://api-checkout.cinetpay.com/v2/payment',
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => "",
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 45,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => 'POST',
                        CURLOPT_POSTFIELDS => json_encode($cinetpay_data),
                        CURLOPT_SSL_VERIFYPEER => 0,
                        CURLOPT_HTTPHEADER => array(
                            "content-type:application/json"
                        ),
                    ));
                    $response = curl_exec($curl);
                    $err = curl_error($curl);
                    curl_close($curl);

                    //On recupère la réponse de CinetPay
                    $response_body = json_decode($response, true);

                    if ($response_body['code'] == '201') {
                        $cinetpaySession = [
                            'invoice_id' => $invoice_id,
                            'type' => $request->type,
                            'amount' => $price,
                        ];

                        $request->session()->put('cinetpaySession', $cinetpaySession);

                        $payment_link = $response_body["data"]["payment_url"]; // Retrieving the payment URL
                        return redirect($payment_link);
                    } else {
                        return back()->with('error', $response_body["description"]);
                    }
                } catch (\Exception $e) {
                    return redirect()->back()->with('error', $e);
                    \Log::debug($e->getMessage());
                }
            } else {
                if ($request->type == 'invoice') {

                    return redirect()->route('pay.invoice', encrypt($invoiceID))->with('error', __('Invoice is deleted.'));
                } elseif ($request->type == 'retainer') {

                    return redirect()->route('pay.retainer', encrypt($invoiceID))->with('error', __('Retainer is deleted.'));
                }
            }
        } else {
            return redirect()->back()->with('error', __('Please Enter Stripe Details.'));
        }
    }

    public function invoiceCinetPayReturn(Request $request)
    {
        try {

            $cinetpaySession = $request->session()->get('cinetpaySession');
            $request->session()->forget('cinetpaySession');

            if (isset($request->transaction_id) || isset($request->token)) {
                if ($cinetpaySession['type'] == 'invoice') {
                    if (!empty($cinetpaySession['invoice_id'])) {
                        $invoice = \App\Models\Invoice::find($cinetpaySession['invoice_id']);

                        \Log::debug((array) $request->all());

                        $orderID = strtoupper(str_replace('.', '', uniqid('', true)));

                        if ($invoice) {
                            self::payment_setting($invoice->created_by, $invoice->workspace);

                            try {

                                $cinetpay_check = [
                                    "apikey" => $this->cinetpay_api_key,
                                    "site_id" => $this->cinetpay_site_id,
                                    "transaction_id" => $request->transaction_id
                                ];

                                $response = $this->getPayStatus($cinetpay_check);

                                $response_body = json_decode($response, true);

                                if ($response_body['code'] == '00') {
                                    $invoice_payment = new \App\Models\InvoicePayment();
                                    $invoice_payment->invoice_id = $cinetpaySession['invoice_id'];
                                    $invoice_payment->date = date('Y-m-d');
                                    $invoice_payment->amount = isset($cinetpaySession['amount']) ? $cinetpaySession['amount'] : 0;
                                    $invoice_payment->account_id = 0;
                                    $invoice_payment->payment_method = 0;
                                    $invoice_payment->order_id = $orderID;
                                    $invoice_payment->currency = isset($this->currancy) ? $this->currancy : 'INR';
                                    $invoice_payment->payment_type = __('CinetPay');
                                    $invoice_payment->save();

                                    $due = $invoice->getDue();
                                    if ($due <= 0) {
                                        $invoice->status = 4;
                                        $invoice->save();
                                    } else {
                                        $invoice->status = 3;
                                        $invoice->save();
                                    }
                                    if (module_is_active('Account')) {
                                        //for customer balance update
                                        \Modules\Account\Entities\AccountUtility::updateUserBalance('customer', $invoice->customer_id, $invoice_payment->amount, 'debit');
                                    }

                                    event(new CinetPayPaymentStatus($invoice, $cinetpaySession['type'], $invoice_payment));

                                    return redirect()->route('pay.invoice', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id))->with('success', __('Payment added Successfully'));
                                } else {
                                    return redirect()->route('pay.invoice', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id))->with('error', __('Transaction has been failed!'));
                                }
                            } catch (\Exception $e) {

                                return redirect()->route('pay.invoice', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id))->with('error', __('Transaction has been failed!'));
                            }
                        } else {


                            return redirect()->route('pay.invoice', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id))->with('error', __('Invoice not found.'));
                        }
                    } else {

                        return redirect()->route('pay.invoice', \Illuminate\Support\Facades\Crypt::encrypt($cinetpaySession['invoice_id']))->with('error', __('Invoice not found.'));
                    }
                }elseif ($cinetpaySession['type'] == 'retainer') {
                    if (!empty($cinetpaySession['invoice_id'])) {

                        $invoice = \Modules\Retainer\Entities\Retainer::find($cinetpaySession['invoice_id']);

                        \Log::debug((array) $request->all());

                        $orderID = strtoupper(str_replace('.', '', uniqid('', true)));
                        if ($invoice) {
                            try {
                                if ($request->return_type == 'success') {
                                    $retainer_payment = new \Modules\Retainer\Entities\RetainerPayment();
                                    $retainer_payment->invoice_id = $cinetpaySession['invoice_id'];
                                    $retainer_payment->date = date('Y-m-d');
                                    $retainer_payment->amount = isset($cinetpaySession['amount']) ? $cinetpaySession['amount'] : 0;
                                    $retainer_payment->account_id = 0;
                                    $retainer_payment->payment_method = 0;
                                    $retainer_payment->order_id = $orderID;
                                    $retainer_payment->currency =isset($this->currancy) ? $this->currancy : 'INR';
                                    $retainer_payment->payment_type = __('CinetPay');
                                    $retainer_payment->save();

                                    $due = $invoice->getDue();
                                    if ($due <= 0) {
                                        $invoice->status = 3;

                                        $invoice->save();
                                    } else {
                                        $invoice->status = 2;
                                        $invoice->save();
                                    }
                                    //for customer balance update
                                    \Modules\Retainer\Entities\RetainerUtility::updateUserBalance('customer', $invoice->customer_id, $retainer_payment->amount, 'debit');

                                    event(new CinetPayPaymentStatus($invoice, $cinetpaySession['type'], $retainer_payment));

                                    return redirect()->route('pay.retainer', \Illuminate\Support\Facades\Crypt::encrypt($cinetpaySession['invoice_id']))->with('success', __('Payment added Successfully'));
                                } else {

                                    return redirect()->route('pay.retainer', \Illuminate\Support\Facades\Crypt::encrypt($cinetpaySession['invoice_id']))->with('error', __('Transaction has been failed!'));
                                }
                            } catch (\Exception $e) {

                                return redirect()->route('pay.retainer', \Illuminate\Support\Facades\Crypt::encrypt($cinetpaySession['invoice_id']))->with('error', __('Transaction has been failed!'));
                            }
                        } else {
                            return redirect()->route('pay.retainer', \Illuminate\Support\Facades\Crypt::encrypt($cinetpaySession['invoice_id']))->with('error', __('Retainer not found.'));
                        }
                    } else {
                        return redirect()->route('pay.retainer', \Illuminate\Support\Facades\Crypt::encrypt($cinetpaySession['invoice_id']))->with('error', __('Retainer not found.'));
                    }
                }
                 else {
                    return redirect()->back()->with('error', __('Oops something went wrong.'));
                }
            } else {

                return redirect()->back()->with('error', __('Transaction has been failed.'));
            }
        } catch (\Exception $exception) {

            return redirect()->back()->with('error', $exception->getMessage());
        }
    }



}
