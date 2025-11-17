<?php

namespace App\Http\Controllers\admin;


use Inertia\Inertia;
use App\Models\Lookup;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Questionnaire;
use App\Services\Traits\Sort;
use App\Services\Traits\Search;
use App\Services\Traits\Logger;
use App\Services\Traits\Filter;
use App\Models\QuotationRequest;
use App\Models\ActivityLogsDetails;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Services\Traits\DefaultActiveLog;

class QuotationRequestController extends Controller
{
    use Sort;
    use Filter;
    use Search;
    use Logger;
    use DefaultActiveLog;
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny',QuotationRequest::class);

        $currentURL = url()->current();
        $slice = Str::after($currentURL, '8000');

        $module = [
            'message' => 'grid',
            'module' => 'App\Module\QuotationRequest',
            'activity' => 'View',
            'type' => 'fulfilment',
            'path' => $slice,
        ];
        $this->defaultFun($module);

       $quotationRequests = QuotationRequest::query();
       $quotationRequests = $this->search($quotationRequests, [
            'first_name',
            'last_name',
            'email',
            'phone',
            'company',
            'industry',
            'email',
            'message',
            'platform',
            'shipment_month',
        ]);

        if ($request->has('direction')) {
            $columns = $this->sortables($request);
           $quotationRequests = $this->sort($quotationRequests, $columns, $request->get('direction'));
        }

       $quotationRequests =$quotationRequests->paginate(10);
        $params = $request->all();

