<?php

namespace Workdo\Newsletter\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Workdo\Newsletter\DataTables\NewsletterHistorysDataTable;
use Workdo\Newsletter\Entities\Newsletters;

class HistoryController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(NewsletterHistorysDataTable $dataTable)
    {
        if (\Auth::user()->isAbleTo('newsletter history manage')) {

            return $dataTable->render('newsletter::historys.index');

        }
        else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }

    }


    public function create()
    {
        return view('newsletter::historys.index');
    }


    public function store(Request $request)
    {
        //
    }


    public function edit($id)
    {
        return view('newsletter::historys.index');
    }


    public function update(Request $request, $id)
    {
        //
    }


    public function show($id)
    {

        if (\Auth::user()->isAbleTo('newsletter history show')) {
            $newsletter = Newsletters::find($id);
            return view('newsletter::historys.view', compact('newsletter'));
        }else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function destroy($id)
    {

        if (\Auth::user()->isAbleTo('newsletter history delete')) {
            $newsletter = Newsletters::find($id);
            $newsletter->delete();
            return redirect()->route('newsletter-history.index')->with('success', __('The History has been deleted'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }
}
