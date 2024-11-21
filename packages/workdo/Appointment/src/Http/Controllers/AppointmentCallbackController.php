<?php

namespace Workdo\Appointment\Http\Controllers;

use App\Models\EmailTemplate;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Workdo\Appointment\DataTables\AppointmentCallbackDataTable;
use Workdo\Appointment\Entities\AppointmentCallback;

class AppointmentCallbackController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(AppointmentCallbackDataTable $dataTable)
    {
        if (Auth::user()->isAbleTo('appointmentcallback manage')) {
            
            return $dataTable->render('appointment::appointmentcallback.index');
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
        return view('appointment::index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return redirect()->back();
        return view('appointment::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        return redirect()->back();
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return redirect()->back();
        return view('appointment::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return redirect()->back();
        return view('appointment::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        if (Auth::user()->isAbleTo('appointmentcallback delete')) {
            try {
                $id = Crypt::decrypt($id);
            } catch (\Throwable $th) {
                return redirect()->back()->with('error', __('Permission Denied.'));
            }

            $callbacks = AppointmentCallback::find($id);
            if ($callbacks->created_by == creatorId() && $callbacks->workspace == getActiveWorkSpace()) {
                $callbacks->delete();
                return redirect()->route('appointment-callback.index')->with('success', __('The appointment callback has been deleted'));
            } else {
                return redirect()->back()->with('error', __('Permission Denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function callbackaction($id)
    {
        try {
            $id = Crypt::decrypt($id);
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
        $callbacks = AppointmentCallback::find($id);
        return view('appointment::appointmentcallback.action', compact('callbacks'));
    }

    public function callbackchangeaction(Request $request)
    {
        if (Auth::user()->isAbleTo('appointmentcallback manage')) {
            $callbacks = AppointmentCallback::find($request->callback_id);
            $company_settings = getCompanyAllSetting();
            if ($request->status == 'Approved') {
                $callbacks->user_id = $callbacks->schedule->user_id;
                $callbacks->status = $request->status;
                $callbacks->save();
            } else {
                $callbacks->status = $request->status;
                $callbacks->save();
            }

            if ($request->status == 'Approved' && (!empty($company_settings['Appointment Status']) && $company_settings['Appointment Status']  == true)) {
                $User     = AppointmentCallback::where('id', $callbacks->id)
                    ->where('workspace', '=',  getActiveWorkSpace())->first();
                $uArr = [
                    'appointment_email' => $User->schedule->email,
                    'appointment_status_name' => $User->schedule->name,
                    'appointment_status' => $request->status,
                    'appointment_join_url' => $callbacks->join_url,
                ];
                try {
                    $resp = EmailTemplate::sendEmailTemplate('Appointment Status', [$User->schedule->email], $uArr);
                } catch (\Exception $e) {
                    $resp['error'] = $e->getMessage();
                }
                return redirect()->route('appointment-callback.index')->with('success', __('The status has been changed successfully.') . ((!empty($resp) && $resp['is_success'] == false && !empty($resp['error'])) ? '<br> <span class="text-danger">' . $resp['error'] . '</span>' : ''));
            } else {
                return redirect()->back()->with('success', __('The status has been changed successfully.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }
}
