<?php

namespace Workdo\FileSharing\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Workdo\FileSharing\DataTables\DownloadDatatable;
use Workdo\FileSharing\Entities\FileDownload;

class DownloadController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */

    public function index(DownloadDatatable $dataTable)
    {
        if (Auth::user()->isAbleTo('downloads manage')) {
            return $dataTable->render('file-sharing::download.download');
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('file-sharing::create');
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
        if (Auth::user()->isAbleTo('downloads show')) {

            $files_log = FileDownload::find($id);

            if ($files_log) {
                return view('file-sharing::download.show', compact('files_log'));
            } else {
                return redirect()->back()->with('error', __('Data not found.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('file-sharing::edit');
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