        return Inertia::render('Quotation_Requests/Index',[
            'quotation_requests' =>$quotationRequests->withQueryString(),
            'params' => $params
        ]);
    }

    public function sortables(Request $request): array
    {
        $sorts = [];
        foreach (['first_name',
        'email',
        'phone',
        'company',
        'industry',
        'email',
        'message',
        'platform',
        'shipment_month',] as $sort) {
            if ($request->get($sort)) {
                $sorts[] = $sort;
            }
        }

        return $sorts;
    }
    public function logable($module)
    {
        $request = [
            'company_id' => Auth::user()->company_id,
            'user_id' => Auth::user()->id,
            'module' => $module['module'],
            'activity' => $module['activity'],
            'type' => $module['type'],
            'path' => $module['path'],
        ];
       return $this->log($request);
    }

    public function defaultFun($module)
    {
        $request = [
            'company_id' => Auth::user()->company_id,
            'user_id' => Auth::user()->id,
            'module' => $module['module'],
            'activity' => $module['activity'],
            'type' => $module['type'],
            'path' => $module['path'],
        ];

        $this->defaultLog($request);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',QuotationRequest::class);

        $currentURL = url()->current();
        $slice = Str::after($currentURL, '8000');

        $module = [
            'message' => 'page',
            'module' => 'App\Module\QuotationRequest',
            'activity' => 'Create',
            'type' => 'fulfilment',
            'path' => $slice
        ];
        $this->defaultFun($module);

        $questionnaires = Questionnaire::select('id','label','type','value')->get();
        $quotationType = Lookup::where('type', 'quotation_type')->get();
        $quotationPlatform = Lookup::where('type', 'quotation_platform')->get();
        $monthlyQuantityRequest = Lookup::where('type','monthly_quantity_request')->get();

        return Inertia::render('Quotation_Requests/Create', [
            'questionnaires' => $questionnaires,
            'quotation_types' => $quotationType,
            'quotation_platforms' => $quotationPlatform,
            'monthly_quantity_requests' =>$monthlyQuantityRequest
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'first_name' => ['required'],
            'last_name' => ['required'],
            'email' => ['required'],
            'phone' => ['required', 'regex:/^([0-9\s\-\+\(\)]*)$/', 'max:15', 'min:8'],
            'company' => ['required'],
            'industry' => ['required'],
            'email' => ['required'],
            'message' => ['required'],
            'platform' => ['required'],
            'shipment_month' => ['required']
        ]);

       $quotationRequests = new QuotationRequest();
       $quotationRequests->company_id = Auth::user()->company_id;
       $quotationRequests->first_name = $request->first_name;
       $quotationRequests->last_name = $request->last_name;
       $quotationRequests->email = $request->email;
       $quotationRequests->phone = $request->phone;
       $quotationRequests->company = $request->company;
       $quotationRequests->industry = $request->industry;
       $quotationRequests->message = $request->message;
       $quotationRequests->platform = $request->platform;
       $quotationRequests->shipment_month = $request->shipment_month;
       $quotationRequests->save();

        $currentURL = url()->current();
        $slice = Str::after($currentURL, '8000');
        
        $module = [
            'message' => '{' . $quotationRequests->id  .'}',
            'module' => $quotationRequests,
            'activity' => 'Store',
            'type' => 'fulfilment',
            'path' => $slice,
        ];

        $this->logable($module);

        return redirect()->route('quotation-requests.index')->with('success', 'Questionnaire Create Successfully');
    }

    /**s
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $this->authorize('update',QuotationRequest::class);

        $questionnaires = Questionnaire::select('id','label','type','value')->get();
        $quotationType = Lookup::where('type', 'quotation_type')->get();
        $quotationRequest = Lookup::where('type', 'quotation_platform')->get();
        $monthlyQuantityRequest = Lookup::where('type','monthly_quantity_request')->get();
        $quotationRequests = QuotationRequest::findOrFail($id);

        $currentURL = url()->current();
        $slice = Str::after($currentURL, '8000');

        $module = [
            'message' => '{' . $quotationRequests->id  .'}',
            'module' => $quotationRequests,
            'activity' => 'Edit',
            'type' => 'fulfilment',
            'path' => $slice,
        ];

        $this->logable($module);

        return Inertia::render('Quotation_Requests/Create',[
            'questionnaires' => $questionnaires,
            'quotation_types' => $quotationType,
            'quotation_platforms' =>$quotationRequest,
            'monthly_quantity_requests' => $monthlyQuantityRequest ,
            'quotation_request' => $quotationRequests
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validate = $this->validate($request,[
            'first_name' => ['required'],
            'last_name' => ['required'],
            'email' => ['required'],
            'phone' => ['required'],
            'company' => ['required'],
            'industry' => ['required'],
            'email' => ['required'],
            'platform' => ['required'],
            'shipment_month' => ['required'],
            'message' => ['required']
        ]);
       $quotationRequests = QuotationRequest::findOrFail($id);

        $currentURL = url()->current();
        $slice = Str::after($currentURL, '8000');

        $module = [
            'message' => '{' . $quotationRequests->id  .'}',
            'module' => $quotationRequests,
            'activity' => 'Update',
            'type' => 'fulfilment',
            'path' => $slice.'/edit',
        ];
        $logData =  $this->logable($module);
        $details = $quotationRequests;
        
		$final_data = json_encode($details);
        
         $LogDetail = new ActivityLogsDetails();
         $LogDetail->activity_log_id = $logData->id;
         $LogDetail->company_id = Auth::user()->company_id;
         $LogDetail->details = $final_data;
         $LogDetail->save();

       $quotationRequests->first_name = $request->first_name;
       $quotationRequests->last_name = $request->last_name;
       $quotationRequests->email = $request->email;
       $quotationRequests->phone = $request->phone;
       $quotationRequests->company = $request->company;
       $quotationRequests->industry = $request->industry;
       $quotationRequests->message = $request->message;
       $quotationRequests->platform = $request->platform;
       $quotationRequests->shipment_month = $request->shipment_month;
       $quotationRequests->save();

        return redirect()->route('quotation-requests.index')->with('success', 'Questionnaire Create Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        $this->authorize('delete',QuotationRequest::class);

       $quotationRequests = QuotationRequest::findOrFail($id);
       $quotationRequests->delete();

       $module = [
        'message' => '{' . $quotationRequests->id  .'}',
        'module' => $quotationRequests,
        'activity' => 'Delete',
        'type' => 'fulfilment',
        'path' => null,
    ];

    $this->logable($module);

        return redirect()->route('quotation-requests.index')->with('success', 'Questionnaire Delete Successfully');
    }
}
