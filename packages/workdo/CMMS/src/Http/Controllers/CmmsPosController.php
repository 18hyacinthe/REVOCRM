<?php

namespace Workdo\CMMS\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Workdo\CMMS\Entities\Location;
use Workdo\CMMS\Entities\CmmsPos;
use Illuminate\Support\Facades\Auth;
use Workdo\CMMS\Entities\Supplier;
use Workdo\CMMS\Entities\Part;
use Workdo\CMMS\Entities\CmmsPosPart;
use App\Models\User;
use DB;
use Illuminate\Support\Facades\Crypt;
use App\Models\EmailTemplate;
use Workdo\CMMS\Events\CreateCmmspos;
use Workdo\CMMS\Events\DestroyCmmspos;
use Workdo\CMMS\Events\UpdateCmmspos;
use Workdo\ProductService\Entities\ProductService;
use Workdo\ProductService\Entities\Tax;
use Workdo\CMMS\DataTables\CmmsPosDataTable;

class CmmsPosController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(CmmsPosDataTable $dataTable)
    {
        $currentLocation = Location::userCurrentLocation();
        $locations = Location::where('workspace', getActiveWorkSpace())->where('created_by', creatorId())->get()->pluck('name', 'id');

        return $dataTable->render('cmms::pos.index', compact('currentLocation', 'locations'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create(Request $request)
    {
        $partsid = $request->partsid;
        $wo_id = $request->wo_id;
        $supplier_id = $request->supplier_id;
        $objUser            = Auth::user();
        $locations = Location::where('created_by', creatorId())->where('workspace', getActiveWorkSpace())->get()->pluck('name', 'id');
        $currentLocation = Location::userCurrentLocation();

        if ($supplier_id) {
            $Supplier = Supplier::where('id', $supplier_id)->where('location_id', $currentLocation)->get()->pluck('name', 'id');
        } else {
            $Supplier = Supplier::get()->where('company_id', creatorId())->where('location_id', $currentLocation)->pluck('name', 'id');
        }


        // $Parts = Part::get()->where('company_id', creatorId())->where('location_id', $currentLocation)->pluck('name', 'id');
        $Parts = ProductService::where('type' , 'parts')->where('created_by', creatorId())->where('workspace_id', getActiveWorkSpace())->pluck('name', 'id');

        $User = User::whereNotIn('type', ['company', 'client'])->where('created_by', creatorId())->where('workspace_id', getActiveWorkSpace())->get()->pluck('name', 'id');

        $invoice_number = 1;
        $customerId = 1;

        if (module_is_active('CustomField')) {
            $customFields =  \Workdo\CustomField\Entities\CustomField::where('workspace_id', getActiveWorkSpace())->where('module', '=', 'CMMS')->where('sub_module', 'Purchase Orders')->get();
        } else {
            $customFields = null;
        }
        $company_settings = getCompanyAllSetting();

        return view('cmms::pos.create', compact('Parts', 'User', 'Supplier', 'invoice_number', 'customerId', 'partsid', 'wo_id', 'supplier_id', 'currentLocation', 'locations', 'customFields','company_settings'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $objUser            = Auth::user();
        $currentlocation = Location::userCurrentLocation();

        $validator = \Validator::make(
            $request->all(),
            [
                'supplier_id' => 'required',
                'user_id' => 'required',
                'pos_date' => 'required',
                'delivery_date' => 'required',
                'items' => 'required',
            ]
        );

        if ($validator->fails()) {
            $messages = $validator->getMessageBag();

            return redirect()->back()->with('error', $messages->first());
        }
        $Pos                = new CmmsPos();

        if ($request->partsid) {
            $Pos->parts_id  = $request->partsid;
        }
        if ($request->wo_id) {
            $Pos->wo_id         = $request->wo_id;
        }

        $Pos->supplier_id     = $request->supplier_id;
        $Pos->user_id       = $request->user_id;
        $Pos->budgets_id    = $request->budgets_id;
        $Pos->pos_date      = $request->pos_date;
        $Pos->delivery_date = $request->delivery_date;
        $Pos->location_id   = $request->location;
        $Pos->created_by    = Auth::user()->id;
        $Pos->company_id    = creatorId();
        $Pos->workspace     = getActiveWorkSpace();
        $Pos->save();
        $products = $request->items;

        for ($i = 0; $i < count($products); $i++) {
            $PosProduct              = new CmmsPosPart();
            $PosProduct->pos_id      = $Pos->id;
            $PosProduct->parts_id    = $products[$i]['item'];
            $PosProduct->description = $products[$i]['description'];
            $PosProduct->quantity    = $products[$i]['quantity'];
            $PosProduct->price       = $products[$i]['price'];
            $PosProduct->tax         = isset($products[$i]['tax']) ? $products[$i]['tax'] : 0;
            $PosProduct->discount    = isset($products[$i]['discount']) ? $products[$i]['discount'] : 0;
            $PosProduct->shipping    = $products[$i]['shipping'];
            $PosProduct->location_id = $currentlocation;
            $PosProduct->created_by  = Auth::user()->id;
            $PosProduct->company_id  = creatorId();
            $PosProduct->workspace     = getActiveWorkSpace();
            $PosProduct->save();
        }

        if (module_is_active('CustomField')) {
            \Workdo\CustomField\Entities\CustomField::saveData($PosProduct, $request->customField);
        }
        event(new CreateCmmspos($request, $Pos));

        if (!empty(company_setting('New POs')) && company_setting('New POs')  == true) {
            $supplier = Supplier::find($request->supplier_id);
            $user = User::find($request->user_id);

            $items = ProductService::find($PosProduct->parts_id);
            $uArr = [
                'supplier' => $supplier->name,
                'items' => $items->name,
                'quantity' => $PosProduct->quantity,
                'price' =>  $PosProduct->price,
                'purchase_order_date' => $Pos->pos_date,
                'expected_delivery_date' => $Pos->delivery_date,
                'pos_description' => $PosProduct->description,
            ];
            try {
                $resp = EmailTemplate::sendEmailTemplate('New POs', [$supplier->email, $user->email], $uArr);
            } catch (\Exception $e) {
                $resp['error'] = $e->getMessage();
            }

            return redirect()->route('cmms_pos.index')->with('success', __('The pos has been created successfully') . ((!empty($resp) && $resp['is_success'] == false && !empty($resp['error'])) ? '<br> <span class="text-danger">' . $resp['error'] . '</span>' : ''));
        }

        return redirect()->route('cmms_pos.index')->with('success', __('The pos has been created successfully'));
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        // return view('cmms::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit(Request $request, $ids)
    {
        $locations = Location::where('created_by', creatorId())->where('workspace', getActiveWorkSpace())->get()->pluck('name', 'id');
        $currentLocation = Location::userCurrentLocation();

        $id      = Crypt::decrypt($ids);
        $parts = ProductService::where('type' , 'parts')->where('created_by', creatorId())->where('workspace_id', getActiveWorkSpace())->pluck('name', 'id');

        $Supplier = Supplier::get()->pluck('name', 'id');
        $user = User::whereNotIn('type', ['company', 'client'])->get()->pluck('name', 'id');

        $invoice_number = 1;
        $customerId = 1;

        $invoice = CmmsPos::find($id);
        $product_services = CmmsPosPart::where('pos_id', $id)->get();

        $partsid = $invoice->partsid;
        $wo_id = $invoice->wo_id;
        $supplier_id = $invoice->supplier_id;

        if (module_is_active('CustomField')) {
            $invoice->customField = \Workdo\CustomField\Entities\CustomField::getData($invoice, 'CMMS', 'Purchase Orders');
            $customFields             = \Workdo\CustomField\Entities\CustomField::where('workspace_id', '=', getActiveWorkSpace())->where('module', '=', 'CMMS')->where('sub_module', 'Purchase Orders')->get();
        } else {
            $customFields = null;
        }
        $company_settings = getCompanyAllSetting();


        return view('cmms::pos.edit', compact('supplier_id', 'wo_id', 'partsid', 'parts', 'user', 'Supplier', 'invoice_number', 'customerId', 'invoice', 'product_services', 'currentLocation', 'locations', 'customFields','company_settings'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        $objUser            = Auth::user();
        $currentlocation = Location::userCurrentLocation();

        $validator = \Validator::make(
            $request->all(),
            [
                'supplier_id' => 'required',
                'user_id' => 'required',
                'pos_date' => 'required',
                'delivery_date' => 'required',
                'items' => 'required',
            ]
        );
        if ($validator->fails()) {
            $messages = $validator->getMessageBag();
            return redirect()->back()->with('error', $messages->first());
        }

        $Pos                = CmmsPos::find($id);
        $Pos->supplier_id     = $request->supplier_id;
        $Pos->user_id       = $request->user_id;
        $Pos->budgets_id    = $request->budgets_id;
        $Pos->pos_date      = $request->pos_date;
        $Pos->delivery_date = $request->delivery_date;
        $Pos->location_id   = $request->location;
        $Pos->created_by    = Auth::user()->id;
        $Pos->company_id    = creatorId();
        $Pos->save();


        if (module_is_active('CustomField')) {
            \Workdo\CustomField\Entities\CustomField::saveData($Pos, $request->customField);
        }

        event(new UpdateCmmspos($request, $Pos));

        $products = $request->items;
        $temp = [];
        foreach ($products as $key => $value) {
            if ($value['id'] !== null) {
                $temp[] = $value['id'];
            }
        }

        $pos_data = CmmsPosPart::whereNotIn('id', $temp)->where('pos_id', $Pos->id)->delete();


        for ($i = 0; $i < count($products); $i++) {

            $PosProduct = CmmsPosPart::find($products[$i]['id']);
            if (empty($PosProduct)) {
                $PosProduct = new CmmsPosPart();
            }

            if (isset($products[$i]['item'])) {

                $PosProduct->parts_id = $products[$i]['item'];
            }
            $PosProduct->pos_id      = $Pos->id;
            $PosProduct->description = $products[$i]['description'];
            $PosProduct->quantity    = $products[$i]['quantity'];
            $PosProduct->price       = $products[$i]['price'];
            $PosProduct->tax         = $products[$i]['tax'];
            $PosProduct->discount    = isset($products[$i]['discount']) ? $products[$i]['discount'] : 0;
            $PosProduct->shipping    = $products[$i]['shipping'];
            $PosProduct->location_id = $currentlocation;
            $PosProduct->created_by  = Auth::user()->id;
            $PosProduct->company_id  = creatorId();
            $PosProduct->save();
        }

        return redirect()->back()->with(['success' => __('The pos details are updated successfully'), 'tab-status' => 'pos']);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $Pos = CmmsPos::find($id);
        if (module_is_active('CustomField')) {
            $customFields = \Workdo\CustomField\Entities\CustomField::where('module', 'CMMS')->where('sub_module', 'Purchase Orders')->get();
            foreach ($customFields as $customField) {
                $value = \Workdo\CustomField\Entities\CustomFieldValue::where('record_id', '=', $Pos->id)->where('field_id', $customField->id)->first();
                if (!empty($value)) {
                    $value->delete();
                }
            }
        }
        if ($Pos) {
            $pos_parts = CmmsPosPart::where('pos_id', $id)->delete();
            $Pos->delete();

            event(new DestroyCmmspos($Pos));

            return redirect()->back()->with(['success' => __('The pos has been deleted'), 'tab-status' => 'pos']);
        } else {
            return redirect()->back()->with(['error' => __('Something is wrong.'), 'tab-status' => 'pos']);
        }
    }

    public function get_parts(Request $request)
    {
        $id = $request->supplier_id;
        $supplier_parts = \DB::table('suppliers')->find($id);
        $parts = \DB::table('parts')->whereIn('id', explode(',', $supplier_parts->parts_id))->get();

        return response()->json(['parts' => $parts]);
    }

    public function getsupplier(Request $request)
    {
        if ($request->location_id == 0) {
            $supplier = \Workdo\CMMS\Entities\Supplier::get()->pluck('name', 'id')->toArray();
        } else {
            $supplier  = \Workdo\CMMS\Entities\Supplier::where('location_id', $request->location_id)->get()->pluck('name', 'id');
        }
        return response()->json($supplier);
    }

    public function getitems(Request $request)
    {
        $items = ProductService::where('type' , 'parts')->where('created_by', creatorId())->where('workspace_id', getActiveWorkSpace())->count();

        return response()->json($items);
    }

    public function items(Request $request)
    {
        $items = CmmsPosPart::where('pos_id', $request->invoice_id)->where('parts_id', $request->product_id)->first();

        $taxes = Tax::whereIn('id', explode(',',$items->tax))->get();

        return response()->json(['items' => $items,'taxes' => $taxes]);
    }

    public function product(Request $request)
    {

        $product_data = CmmsPosPart::where('parts_id' , $request->product_id)->first();
        // $data['taxRate']     = 10;
        // $data['taxes']       = 10;
        // $salePrice           = 10;
        // $quantity            = 1;
        // $taxPrice            = (10 / 100) * ($salePrice * $quantity);
        // $data['totalAmount'] = 200;
        // $data['price'] = $product_data[0]['price'];
        return json_encode($product_data);
    }

    public function getParts(Request $request)
    {
        $items = ProductService::where('id', $request->parts_id)->first();

        $taxes = Tax::whereIn('id', explode(',',$items->tax_id))->get();

        return response()->json(['items' => $items,'taxes' => $taxes]);
    }
}
