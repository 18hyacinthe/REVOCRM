<?php

namespace Workdo\VideoHub\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Workdo\Lead\Entities\Deal;
use Workdo\Lead\Entities\Lead;
use Workdo\LegalCaseManagement\Entities\Cases;
use Workdo\MovieShowBookingSystem\Entities\MovieCast;
use Workdo\ProductService\Entities\ProductService;
use Workdo\PropertyManagement\Entities\Property;
use Workdo\SalesAgent\Entities\Program;
use Workdo\Taskly\Entities\Project;
use Workdo\VideoHub\DataTables\VideoHubDataTable;
use Workdo\VideoHub\Entities\VideoHubComment;
use Workdo\VideoHub\Entities\VideoHubModule;
use Workdo\VideoHub\Entities\VideoHubVideo;
use Workdo\VideoHub\Events\CreateVideoHubComment;
use Workdo\VideoHub\Events\CreateVideoHubVideo;
use Workdo\VideoHub\Events\DestroyVideoHubVideo;
use Workdo\VideoHub\Events\UpdateVideoHubVideo;

class VideoHubController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */

    public function index(Request $request)
    {
        if (module_is_active('VideoHub')) {
            if (Auth::user()->isAbleTo('videohub manage')) {

                $creatorId          = creatorId();
                $getActiveWorkSpace = getActiveWorkSpace();
                $active_modules     = ActivatedModule();
                $filter_module      = $request->filter;
                if ($request->filter == 'Items') {
                    $filter_module = 'Product Service';
                } elseif ($request->filter == 'Insurance') {
                    $filter_module = 'Insurance Management';
                } elseif ($request->filter == 'Property Manage') {
                    $filter_module = 'Property Management';
                } elseif ($request->filter == 'Rental') {
                    $filter_module = 'Rental Management';
                } elseif ($request->filter == 'Business Mapping') {
                    $filter_module = 'Business Process Mapping';
                }

                $videos = VideoHubVideo::where('created_by', $creatorId)
                            ->where('workspace', $getActiveWorkSpace)
                            ->withCount('comments')
                            ->orderBy('id', 'desc')
                            ->get();

                $modules = VideoHubModule::select('video_hub_modules.module', 'add_ons.name as module_name')
                            ->join('add_ons', 'video_hub_modules.module', '=', 'add_ons.name')
                            ->groupBy('video_hub_modules.module', 'add_ons.name')
                            ->get()
                            ->pluck('module', 'module')
                            ->toArray();

                if (!empty($filter_module)) {
                    $videos = VideoHubVideo::where('created_by', $creatorId)
                                ->where('workspace', $getActiveWorkSpace)
                                ->withCount('comments')
                                ->where('module', '=', $filter_module)
                                ->orderBy('id', 'desc')
                                ->get();
                }
                if (!empty($request->sub_module)) {
                    $videos = VideoHubVideo::where('created_by', $creatorId)
                                ->where('workspace', $getActiveWorkSpace)
                                ->withCount('comments')
                                ->where('module', '=', $filter_module)
                                ->where('sub_module_id', '=', $request->sub_module)
                                ->orderBy('id', 'desc')
                                ->get();
                }
                if (!empty($request->item)) {
                    if ($filter_module == 'Project' || $filter_module == 'Property Management' || $filter_module == 'Sales Agent'||$filter_module == 'Legal Case Management'||$filter_module == 'Movie Show Booking System') {
                        $videos = VideoHubVideo::where('created_by', $creatorId)
                                    ->where('workspace', $getActiveWorkSpace)
                                    ->withCount('comments')
                                    ->where('module', '=', $filter_module)
                                    ->where('item_id', '=', $request->item)
                                    ->orderBy('id', 'desc')
                                    ->get();
                    } else {
                        $videos = VideoHubVideo::where('created_by', $creatorId)
                                    ->where('workspace', $getActiveWorkSpace)
                                    ->withCount('comments')
                                    ->where('module', '=', $filter_module)
                                    ->where('sub_module_id', '=', $request->sub_module)
                                    ->where('item_id', '=', $request->item)
                                    ->orderBy('id', 'desc')
                                    ->get();
                    }
                }
                return view('video-hub::videos.index', compact('videos','modules','active_modules'));
            } else {
                return redirect()->back()->with('error', __('Permission Denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        if (Auth::user()->isAbleTo('video create')) {
            $active_modules = ActivatedModule();
            $modules = VideoHubModule::select('video_hub_modules.module', 'add_ons.name as module_name')
                        ->join('add_ons', 'video_hub_modules.module', '=', 'add_ons.name')
                        ->groupBy('video_hub_modules.module', 'add_ons.name')
                        ->get()
                        ->pluck('module', 'module')
                        ->toArray();
            $mp4_msg = null;
            $admin_setting = getAdminAllSetting();
            $allowed_extensions = explode(',', isset($admin_setting['local_storage_validation']) ? $admin_setting['local_storage_validation'] : '');

            if (in_array("mp4", $allowed_extensions)) {
                $mp4_msg = '';
            } else {
                $mp4_msg = __('You can`t upload mp4 video because superadmin has not allowed it in storage settings.');
            }

            return view('video-hub::videos.create', compact('modules', 'mp4_msg','active_modules'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        if (Auth::user()->isAbleTo('video create')) {

            $creatorId = creatorId();
            $getActiveWorkSpace = getActiveWorkSpace();
            if ($request->video_type) {
                if ($request->video_type == 'video_file') {
                    $validator = \Validator::make(
                        $request->all(),
                        [
                            'title'     => 'required|string|max:255',
                            'module'    => 'required',
                            'video'     => 'required | mimes:mp4,ogx,oga,ogv,ogg,webm',
                        ]
                    );
                }
                if ($request->video_type == 'video_url') {
                    $validator = \Validator::make(
                        $request->all(),
                        [
                            'title'     => 'required|string|max:255',
                            'module'    => 'required',
                            'video'     => 'required',
                        ]
                    );
                }
                if ($validator->fails()) {
                    $messages = $validator->getMessageBag();
                    return redirect()->back()->with('error', $messages->first());
                }
            } else {
                return redirect()->back()->with('error', __('The video type field is required.'));
            }

            $video                   = new VideoHubVideo();
            $video['title']          = $request->title;
            if ($request->module == 'Items') {
                $video['module'] = 'Product Service';
            } elseif ($request->module == 'Insurance') {
                $video['module'] = 'Insurance Management';
            } elseif ($request->module == 'Property Manage') {
                $video['module'] = 'Property Management';
            } elseif ($request->module == 'Rental') {
                $video['module'] = 'Rental Management';
            } elseif ($request->module == 'Business Mapping') {
                $video['module'] = 'Business Process Mapping';
            } else {
                $video['module'] = $request->module;
            }
            if (!empty($request->sub_module_create)) {
                $video['sub_module_id']  = $request->sub_module_create;
            } else {
                $video['sub_module_id']  = '';
            }
            if (!empty($request->item)) {
                $video['item_id']        = $request->item;
            } else {
                $video['item_id']        = '';
            }

            if ($request->hasFile('thumbnail')) {
                $filenameWithExt    = $request->file('thumbnail')->getClientOriginalName();
                $filename           = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                $extension          = $request->file('thumbnail')->getClientOriginalExtension();
                $fileName           = 'thumbnail_' . $filename . time() . rand() . '.' . $extension;
                $upload_thumbnail   = upload_file($request, 'thumbnail', $fileName, 'Video_Hub');

                if ($upload_thumbnail['flag'] == 1) {
                    $url            = $upload_thumbnail['url'];
                } else {
                    return redirect()->back()->with('error', $upload_thumbnail['msg']);
                }
                $video['thumbnail'] = $url;
            }
            if ($request->video_type == 'video_file') {
                if ($request->video) {
                    $filenameWithExt    = $request->file('video')->getClientOriginalName();
                    $filename           = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                    $extension          = $request->file('video')->getClientOriginalExtension();
                    $fileName           = 'video_' . $filename . time() . rand() . '.' . $extension;
                    $upload_video       = upload_file($request, 'video', $fileName, 'Video_Hub');

                    if ($upload_video['flag'] == 1) {
                        $url            = $upload_video['url'];
                    } else {
                        return redirect()->back()->with('error', $upload_video['msg']);
                    }
                    $video['video']     = $url;
                }
            } else {
                $video['video'] = $request->video;
            }

            $video['type']           = $request->video_type;
            $video['description']    = $request->description;
            $video['workspace']      = $getActiveWorkSpace;
            $video['created_by']     = $creatorId;
            $video->save();

            event(new CreateVideoHubVideo($request,$video));

            return redirect()->back()->with('success', __('The video has been created successfully.'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        if (Auth::user()->isAbleTo('video view')) {
            $video = VideoHubVideo::find($id);
            if (!empty($video)) {

                $comments       = VideoHubComment::where('video_id', $id)->where('parent', 0)->with('commentUser')->with('subComment')->get();

                return view('video-hub::videos.show', compact('video', 'comments'));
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
        if (Auth::user()->isAbleTo('video edit')) {
            $video          = VideoHubVideo::find($id);
            $active_modules = ActivatedModule();
            $modules = VideoHubModule::select('video_hub_modules.module', 'add_ons.name as module_name')
                        ->join('add_ons', 'video_hub_modules.module', '=', 'add_ons.name')
                        ->groupBy('video_hub_modules.module', 'add_ons.name')
                        ->get()
                        ->pluck('module', 'module')
                        ->toArray();

            $mp4_msg        = null;
            $admin_setting = getAdminAllSetting();
            $allowed_extensions = explode(',', isset($admin_setting['local_storage_validation']) ? $admin_setting['local_storage_validation'] : '');

            if (in_array("mp4", $allowed_extensions)) {
                $mp4_msg = '';
            } else {
                $mp4_msg = __('You can`t upload mp4 video because superadmin has not allowed it in storage settings.');
            }

            return view('video-hub::videos.edit', compact('video', 'modules', 'mp4_msg','active_modules'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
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
        if (Auth::user()->isAbleTo('video edit')) {

            $creatorId = creatorId();
            $getActiveWorkSpace = getActiveWorkSpace();
            if ($request->video_type) {
                if ($request->video_type == 'video_file') {
                    $validator = \Validator::make(
                        $request->all(),
                        [
                            'title'         => 'required|string|max:255',
                            'module_edit'   => 'required',
                        ]
                    );
                    if (!empty($request->video)) {
                        $validator = \Validator::make(
                            $request->all(),
                            [
                                'video'     => 'mimes:mp4,ogx,oga,ogv,ogg,webm',
                            ]
                        );
                    }
                }
                if ($request->video_type == 'video_url') {
                    $validator = \Validator::make(
                        $request->all(),
                        [
                            'title'         => 'required|string|max:255',
                            'module_edit'   => 'required',
                            'video'         => 'required',
                        ]
                    );
                }
                if ($validator->fails()) {
                    $messages = $validator->getMessageBag();
                    return redirect()->back()->with('error', $messages->first());
                }
            } else {
                return redirect()->back()->with('error', __('The video type field is required.'));
            }

            $video                      = VideoHubVideo::find($id);
            $video->title               = $request->title;
            if ($request->module_edit == 'Items') {
                $video->module = 'Product Service';
            } elseif ($request->module_edit == 'Insurance') {
                $video->module = 'Insurance Management';
            } elseif ($request->module_edit == 'Property Manage') {
                $video->module = 'Property Management';
            } elseif ($request->module_edit == 'Rental') {
                $video->module = 'Rental Management';
            } elseif ($request->module == 'Business Mapping') {
                $video['module'] = 'Business Process Mapping';
            } else {
                $video->module = $request->module_edit;
            }
            if (!empty($request->sub_module_edit)) {
                $video->sub_module_id   = $request->sub_module_edit;
            } else {
                $video->sub_module_id   = '';
            }
            if (!empty($request->item)) {
                $video->item_id         = $request->item;
            } else {
                $video->item_id         = '';
            }

            if ($request->hasFile('thumbnail')) {
                $filenameWithExt    = $request->file('thumbnail')->getClientOriginalName();
                $filename           = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                $extension          = $request->file('thumbnail')->getClientOriginalExtension();
                $fileName           = 'thumbnail_' . $filename . time() . rand() . '.' . $extension;
                $upload_thumbnail   = upload_file($request, 'thumbnail', $fileName, 'Video_Hub');

                if ($upload_thumbnail['flag'] == 1) {
                    $url = $upload_thumbnail['url'];
                } else {
                    return redirect()->back()->with('error', $upload_thumbnail['msg']);
                }
                $video->thumbnail   = $url;
            }
            if ($request->video_type == 'video_file') {
                if ($request->video && !empty($request->video)) {
                    $filenameWithExt    = $request->file('video')->getClientOriginalName();
                    $filename           = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                    $extension          = $request->file('video')->getClientOriginalExtension();
                    $fileName           = 'video_' . $filename . time() . rand() . '.' . $extension;
                    $upload_video       = upload_file($request, 'video', $fileName, 'Video_Hub');

                    if ($upload_video['flag'] == 1) {
                        $url = $upload_video['url'];
                    } else {
                        return redirect()->back()->with('error', $upload_video['msg']);
                    }
                    $video->video       = $url;
                }
            } else {
                $video->video = $request->video;
            }

            $video->type            = $request->video_type;
            $video->description     = $request->description;
            $video->workspace       = $getActiveWorkSpace;
            $video->created_by      = $creatorId;
            $video->save();

            event(new UpdateVideoHubVideo($request,$video));

            return redirect()->back()->with('success', __('The video details are updated successfully.'));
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
        if (Auth::user()->isAbleTo('video delete')) {
            $video      = VideoHubVideo::findOrFail($id);
            $comments    = VideoHubComment::where('video_id',$id)->get();
            $video->delete();
            if (!empty($comments)) {
                foreach ($comments as $comment) {
                    $comment->delete();
                }
            }

            event(new DestroyVideoHubVideo($video));

            return redirect()->back()->with('success', 'The video has been deleted.');
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function module(Request $request)
    {
        if (!empty($request->module)) {
            $video_modules = VideoHubModule::where('module', $request->module)->get()->pluck('sub_module', 'id');
            $response = [
                'video_modules'   => $video_modules,
                'module'          => $request->module,
            ];
            return response()->json($response);
        }
    }
    public function getfield(Request $request)
    {
        if (!empty($request->module)) {
            $sub_module = VideoHubModule::find($request->module);
            $creatorId = creatorId();
            $getActiveWorkSpace = getActiveWorkSpace();


            if (!empty($sub_module->sub_module) || !empty($sub_module->field_json)) {

                $field_data = json_decode($sub_module->field_json);
                $data       = null;
                $itemId     = $request->itemId;
                foreach ($field_data->field as $value) {
                    if ($value->field_type == "select") {
                        if ($value->model_name == 'Lead') {
                            $data['Lead'] = Lead::where('created_by', $creatorId)->where('workspace_id', $getActiveWorkSpace)->get()->pluck('name', 'id');
                        } elseif ($value->model_name == 'Deal') {
                            $data['Deal'] = Deal::where('created_by', $creatorId)->where('workspace_id', $getActiveWorkSpace)->get()->pluck('name', 'id');
                        } elseif ($value->model_name == 'Project') {
                            $data['Project'] = Project::where('created_by', $creatorId)->where('workspace', $getActiveWorkSpace)->projectonly()->get()->pluck('name', 'id');
                        } elseif ($value->model_name == 'product' || $value->model_name == 'service' || $value->model_name == 'parts' || $value->model_name == 'rent' || $value->model_name == 'music institute'||$value->model_name == 'restaurants') {
                            $data[$value->label] = ProductService::where('created_by', $creatorId)->where('workspace_id', $getActiveWorkSpace)->where('type',$value->model_name)->get()->pluck('name', 'id');
                        } elseif ($value->model_name == 'Property') {
                            $data[$value->label] = Property::where('created_by', $creatorId)->where('workspace', $getActiveWorkSpace)->get()->pluck('name', 'id');
                        } elseif ($value->model_name == 'Programs') {
                            $data[$value->label] = Program::where('created_by', $creatorId)->where('workspace', $getActiveWorkSpace)->get()->pluck('name', 'id');
                        }
                        elseif ($value->model_name == 'Case') {
                            $data['Case'] = Cases::where('created_by', $creatorId)->where('workspace', $getActiveWorkSpace)->get()->pluck('title', 'id');
                        }
                        elseif ($value->model_name == 'Movie') {
                            $data['Movie'] = MovieCast::where('created_by', $creatorId)->where('workspace', $getActiveWorkSpace)->get()->pluck('movie_title', 'id');
                        } else {
                            return redirect()->back()->with('error', __('Permission denied.'));
                        }
                    }
                }
                $returnHTML = view('video-hub::videos.inputfields', compact('sub_module', 'data', 'request', 'field_data', 'itemId'))->render();
                $response = [
                    'is_success'    => true,
                    'message'       => '',
                    'html'          => $returnHTML,
                ];
                return response()->json($response);
            }
        }
    }
    public function List(VideoHubDataTable $dataTable)
    {
        if (module_is_active('VideoHub')) {
            if (Auth::user()->isAbleTo('videohub manage')) {
                $active_modules     = ActivatedModule();
                $modules = VideoHubModule::select('video_hub_modules.module', 'add_ons.name as module_name')
                            ->join('add_ons', 'video_hub_modules.module', '=', 'add_ons.name')
                            ->groupBy('video_hub_modules.module', 'add_ons.name')
                            ->get()
                            ->pluck('module', 'module')
                            ->toArray();
                            
                return $dataTable->render('video-hub::videos.list', compact('modules','active_modules'));
            } else {
                return redirect()->back()->with('error', __('Permission Denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function videoCommentStore(Request $request, $video_id)
    {
        if (Auth::user()->isAbleTo('video comment create') || Auth::user()->isAbleTo('video comment reply')){

            $getActiveWorkSpace = getActiveWorkSpace();

            $video = VideoHubVideo::find($video_id);
            $validator = \Validator::make(
                $request->all(),
                [
                    'comment' => 'required',
                ]
            );

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->route('videos.show', \Crypt::encrypt($video_id))->with('error', $messages->first());
            }
            if ($request->hasFile('file')) {
                $filenameWithExt = $request->file('file')->getClientOriginalName();
                $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                $extension = $request->file('file')->getClientOriginalExtension();
                $fileName = 'file_' . $filename . time() . rand() . '.' . $extension;


                $upload_file = upload_file($request, 'file', $fileName, 'Video_Hub');
                if ($upload_file['flag'] == 1) {
                    $url = $upload_file['url'];
                } else {
                    return redirect()->back()->with('error', $upload_file['msg']);
                }
            }

            $comments             = new VideoHubComment();
            $comments->video_id   = $video->id;
            $comments->file       = !empty($fileName) ? $fileName : '';
            $comments->comment    = $request->comment;
            $comments->parent     = !empty($request->parent) ? $request->parent : 0;
            $comments->comment_by = \Auth::user()->id;
            $comments->workspace  = $getActiveWorkSpace;
            $comments->save();

            event(new CreateVideoHubComment($request,$video,$comments));

            return redirect()->back()->with('success', __('The comment has been posted.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    public function videoCommentReply($video_id, $comment_id)
    {
        return view('video-hub::videos.commentReply', compact('video_id', 'comment_id'));
    }
}
