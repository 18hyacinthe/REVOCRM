<?php

namespace Workdo\CMMS\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Workdo\CMMS\Entities\Location;
use Illuminate\Support\Facades\Auth;
use Workdo\CMMS\Entities\Component;
use Workdo\CMMS\Entities\Workorder;
use Workdo\CMMS\Entities\WosInvoice;
use Workdo\CMMS\Entities\WosComment;
use Workdo\CMMS\Entities\WorkOrderImage;
use Workdo\CMMS\Entities\WosLogTime;
use Workdo\CMMS\Entities\Part;
use Workdo\CMMS\Entities\CmmsPos;
use App\Models\User;
use App\Models\EmailTemplate;
use DB;
use Workdo\CMMS\Events\CreateWorkorder;
use Workdo\CMMS\Events\DestroyWorkorder;
use Workdo\CMMS\Events\UpdateWorkorder;
use Workdo\ProductService\Entities\ProductService;
use Workdo\CMMS\DataTables\WorkOrderDataTable;
use Workdo\CMMS\DataTables\CompleteWorkOrderTable;


class WorkorderController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(WorkOrderDataTable $dataTable)
    {
        if (Auth::user()->isAbleTo('workorder manage')) {
        $currentLocation = Location::userCurrentLocation();

            $locations = Location::where('workspace', getActiveWorkSpace())->where('created_by', creatorId())->get()->pluck('name', 'id');
            return $dataTable->render('cmms::workorder.index' , compact('locations' , 'currentLocation'));

        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create(Request $request)
    {
        if (Auth::user()->isAbleTo('workorder create')) {
            $currentLocation = Location::userCurrentLocation();
            $components_id = $request->components_id;
            $Components = Component::where(['company_id' => creatorId(), 'location_id' => $currentLocation, 'is_active' => 1])->get()->pluck('name', 'id');
            $user = User::where('created_by', creatorId())->where('workspace_id', getActiveWorkSpace())->get()->pluck('name', 'id');
            $locations = Location::where('workspace', getActiveWorkSpace())->where('created_by', creatorId())->get()->pluck('name', 'id');;

            return view('cmms::workorder.create', compact('Components', 'user', 'currentLocation', 'locations', 'components_id'));
        } else {
            return response()->json(['error' => __('Permission Denied.')], 401);
        }
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        if (\Auth::user()->isAbleTo('workorder create')) {

            $validator = \Validator::make(
                $request->all(),
                [
                    'date' => 'required|date|after_or_equal:' . date('Y-m-d'),
                    'user' => 'required|array|min:1',
                    'user.*' => 'exists:users,id',
                ]
            );

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }
            $objUser   = Auth::user();

            $currentlocation = Location::userCurrentLocation();

            if ($currentlocation == 0) {
                return redirect()->back()->with('error', __('Current location is not available.'));
            }
            $workorder = Workorder::create([
                'wo_id'         => time(),
                'components_id' => $request->components,
                'wo_name'       => $request->wo_name,
                'instructions'  => $request->instructions,
                'tags'          => $request->tags,
                'priority'      => $request->priority,
                'date'          => $request->date,
                'time'          => $request->time,
                'sand_to'       => !empty($request->user) ? implode(',', $request->user) : $objUser->id,
                'work_status'   => 'Open',
                'location_id'   => $request->location,
                'created_by'    => $objUser->id,
                'company_id'    => creatorId(),
                'workspace'     => getActiveWorkSpace(),
            ]);

            event(new CreateWorkorder($request, $workorder));

            if ($workorder) {
                if (!empty(company_setting('Work Order Assigned')) && company_setting('Work Order Assigned')  == true) {
                    $User        = User::where('id', $request->user)->where('workspace_id', '=',  getActiveWorkSpace())->first();
                    $components = Component::find($request->components);

                    $uArr = [
                        'work_order_id' => $workorder->wo_id,
                        'components' => $components->name,
                        'priority' => $workorder->priority,
                        'work_order_due_date' => $workorder->date,
                    ];
                    try {
                        if ($User) {
                            $resp = EmailTemplate::sendEmailTemplate('Work Order Assigned', [$User->email], $uArr);
                        }
                    } catch (\Exception $e) {
                        $resp['error'] = $e->getMessage();
                    }

                    return redirect()->back()->with('success', __('The work order has been created successfully') . ((!empty($resp) && $resp['is_success'] == false && !empty($resp['error'])) ? '<br> <span class="text-danger">' . $resp['error'] . '</span>' : ''));
                }

                return redirect()->back()->with('success', __('The work order has been created successfully'));
            } else {
                return redirect()->back()->with('error', __('Something went wrong.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission Denied'));
        }
    }



    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        if (\Auth::user()->isAbleTo('workorder manage')) {
            $Workorder = WorkOrder::where(['id' => $id])->first();

            if (!is_null($Workorder)) {

                $ComponentsField = DB::table('components_field_values')->leftJoin('components_fields', 'components_field_values.field_id', '=', 'components_fields.id')->where(['record_id' => $id])->get();


                $parts = DB::table('workorders')->leftJoin('product_services', function ($join) {
                    $join->whereRaw(DB::raw("find_in_set(product_services.id,workorders.parts_id)"));
                })->where('product_services.id', '!=', null)->where('workorders.id', $Workorder->id)->get();

                $Workorder_file = WorkOrderImage::where(['wo_id' => $id])->get();

                $woslogtime = DB::table('wos_log_times')
                    ->join('users', 'wos_log_times.user_id', '=', 'users.id')
                    ->select('wos_log_times.*', 'users.*', 'wos_log_times.id as wos_lt')
                    ->where(['wos_log_times.wo_id' => $id])
                    ->get();

                $wo_pos = DB::table('cmms_pos')
                    ->join('users', 'cmms_pos.user_id', '=', 'users.id')
                    ->join('suppliers', 'cmms_pos.supplier_id', '=', 'suppliers.id')
                    ->select(DB::raw('cmms_pos.*, users.name as user_name, suppliers.name as supplier_name'))
                    ->where('cmms_pos.wo_id', $id)
                    ->get();

                $wosinvoice =  WosInvoice::where(['wo_id' => $id])->get();

                $woscomment =  WosComment::where(['wo_id' => $id])->get();

                $components_data =  Component::find($Workorder->components_id);

                $sanddata =  User::whereIn('id', explode(',', $Workorder->sand_to))->get()->pluck('name');
                $Sand_data = [];
                if (count($sanddata) > 0) {
                    foreach ($sanddata as $datasand) {
                        $Sand_data[] = $datasand;
                    }
                }

                $Workorder_tag = explode(',', $Workorder->tags);

                $chartData = $this->getChartData(['duration' => 'year', 'workorder_id' => $id]);

                $hours = DB::table("wos_log_times")->where('wo_id', $id)->sum('hours');
                $minutes = DB::table("wos_log_times")->where('wo_id', $id)->sum('minute');
                $min_hours = number_format($minutes / 60);


                if ($woslogtime) {
                    $total_spend = (int)$hours + (int)$min_hours;
                } else {
                    $total_spend = 0;
                }

                $arrPartsper = [];
                $arrPartsLabel = ['Not Purchased ', 'Purchased '];
                $total_parts = ProductService::where('type' , 'parts')->where('created_by', creatorId())->where('workspace_id', getActiveWorkSpace())->count();
                $WorkorderParts = CmmsPos::where('location_id', Auth::user()->location_id)->where('wo_id', $id)->count();

                if ($total_parts == 0) {
                    $tp = 0.0;
                    $purchase = 0;
                } else {
                    $purchase = round($WorkorderParts * 100 / $total_parts, 2);
                }

                $arrPartsper[0] = 100 - $purchase;
                $arrPartsper[1] = $purchase;

                return view('cmms::workorder.view', compact('Workorder',  'WorkorderParts', 'wo_pos', 'woscomment', 'Workorder_file', 'ComponentsField', 'parts',  'chartData', 'Workorder_tag', 'woslogtime', 'wosinvoice', 'components_data', 'Sand_data',  'arrPartsper', 'arrPartsLabel'));
            } else {
                return redirect()->back()->with('error', __('Permission Denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        if (Auth::user()->isAbleTo('workorder edit')) {
            $currentLocation = Location::userCurrentLocation();
            $location = Location::where('created_by', creatorId())->where('workspace', getActiveWorkSpace())->get()->pluck('name', 'id');

            $Component = Component::where(['company_id' => creatorId(), 'location_id' => $currentLocation, 'is_active' => 1])->get()->pluck('name', 'id');
            $user = User::where(['created_by' => creatorId(), 'workspace_id' => getActiveWorkSpace()])->get()->pluck('name', 'id');
            $workorder = WorkOrder::where('workspace', getActiveWorkSpace())->where('id', $id)->first();
            return view('cmms::workorder.edit', compact('currentLocation', 'location', 'workorder', 'Component', 'user'));
        } else {
            return response()->json(['error' => __('Permission Denied.')], 401);
        }
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        $objUser = Auth::user();
        if (\Auth::user()->isAbleTo('workorder edit')) {
            $currentLocation = Location::userCurrentLocation();

            if ($currentLocation == 0) {
                return redirect()->back()->with('error', __('Current location is not available.'));
            }
            $SandTo = WorkOrder::where(['id' => $id])->first();


            $workorder['components_id']    = $request->components_id;
            $workorder['wo_name']      = $request->wo_name;
            $workorder['instructions'] = $request->instructions;
            $workorder['tags']         = $request->tags;
            $workorder['priority']     = $request->priority;
            $workorder['date']         = $request->date;
            $workorder['time']         = $request->time;
            $workorder['sand_to']      = !empty($request->user) ? implode(",", $request->user) : '';
            $workorder['location_id']  = $request->location;
            $workorder['created_by']   = $objUser->id;
            $workorder['company_id']   = creatorId();
            $workorder['workspace']   = getActiveWorkSpace();


            $workorder = WorkOrder::where('id', $id)->update($workorder);

            event(new UpdateWorkorder($request, $workorder));

            if ($workorder) {
                return redirect()->back()->with('success', __('The Work order details are updated successfully'));
            } else {
                return redirect()->back()->with('error', __('Something went wrong.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        if (\Auth::user()->isAbleTo('workorder delete')) {
            $workorder = WorkOrder::where('id', $id)->where('workspace', getActiveWorkSpace())->first();

            if ($workorder) {
                $workorder->delete();

                event(new DestroyWorkorder($workorder));
            }
            return redirect()->back()->with('success', __('The work order has been deleted'));
        } else {
            return redirect()->back()->with('error', __("Permission Denied"));
        }
    }

    public function getChartData($arrParam)
    {
        //work order detail page in curve chart for recent order
        $arrDuration = [];
        $workorder_id = $arrParam['workorder_id'];
        if ($arrParam['duration']) {
            if ($arrParam['duration'] == 'year') {
                for ($i = 0; $i < 12; $i++) {
                    $arrDuration[] = date('F', strtotime("+$i Months"));
                }
            }
        }
        $arrTask          = [];
        $arrTask['label'] = [];
        $arrTask['data']  = [];
        $final_data = 0;
        foreach ($arrDuration as $date => $label) {
            $year = date('Y');

            $data = WosLogTime::select(\DB::raw('sum(hours)+sum(minute/60) as total_hours'))->where('wo_id', $workorder_id)->whereMonth('created_at', date('m', strtotime($label)))->whereYear('created_at', $year)->first();
            if ($data->total_hours != null) {
                $final_data = number_format($data->total_hours, 0);
            } else {
                $final_data = 0;
            }
            $arrTask['label'][] = $label;
            $arrTask['data'][]  = $final_data;
        }
        return $arrTask;
    }

    public function fileUpload($id, Request $request)
    {
        $objUser = Auth::user();
        $currentlocation = Location::userCurrentLocation(); {
            $file_name = $request->file->getClientOriginalName();
            $file_path = $request->lead_id . "_" . md5(time()) . "_" . $request->file->getClientOriginalName();
            $dir = 'workorder_files/';

            $path = upload_file($request, 'file', $file_path, $dir, []);
            if ($path['flag'] == 1) {
                $file = $path['url'];
            } else {
                return redirect()->back()->with('error', __($path['msg']));
            }

            $file = WorkOrderImage::create(
                [
                    'wo_id'       => $id,
                    'image'       => $file_path,
                    'location_id' => $currentlocation,
                    'created_by'  => $objUser->id,
                    'company_id'  => creatorId(),
                    'workspace'   => getActiveWorkSpace(),
                ]
            );
            $return               = [];
            $return['is_success'] = true;
            $return['download']   = route(
                'workorder.file.download',
                [$file->id]
            );

            $return['delete']     = route(
                'workorder.file.delete',
                [$file->id]
            );


            $return               = [];
            $return['is_success'] = true;
            $return['status'] = 1;
            $return['success_msg'] = __('Attachment Created Successfully') . ((isset($result) && $result != 1) ? '<br> <span class="text-danger">' . $result . '</span>' : '');
        }
        return response()->json($return);
    }


    public function fileDownload($id)
    {
        $file = WorkOrderImage::find($id);
        if ($file) {
            $file_path = base_path('uploads/workorder_files/'.$file->image);
            $filename  = $file->image;
            return \Response::download(
                $file_path,
                $filename,
                [
                    'Content-Length: ' . filesize($file_path),
                ]
            );
        } else {
            return redirect()->back()->with('error', __('File is not exist.'));
        }
    }



    public function fileDelete($id)
    {
        $file = WorkOrderImage::find($id);
        if ($file) {
            $file_path = 'workorder_files/' . $file->image;
            $file->delete();

            return response()->json(['is_success' => true], 200);
        } else {
            return response()->json(
                [
                    'is_success' => false,
                    'error' => __('File is not exist.'),
                ],
                200
            );
        }
    }

    public function taskcomplete(Request $request)
    {
        $task_id = $request->task_id;
        return view('cmms::workorder.taskcomplete', compact('task_id'));
    }

    public function updatetaskcomplete(Request $request)
    {
        // complete task
        $task_id = $request->task_id;

        $woscomment['hours']        = $request->hours;
        $woscomment['minute']       = $request->minute;
        $woscomment['status']       = 2;
        $woscomment['work_status']  = null;
        $woscomments = WorkOrder::where('id', $task_id)->update($woscomment);

        if (!empty($woscomments)) {
            return redirect()->back()->with(['success' => __('Task Complete Successfully.'), 'tab-status' => 'comment']);
        } else {
            return redirect()->back()->with(['error' => __('Something went wrong.'), 'tab-status' => 'comment']);
        }
    }

    public function taskreopen($id)
    {
        //reopen task
        $woscomment['hours']        = null;
        $woscomment['minute']       = null;
        $woscomment['status']       = 1;
        $woscomment['work_status']  = 'Open';
        $woscomments = WorkOrder::where('id', $id)->update($woscomment);

        if (!empty($woscomments)) {
            return redirect()->back()->with(['success' => __('Task Reopen Successfully.'), 'tab-status' => 'comment']);
        } else {
            return redirect()->back()->with(['error' => __('Something went wrong.'), 'tab-status' => 'comment']);
        }
    }

    public function workstatus(Request $request)
    {

        $workorder['work_status']  = $request->work_status;
        $workorder = WorkOrder::where('id', $request->wos_id)->update($workorder);
    }

    public function completetask(CompleteWorkOrderTable $dataTable)
    {
        $currentLocation = Location::userCurrentLocation();
        $locations = Location::where('workspace', getActiveWorkSpace())->where('created_by', creatorId())->get()->pluck('name', 'id');

        return $dataTable->render('cmms::workorder.index' , compact('locations' , 'currentLocation'));


    }

    public function wosimport()
    {
        if (Auth::user()->isAbleTo('workorder import')) {
            return view('cmms::workorder.import');
        } else {
            return redirect()->back()->with('error', __('permission denied'));
        }
    }


    public function wosimportCreate(Request $request)
    {
        if (Auth::user()->isAbleTo('workorder import')) {
            session_start();

            $error = '';

            $html = '';

            if ($request->file->getClientOriginalName() != '') {
                $file_array = explode(".", $request->file->getClientOriginalName());

                $extension = end($file_array);
                if ($extension == 'csv') {
                    $file_data = fopen($request->file->getRealPath(), 'r');

                    $file_header = fgetcsv($file_data);
                    $html .= '<table class="table table-bordered"><tr>';

                    for ($count = 0; $count < count($file_header); $count++) {
                        $html .= '
                                <th>
                                    <select name="set_column_data" class="form-control set_column_data" data-column_number="' . $count . '">
                                    <option value="">Set Count Data</option>
                                    <option value="wo_id">wo_id</option>
                                    <option value="wo_name">WorkOrder_Name</option>
                                    <option value="priority">Priority</option>
                                    <option value="date">Date</option>
                                    <option value="time">Time</option>
                                    <option value="instructions">Instructions</option>
                                    <option value="work_status">work_status</option>
                                    <option value="tags">Tags</option>
                                    </select>
                                </th>
                                ';
                    }
                    $html .= '</tr>';
                    $limit = 0;
                    while (($row = fgetcsv($file_data)) !== false) {
                        $limit++;

                        $html .= '<tr>';

                        for ($count = 0; $count < count($row); $count++) {
                            $html .= '<td>' . $row[$count] . '</td>';
                        }

                        $html .= '</tr>';

                        $temp_data[] = $row;
                    }
                    $_SESSION['file_data'] = $temp_data;
                } else {
                    $error = 'Only <b>.csv</b> file allowed';
                }
            } else {

                $error = 'Please Select CSV File';
            }
            $output = array(
                'error' => $error,
                'output' => $html,
            );

            return json_encode($output);
        } else {
            return redirect()->back()->with('error', 'permission Denied');
        }
    }

    public function fileImportModal()
    {
        if (Auth::user()->isAbleTo('workorder import')) {
            return view('cmms::workorder.import_modal');
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function workorderImportdata(Request $request)
    {
        if (Auth::user()->isAbleTo('workorder import')) {
            session_start();
            $html = '<h3 class="text-danger text-center">Below data is not inserted</h3></br>';
            $flag = 0;
            $html .= '<table class="table table-bordered"><tr>';
            $file_data = $_SESSION['file_data'];
            $location = Location::userCurrentLocation();
            unset($_SESSION['file_data']);

            $user = \Auth::user();
            foreach ($file_data as $row) {
                $workorder = Workorder::where('created_by', creatorId())->where('workspace', getActiveWorkSpace())->where('location_id', $location)->get();

                try {

                    Workorder::create([
                        'wo_id' => $row[$request->wo_id],
                        'created_by' => $user->id,
                        'wo_name' => $row[$request->wo_name],
                        'priority' => $row[$request->priority],
                        'date' => $row[$request->date],
                        'time' => $row[$request->time],
                        'instructions' => $row[$request->instructions],
                        'work_status' => $row[$request->work_status],
                        'tags' => $row[$request->tags],
                        'location_id' => $location,
                        'company_id' => creatorId(),
                        'workspace' => getActiveWorkSpace(),
                    ]);
                } catch (\Exception $e) {
                    $flag = 1;
                    $html .= '<tr>';

                    $html .= '<td>' . $row[$request->wo_id] . '</td>';
                    $html .= '<td>' . $row[$request->wo_name] . '</td>';
                    $html .= '<td>' . $row[$request->priority] . '</td>';
                    $html .= '<td>' . $row[$request->date] . '</td>';
                    $html .= '<td>' . $row[$request->time] . '</td>';
                    $html .= '<td>' . $row[$request->instructions] . '</td>';
                    $html .= '<td>' . $row[$request->work_status] . '</td>';
                    $html .= '<td>' . $row[$request->tags] . '</td>';

                    $html .= '</tr>';
                }
            }

            $html .= '
                            </table>
                            <br />
                            ';
            if ($flag == 1) {

                return response()->json([
                    'html' => true,
                    'response' => $html,
                ]);
            } else {
                return response()->json([
                    'html' => false,
                    'response' => 'Data Imported Successfully',
                ]);
            }
        } else {
            return redirect()->back()->with('error', 'permission Denied');
        }
    }

    public function getcomponent(Request $request)
    {
        if ($request->location_id == 0) {
            $component = \Workdo\CMMS\Entities\Component::get()->pluck('name', 'id')->toArray();
        } else {
            $component  = \Workdo\CMMS\Entities\Component::where('location_id', $request->location_id)->get()->pluck('name', 'id');
        }

        return response()->json($component);
    }

    public function componentsedit($id)
    {
        $currentlocation = Location::userCurrentLocation();

        $component = Component::where(['company_id' => creatorId(), 'location_id' => $currentlocation, 'is_active' => 1])->get()->pluck('name', 'id');
        return view('cmms::workorder.componentedit', compact('component', 'id'));
    }

    public function componentsupdate(Request $request)
    {
        $workorder['components_id']   = $request->component_id;
        $workorder = WorkOrder::where('id', $request->wo_id)->update($workorder);

        if ($workorder) {
            return redirect()->back()->with(['success' => __('Component update successfully.'), 'tab-status' => 'asset']);
        } else {
            return redirect()->back()->with(['error', __('Something went wrong.'), 'tab-status' => 'asset']);
        }
    }
}
