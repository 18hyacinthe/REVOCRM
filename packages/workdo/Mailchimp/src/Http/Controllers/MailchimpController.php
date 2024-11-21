<?php

namespace Workdo\Mailchimp\Http\Controllers;

use App\Models\Setting;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Rawilk\Settings\Support\Context;

class MailchimpController extends Controller
{
    public function setting(Request $request)
    {
        $user = Auth::user();

        if (Auth::user()->isAbleTo('mailchimp manage')) {
            $getActiveWorkSpace = getActiveWorkSpace();
            $creatorId = creatorId();

            $mailchimp_is = $request->has('mailchimp_is') ? 'on' : 'off';
            $post = $request->all();
            
            $post['mailchimp_is'] = $mailchimp_is;
            unset($post['_token']);

            foreach ($post as $key => $value) {
                $data = [
                    'key' => $key,
                    'workspace' => $getActiveWorkSpace,
                    'created_by' => $creatorId,
                ];
                if (is_array($value)) {
                    $value = json_encode($value);
                }
                Setting::updateOrInsert($data, ['value' => $value]);
            }

            $mailchimp_module = $request->mailchimp;
            if (!is_null($mailchimp_module) && (is_array($mailchimp_module) || is_object($mailchimp_module))) {
                foreach ($mailchimp_module as $key => $value) {
                    $mailchimp =  \Workdo\Mailchimp\Entities\Mailchimp::where('action', $key)->first();
                    $notifi = !empty($value['notification']) ? $value['notification'] : 0;
                    $list_id = !empty($value['list_id']) ? $value['list_id'] : '';

                    $users = \Workdo\Mailchimp\Entities\MailchimpModule::updateOrCreate(['mailchimp_id' => $mailchimp->id, 'created_by' => $user->id, 'workspace_id' => getActiveWorkSpace()], ['list_id' => $list_id, 'status' => $notifi]);
                }
            }

            if ($request->has('mailchimp')) {
                foreach ($request->mailchimp as $key => $notification) {
                    $data = [
                        'key' => $key,
                        'workspace' => $getActiveWorkSpace,
                        'created_by' => $creatorId,
                    ];
                    Setting::updateOrInsert($data, ['value' => json_encode($notification)]);
                }
            }


            $mailchimp =  \Workdo\Mailchimp\Entities\MailchimpUtility::mailchimp_api_call();

            // Settings Cache forget
            comapnySettingCacheForget();

            try {
                $mailchimp_msg = $mailchimp['mailchimp']->ping->get();
                return redirect()->back()->with('success', 'Mailchimp Setting add successfully');
            } catch (\Exception $e) {
                return redirect()->back()->with('mailchimp_error', 'API key is invalid please enter correct api key.');
            }

            return redirect()->back()->with('success', 'Mailchimp setting save sucessfully.');
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
}
