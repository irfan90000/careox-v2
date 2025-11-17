<?php

namespace App\Http\Controllers\Admin;

use Inertia\Inertia;
use App\Models\Cases;
use App\Models\Order;
use App\Models\Email;
use App\Models\Lookup;
use App\Models\Review;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Shipment;
use App\Models\accounts;
use App\Models\Delivery;
use App\Models\Documents;
use Illuminate\Support\Str;
use App\Models\InvoiceItem;
use App\Models\SalesChannel;
use Illuminate\Http\Request;
use App\Models\EmailSetting;
use App\Models\DeliveryItem;
use App\Services\Traits\Sort;
use App\Models\CompanyPayment;
use App\Services\Traits\Filter;
use App\Services\Traits\Search;
use App\Services\Traits\Logger;
use App\Models\CurrencyExchange;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Services\Traits\DefaultActiveLog;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{
    use Sort;
    use Filter;
    use Search;
    use Logger;
    use DefaultActiveLog;

    /**
     * Display a listing of the resource.
     *
     * @return \Inertia\Response
     */
    public function index(Request $request)
    {

        // $this->authorize('viewAny', Customer::class);
        $currentURL = url()->current();
        $slice = Str::after($currentURL, '8000');

        $module = [
            'message' => 'grid',
            'module' => 'App\Module\Customer',
            'activity' => 'View',
            'type' => 'erp',
            'path' => $slice,
        ];
        $this->defaultFun($module);

        $customers = Customer::query();

        if ($request->get('ejogga')) {
            $customers = $request->get('ejogga') ? $customers->where('channel_id', 6) : $customers;
        }
        if ($request->get('wowchar')) {
            $customers = $request->get('wowchar') ? $customers->orWhere('channel_id', 3) : $customers;
        }
        if ($request->get('gogroopie')) {
            $customers = $request->get('gogroopie') ? $customers->orWhere('channel_id', 1) : $customers;
        }
        if ($request->get('xstreamgym')) {
            $customers = $request->get('xstreamgym') ? $customers->orWhere('channel_id', 4) : $customers;
        }
        if ($request->get('groupon')) {
            $customers = $request->get('groupon') ? $customers->orWhere('channel_id', 2) : $customers;
        }
        if ($request->get('amazon')) {
            $customers = $request->get('amazon') ? $customers->orWhere('channel_id', 5) : $customers;
        }


        $customers = $customers->with('order');
        $customers = $customers->where('company_id', Auth::user()->company_id);
        $customers = $request->get('enable') ? $customers->where('enable', 1) : $customers;
        $customers = $request->get('disable') ? $customers->orWhere('enable', 0) : $customers;
        $customers = $this->search($customers, [
            'name',
            'address1_2',
            'email',
            'house_number',
            'phone',
            'city',
            'postcode',
            'country',
        ]);
        if ($request->has('query')) {
            $customers = $customers->orWhereHas('channel', function (Builder $query) {
                $this->search($query, ['name']);
            });
        }
        if ($request->has('direction')) {
            $columns = $this->sortables($request);
            $customers = $this->sort($customers, $columns, $request->get('direction'));
        }

        $customers = $customers->with('channel')->orderBy('id', 'desc')->paginate(10);

        $params = $request->all();
        $params['ejogga'] = $request->get('ejogga') == 'true' ? 'true' : '';
        $params['wowchar'] = $request->get('wowchar') == 'true' ? 'true' : '';
        $params['gogroopie'] = $request->get('gogroopie') == 'true' ? 'true' : '';
        $params['xstreamgym'] = $request->get('xstreamgym') == 'true' ? 'true' : '';
        $params['groupon'] = $request->get('groupon') == 'true' ? 'true' : '';
        $params['amazon'] = $request->get('amazon') == 'true' ? 'true' : '';

        return Inertia::render('Customers/Index', [
            'customers' => $customers->withQueryString(),
            'params' => $params
        ]);
    }

    /**
     * @param Request $request
     * @return array
     */
    public function sortables(Request $request)
    {
        $sorts = [];

        foreach ([
            'name',
            'email',
            'address1_2',
            'house_number',
            'phone',
            'city',
            'postcode',
            'country'
        ] as $sort) {
            if ($request->get($sort)) {
                $sorts[] = $sort;
            }
        }

        return $sorts;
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
    // public function createInvoice($id)
    // {

    //     $currentURL = url()->current();
    //     $slice = Str::after($currentURL, '8000');

    //     $module = [
    //         'message' => 'grid',
    //         'module' => 'App\Module\Customer',
    //         'activity' => 'Create',
    //         'type' => 'erp',
    //         'path' => $slice,
    //     ];
    //     $this->defaultFun($module);

    //     $supplier = Company::Select('name', 'id')->where('id', Auth::user()->company_id)->get();
    //     $customers = Customer::Select('name', 'id')->where('id', $id)->get();
    //     $products = Product::Select('name', 'id')->where('company_id', Auth::user()->company_id)->get();
    //     $shipments = Shipment::Select('container_number', 'id')->where('company_id', Auth::user()->company_id)->get();
    //     $statuses = Lookup::where('type', 'invoice_status')->get();
    //     $currencys =  Lookup::where('type', 'currency')->get();
    //     dd($currencys);
    //     $customer_id = $id;

    //     return Inertia::render('Customers/CreateInvoice', [
    //         'supplier' => $supplier,
    //         'customers' => $customers,
    //         'products' => $products,
    //         'shipments' => $shipments,
    //         'statuses' => $statuses,
    //         'currencys' => $currencys,
    //         'customer_id' => $customer_id,
    //     ]);
    // }
    // public function createCase($id)
    // {

    //     $currentURL = url()->current();
    //     $slice = Str::after($currentURL, '8000');

    //     $module = [
    //         'message' => 'grid',
    //         'module' => 'App\Module\Customers',
    //         'activity' => 'Create',
    //         'type' => 'erp',
    //         'path' => $slice,
    //     ];
    //     $this->defaultFun($module);

    //     $order = Order::with('orderItems', 'customer')->where('customer_id', $id)->first();
    //     $sources = Lookup::where('type', 'source')->get();
    //     $priorities = Lookup::where('type', 'priority')->get();
    //     $case_types = Lookup::where('type', 'case_type')->get();
    //     $case_statuses = Lookup::where('type', 'case_status')->get();

    //     return Inertia::render('Customers/CreateCase', [
    //         'sources' => $sources,
    //         'priorities' => $priorities,
    //         'case_types' => $case_types,
    //         'case_statuses' => $case_statuses,
    //         'order' => $order,
    //     ]);
    // }

    public function createPayment($customerId, $invoiceId)
    {
        $currentURL = url()->current();
        $slice = Str::after($currentURL, '8000');

        $module = [
            'message' => 'grid',
            'module' => 'App\Module\Customers',
            'activity' => 'Create',
            'type' => 'erp',
            'path' => $slice,
        ];
        $this->defaultFun($module);

        $invoices = Invoice::findOrfail($invoiceId);
        $suppliers =  Customer::with('channel')->where('id', $customerId)->first();
        $method = Lookup::where('type', 'payment_method')->get();
        $payercurrency = Lookup::where('type', 'currency')->get();
        $payeeecurrency = Lookup::where('type', 'currency')->get();
        $payeraccount = accounts::select('first_name', 'last_name', 'id')->get();
        $payeeaccount = accounts::Select('first_name', 'last_name', 'id')->get();

        return Inertia::render('Customers/Createpayment', [
            'suppliers' => $suppliers,
            'payercurrencys' => $payercurrency,
            'payeeecurrencys' => $payeeecurrency,
            'payeraccounts' => $payeraccount,
            'payeeaccounts' => $payeeaccount,
            'invoices' => $invoices,
            'methods' => $method,
            'customerId' => $customerId,
        ]);
    }

    
      /**
     * Show the form for creating a new resource.
     *
     * @return \Inertia\Response
     */
    public function createReview($id)
    {
        $this->authorize('create',Review::class);

        $customer = Customer::findOrfail($id);
        $products = Product::Select('name', 'id')->orderBy('name')->get();
        $review_statuses = Lookup::where('type', 'review_status')->orderBy('value')->get();
        $salesChannels = SalesChannel::Select('name', 'id')->orderBy('name')->get();
        $currentDate = date("Y-m-d", strtotime(Carbon::today()));
        
        return Inertia::render('Customers/CreateReview',[
            'products' => $products,
            'customer' => $customer,
            'review_statuses' => $review_statuses,
            'salesChannels' => $salesChannels,
            'currentDate' => $currentDate,
            'customer_id' => $id
        ]);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function InvoiceStore(Request $request)
    {
        $this->validate($request, [
            'supplier_id' => ['required'],
            'order_id' => ['required'],
            'invoice_number' => ['required'],
            'reference_number' => ['required'],
            'date' => ['required'],
            'currency' => ['required'],
        ]);
        $order = Order::where('id', $request->order_id)->first();

        $currentURL = url()->current();
        $slice = Str::after($currentURL, '8000');
        $module = [
            'message' => '{' . $order->id  . '}',
            'module' => $order,
            'activity' => 'Store',
            'type' => 'erp',
            'path' => $slice . '/' . $order->id,
        ];

        $this->logable($module);

        $order->invoices()->create([
            'company_id' => Auth::user()->company_id,
            'customer_id' => $request->customer_id,
            'supplier_id' => $request->supplier_id,
            'invoice_number' => $request->invoice_number,
            'is_sale' => 1,
            'reference_number' => $request->reference_number,
            'invoice_date' => $request->date,
            'currency' => $request->currency,
            'sub_total' => $request->sub_total,
            'vat' => $request->vat,
            'status' => $request->status,
            'balance' => $request->balance,
            'total' => $request->total,
        ]);

        return redirect()->route('customers.show', $request->customer_id);
    }

    public function storePayment(Request $request)
    {
        $this->validate($request, [
            'supplier_id' => ['required', 'integer'],
            'payer_account_id' => ['required', 'integer'],
            'payer_currency_id' => ['required'],
            'payment_method' => ['required'],
            'payee_account_id' => ['required', 'integer'],
            'payee_currency_id' => ['required'],
            'payment_reference' => ['required', 'string'],
            'amount' => ['required', 'numeric'],
            'payee_total' => ['required', 'string'],
            'payment_date' => ['required', 'date'],
            'file' => ['required'],
        ]);
        $payment = new CompanyPayment();
        $payment->company_id = Auth::user()->company_id;
        $payment->supplier_id = $request->supplier_id;
        $payment->invoice_id = $request->invoice_id;
        $payment->payer_account_id = $request->payer_account_id;
        $payment->payer_currency_id = $request->payer_currency_id;
        $payment->total_gbp = $request->amount;
        $payment->payee_account_id = $request->payee_account_id;
        $payment->payee_currency_id = $request->payee_currency_id;
        $payment->payment_reference = $request->payment_reference;
        $payment->payment_method = $request->payment_method;
        $payment->amount = $request->amount;
        $payment->payee_total = $request->payee_total;
        $payment->payment_date = $request->payment_date;
        $payment->description = $request->description;
        $payment->save();
        $currentURL = url()->current();
        $slice = Str::after($currentURL, '8000');
        $module = [
            'message' => '{' . $payment->id  . '}',
            'module' => $payment,
            'activity' => 'Store',
            'type' => 'erp',
            'path' => $slice . '/' . $payment->id,
        ];

        $this->logable($module);

        $invoice = Invoice::where('id', $payment->invoice_id)->first();

        if ($request->file('file')) {
            $path = 'storage/' . $request->file('file')[0]->store('docoments');
            $files = $request->file('file');
            $mimeType = $files[0]->getClientOriginalExtension();
        }

        $payment->documents()->create([
            'company_id' => Auth::user() ? Auth::user()->company_id : '',
            'documentable_id' => $payment->id,
            'title' => $invoice->invoice_number . '--POP',
            'file' => $path,
            'file_type' => $mimeType,
            'description' => 'Proof of Payment for Invoice# ' . $invoice->invoice_number,
        ]);

        if ($request->customer_id) {
            return redirect()->route('customers.show', $request->customer_id);
        }
    }

    public function storeCase(Request $request)
    {
        $this->validate($request, [
            'order_id' => ['required'],
            'status' => ['required'],
            'priority' => ['required'],
            'type' => ['required'],
            'customer_id' => ['required'],
            'note' => ['required'],
            'source' => ['required'],
        ]);

        $orders = Order::where('id', $request->order_id)->first();
        $channel_id = $orders['channel_id'];

        $case = new Cases();
        $case->company_id = Auth::user()->company_id;
        $case->order_id = $request->order_id;
        $case->status = $request->status;
        $case->priority = $request->priority;
        $case->channel_id = $channel_id;
        $case->source = $request->source;
        $case->description = $request->note;
        $case->type = $request->type;
        $case->save();
        $case->case_number = str_pad($case->id, 6, 0, STR_PAD_LEFT);
        $case->save();

        $currentURL = url()->current();
        $slice = Str::after($currentURL, '8000');
        $module = [
            'message' => '{' . $case->id  . '}',
            'module' => $case,
            'activity' => 'Store',
            'type' => 'erp',
            'path' => $slice . '/' . $case->id,
        ];

        $this->logable($module);

        if ($request->source_other) {
            $case->source_other = $request->type_other;
            $case->save();
        }

        return redirect()->route('customers.show', $request->customer_id);
    }


    public function storeReview(Request $request)
    {
        $this->validate($request, [
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required'],
        ]);

        $review = new Review();
        $review->company_id = Auth::user()->company_id;
        $review->product_id = $request->product_id;
        $review->channel_id = $request->channel_id;
        $review->customer_id = $request->customer_id;
        $review->rating = $request->rating;
        $review->comment = $request->comment;
        $review->url = $request->url;
        $review->status = $request->status;
        $review->is_active = $request->is_active;
        $review->last_sent_at = $request->last_sent_at;
        $review->save();

            return Redirect::route('customers.show', $request->customer_id)->with('success', 'Review Create Successfully');
        
    }

    public function storeDocument(Request $request)
    {

        $this->validate($request, [
            'title' => ['required'],
            'file' => ['required'],

        ]);
        $filenameWithExt = $request['file'][0]->getClientOriginalName();
        $extension = $request['file'][0]->getClientOriginalExtension();
        $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
        $fileNameToStore = $filename . '.' . $extension;
        $path = $request['file'][0]->storeAs('customerdocu', $fileNameToStore);
        $customer = Customer::findOrfail($request->customer_id);
        $customer->documents()->create([
            'company_id' => Auth::user()->company_id,
            'documentable_id' => $request->customer_id,
            'title' => $request->title,
            'file' => $path,
            'file_type' => $extension,
            'description' => $request->description
        ]);
        return redirect()->route('customers.show', $request->customer_id);
    }
    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function ExportDocu($id)
    {
        $DocumentExport = Documents::where('id', $id)->firstOrFail();
        $currentURL = url()->current();
        $slice = Str::after($currentURL, '8000');

        $module = [
            'message' => '{' . $DocumentExport->id  . '}',
            'module' => $DocumentExport,
            'activity' => 'create',
            'type' => 'erp',
            'path' => $slice,
        ];

        $this->logable($module);

        return Storage::download($DocumentExport->file);
    }
    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function fileexport($id)
    {
        $DocumentExport = Documents::where('id', $id)->firstOrFail();

        $currentURL = url()->current();
        $slice = Str::after($currentURL, '8000');

        $module = [
            'message' => '{' . $DocumentExport->id  . '}',
            'module' => $DocumentExport,
            'activity' => 'create',
            'type' => 'erp',
            'path' => $slice,
        ];

        $this->logable($module);

        return response()->download(public_path($DocumentExport->file));
    }
    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $documents = Documents::where('documentable_id', $id)->get();
        $order = Order::where('customer_id', $id)->first();
        $deliveryItem = DeliveryItem::where('order_id', $order->id)->first();
        $delivery = Delivery::where('id', $deliveryItem->delivery_id)->first();
        $customer = Customer::with(
            'order.orderItems.product',
            'invoice.statuss',
            'import',
            'reviews',
            'reviews.products',
            'invoice.payments',
            'invoice.documents',
            'channel',
            'invoice.payments.documents',
            'order.case',
            'order.case.documents',
            'order.case.notes',
            'invoice.exchang',
            'invoice.supplier'
        )->where('id', $id)->first();
        $customerEmail = Customer::Select('email')->where('id', $id)->first();
        $emailSettings = EmailSetting::where('status', 1)->orderby('username')->get();
        $email = Email::where('from_email', $customerEmail['email'])->orWhere('to_email', $customerEmail['email'])->get();
        $invoices = Invoice::with('documents')->where('customer_id', $id)->get();
        $invoicespayment = Invoice::with('payments.documents')->where('customer_id', $id)->get();
        $supplier = Customer::with('channel')->where('id', $id)->get();
        $products = Product::Select('name', 'id')->where('company_id', Auth::user()->company_id)->get();
        $shipments = Shipment::Select('container_number', 'id')->where('company_id', Auth::user()->company_id)->get();
        $statuses = Lookup::where('type', 'invoice_status')->get();
        $currencys =  Lookup::where('type', 'currency')->get();
        $sources = Lookup::where('type', 'source')->get();
        $priorities = Lookup::where('type', 'priority')->get();
        $case_types = Lookup::where('type', 'case_type')->get();
        $case_statuses = Lookup::where('type', 'case_status')->get();

        return Inertia::render('Customers/Show', [
            'customer' => $customer,
            'sources' => $sources,
            'priorities' => $priorities,
            'case_types' => $case_types,
            'case_statuses' => $case_statuses,
            'suppliers' => $supplier,
            'products' => $products,
            'shipments' => $shipments,
            'statuses' => $statuses,
            'currencys' => $currencys,
            'emails' => $email,
            'invoices' => $invoices,
            'invoicespayments' => $invoicespayment,
            'delivery' => $delivery,
            'documents' => $documents

        ]);
    }

    public function customerShow($id)
    {
        $customerShow = Customer::with('channel', 'order')->findorFail($id);

        $currentURL = url()->current();
        $slice = Str::after($currentURL, '8000');

        $module = [
            'message' => '{' . $customerShow->id  . '}',
            'module' => $customerShow,
            'activity' => 'Show',
            'type' => 'erp',
            'path' => $slice,
        ];

        $this->logable($module);

        return Inertia::render('Customers/CustomerShow', [
            'customer' => $customerShow,

        ]);
    }



    public function showcase($cid, $caseid)
    {
        $cases = Cases::with('order.customer', 'caseItem.product', 'notes.user', 'documents', 'emails.childEmails')->findOrFail($caseid);
        $sources = Lookup::where('type', 'source')->get();
        $priorities = Lookup::where('type', 'priority')->get();
        $case_types = Lookup::where('type', 'case_type')->get();
        $case_statuses = Lookup::where('type', 'case_status')->get();

        $currentURL = url()->current();
        $slice = Str::after($currentURL, '8000');

        $module = [
            'message' => '{' . $cases->id  . '}',
            'module' => $cases,
            'activity' => 'Show',
            'type' => 'erp',
            'path' => $slice,
        ];

        $this->logable($module);

        return Inertia::render('Cases/Show', [
            'cases' => $cases,
            'sources' => $sources,
            'priorities' => $priorities,
            'case_types' => $case_types,
            'case_statuses' => $case_statuses,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function editinvoice($cid, $iid)
    {
        $invoice = Invoice::where([['id', $iid], ['invoiceable_type', 'App\Models\Order']])->first();
        $supplier = Customer::with('channel')->where('id', $cid)->get();
        $customer = Customer::Select('name', 'id')->where('id',   $invoice->customer_id)->first();
        $orders = Order::where('customer_id', $customer->id)->where('id', $invoice['invoiceable_id'])->get();
        $products = Product::Select('name', 'id')->where('company_id', Auth::user()->company_id)->get();
        $statuses = Lookup::where('type', 'invoice_status')->get();
        $currencys =  Lookup::where('type', 'currency')->get();
        $invoiceItem = InvoiceItem::where('invoice_id', $iid)->with('product', 'conversion')->get();
        $documents = Documents::where([['documentable_type', '=', 'App\Models\Invoice'], ['documentable_id', '=', $iid]])->get();

        return Inertia::render('Customers/ShowInvoice', [
            'suppliers' => $supplier,
            'customers' => $customer,
            'products' => $products,
            'orders' => $orders,
            'statuses' => $statuses,
            'currencys' => $currencys,
            'invoice' => $invoice,
            'invoiceItem' => $invoiceItem,
            'documents' =>  $documents
        ]);
    }

    public function editPayment($cid, $iid, $id)
    {

        $currentURL = url()->current();
        $slice = Str::after($currentURL, '8000');

        $module = [
            'message' => 'grid',
            'module' => 'App\Module\Customers',
            'activity' => 'Create',
            'type' => 'erp',
            'path' => $slice,
        ];
        $this->defaultFun($module);

        $payment = CompanyPayment::with('invoice')->findOrFail($id);
        $method = Lookup::where('type', 'payment_method')->get();
        $invoices = Invoice::select('invoice_number', 'id')->get();
        if ($payment->invoice['is_sale']) {
            $suppliers = SalesChannel::get();
            $payercurrency = Lookup::where('type', 'currency')->get();
            $payeeecurrency =  Lookup::where('type', 'currency')->get();
            $payeraccount = accounts::select('first_name', 'last_name', 'id')->get();
            $payeeaccount = accounts::Select('first_name', 'last_name', 'id')->get();
        } else {
            $suppliers = Customer::with('channel')->where('id',$cid)->first();
            $payercurrency = CurrencyExchange::Select('from_to', 'amount', 'slug')->latest('date')->get()->unique('from_to');
            $payeeecurrency = CurrencyExchange::Select('from_to', 'amount', 'slug')->latest('date')->get()->unique('from_to');
            $payeraccount = accounts::select('first_name', 'last_name', 'id')->get();
            $payeeaccount = accounts::Select('first_name', 'last_name', 'id')->get();
        };
        return Inertia::render('Customers/Createpayment', [
            'suppliers' => $suppliers,
            'payercurrencys' => $payercurrency,
            'payeeecurrencys' => $payeeecurrency,
            'payeraccounts' => $payeraccount,
            'payeeaccounts' => $payeeaccount,
            'invoices' => $invoices,
            'methods' => $method,
            'payments' => $payment,
            'customerId' => $cid,
        ]);
    }

    public function updatePayment(Request $request)
    {
        $this->validate($request, [
            'supplier_id' => ['required', 'integer'],
            'payer_account_id' => ['required', 'integer'],
            'payer_currency_id' => ['required'],
            'payment_method' => ['required'],
            'payee_account_id' => ['required', 'integer'],
            'payee_currency_id' => ['required'],
            'payment_reference' => ['required', 'string'],
            'amount' => ['required', 'numeric'],
            'payee_total' => ['required', 'string'],
            'payment_date' => ['required', 'date'],
            'file' => ['required'],
        ]);
        $payment = CompanyPayment::findOrfail($request->id);
        $payment->company_id = Auth::user()->company_id;
        $payment->supplier_id = $request->supplier_id;
        $payment->invoice_id = $request->invoice_id;
        $payment->payer_account_id = $request->payer_account_id;
        $payment->payer_currency_id = $request->payer_currency_id;
        $payment->total_gbp = $request->amount;
        $payment->payee_account_id = $request->payee_account_id;
        $payment->payee_currency_id = $request->payee_currency_id;
        $payment->payment_reference = $request->payment_reference;
        $payment->payment_method = $request->payment_method;
        $payment->amount = $request->amount;
        $payment->payee_total = $request->payee_total;
        $payment->payment_date = $request->payment_date;
        $payment->description = $request->description;
        $payment->update();

        $invoice = Invoice::where('id', $payment->invoice_id)->first();

        if ($request->file('file')) {
            $path = 'storage/' . $request->file('file')[0]->store('docoments');
            $files = $request->file('file');
            $mimeType = $files[0]->getClientOriginalExtension();
        }

        $payment->documents()->create([
            'documentable_id'=> $payment->id,
            'company_id' => Auth::user() ? Auth::user()->company_id : '',
            'title' => $invoice->invoice_number . '--POP',
            'file' => $path,
            'file_type' => $mimeType,
            'description' => 'Proof of Payment for Invoice# ' . $invoice->invoice_number,
        ]);

        if ($request->customer_id) {
            return redirect()->route('customers.show', $request->customer_id);
        }
    }
    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'customer_id' => ['required'],
            'supplier_id' => ['required'],
            'invoice_number' => ['required'],
            'invoiceable_id' => ['required'],
            'reference_number' => ['required'],
            'invoice_date' => ['required'],
            'currency' => ['required'],
            'conversion_rate' => ['required'],
            'sub_total' => ['required'],
            'vat' => ['required'],
            'status' => ['required'],
            'balance' => ['required'],
            'total' => ['required'],
            'invoiceItems' => ['array', 'required'],
        ]);
        $invoice = Invoice::findOrFail($id);
        $invoice->company_id = $request->company_id;
        $invoice->customer_id = $request->customer_id;
        $invoice->supplier_id = $request->supplier_id;
        $invoice->invoice_number = $request->invoice_number;
        $invoice->reference_number = $request->reference_number;
        $invoice->invoice_date = $request->invoice_date;
        $invoice->currency = $request->currency;
        $invoice->conversion_rate = $request->conversion_rate;
        $invoice->sub_total = $request->sub_total;
        $invoice->vat = $request->vat;
        $invoice->status = $request->status;
        $invoice->balance = $request->balance;
        $invoice->total = $request->total;
        $invoice->update();

        $currentURL = url()->current();
        $slice = Str::after($currentURL, '8000');

        $module = [
            'message' => '{' . $invoice->id  . '}',
            'module' => $invoice,
            'activity' => 'Update',
            'type' => 'erp',
            'path' => $slice,
        ];

        $this->logable($module);

        if ($request->invoiceDocs) {
            foreach ($request->invoiceDocs as $invoiceDoc) {
                if (array_key_exists('id', $invoiceDoc) && array_key_exists('documentable_id', $invoiceDoc)) {
                    if ($invoiceDoc['file'][0] == 's') {
                        if ($invoiceDoc['file']) {
                            $path = $invoiceDoc['file'];
                        }
                    } else {
                        if ($invoiceDoc['files']) {
                            $path = 'storage/' . $invoiceDoc['files'][0]->store('docoments');
                            $files = $invoiceDoc['files'];
                            $mimeType = $files[0]->getClientOriginalExtension();
                        }
                    }
                    $invoiceDoc = Documents::updateOrCreate(
                        [
                            'id' => $invoiceDoc['id'],
                            'documentable_id' => $invoiceDoc['documentable_id'],
                            'documentable_type' => 'App\Models\Invoice'
                        ],
                        [
                            'company_id' => Auth::user() ? Auth::user()->company_id : '',
                            'title' => $invoiceDoc['title'],
                            'file' => $path,
                            'description' => $invoiceDoc['description'],
                        ]
                    );

                    $currentURL = url()->current();
                    $slice = Str::after($currentURL, '8000');

                    $module = [
                        'message' => '{' . $invoiceDoc->id  . '}',
                        'module' => $invoiceDoc,
                        'activity' => 'Update',
                        'type' => 'erp',
                        'path' => $slice,
                    ];

                    $this->logable($module);
                } else {
                    if ($invoiceDoc['files']) {
                        $path = 'storage/' . $invoiceDoc['files'][0]->store('docoments');
                        $files = $invoiceDoc['files'];
                        $mimeType = $files[0]->getClientOriginalExtension();
                    }
                    $invoice->documents()->create([
                        'company_id' => Auth::user() ? Auth::user()->company_id : '',
                        'title' => $invoiceDoc['title'],
                        'file' => $path,
                        'file_type' => $mimeType,
                        'description' => $invoiceDoc['description'],
                    ]);

                    $invoiceDoc = Documents::orderBy('id', 'desc')->first();
                }
            }
        }
        if ($request->invoiceItems) {
            foreach ($request->invoiceItems as $invoiceIte) {
                if (array_key_exists('id', $invoiceIte) && array_key_exists('invoice_id', $invoiceIte)) {
                    $invoiceItem = InvoiceItem::updateOrCreate(
                        [
                            'id' => $invoiceIte['id'],
                            'invoice_id' => $invoiceIte['invoice_id'],
                        ],
                        [
                            'company_id' => Auth::user()->company_id,
                            'invoice_id' => $id,
                            'product_id' => $invoiceIte['product_id'],
                            'item_name' => $invoiceIte['item_name'],
                            'currency' => $invoiceIte['currency'],
                            'unit_price' => $invoiceIte['unit_price'],
                            'quantity' => $invoiceIte['quantity'],
                            'total' => $invoiceIte['total'],
                        ]
                    );

                    $currentURL = url()->current();
                    $slice = Str::after($currentURL, '8000');

                    $module = [
                        'message' => '{' . $invoiceItem->id  . '}',
                        'module' => $invoiceItem,
                        'activity' => 'Update',
                        'type' => 'erp',
                        'path' => $slice,
                    ];

                    $this->logable($module);
                } else {
                    $invoiceItem = InvoiceItem::updateOrCreate([
                        'company_id' => Auth::user()->company_id,
                        'invoice_id' => $id,
                        'product_id' => $invoiceIte['product_id'],
                        'item_name' => $invoiceIte['product_name'],
                        'currency' => $invoiceIte['currency'],
                        'unit_price' => $invoiceIte['unit_price'],
                        'quantity' => $invoiceIte['quantity'],
                        'total' => $invoiceIte['total']
                    ]);
                };
            };
        }

        return Redirect::route('customers.show', $request->customer_id)->with('success', 'Invoice update successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function deleteInvoice($cid, $id)
    {
        $invoiceDel = Invoice::findOrfail($id);
        $invoiceDel->delete();

        $module = [
            'message' => '{' . $invoiceDel->id  . '}',
            'module' => $invoiceDel,
            'activity' => 'Delete',
            'type' => 'erp',
            'path' => null,
        ];

        $this->logable($module);

        return redirect()->back();
    }

    public function destroy($id)
    {
        $customer = Customer::findOrfail($id);
        $customer->delete();

        $module = [
            'message' => '{' . $customer->id  . '}',
            'module' => $customer,
            'activity' => 'Delete',
            'type' => 'erp',
            'path' => null,
        ];

        $this->logable($module);


        return redirect()->route('customers.index');
    }

    public function DeleteDocu($id)
    {

        $documents = Documents::findOrfail($id);
        $documents->delete();

        return redirect()->back();
    }

    public function destroyReview($cid, $id)
    {
        $review = Review::findOrFail($id);
        $review->delete();


        return Redirect::route('customers.show', $cid)->with('success', 'Review Delete Successfully');
    }
    public function delcase($id)
    {
        $delCase = Cases::findOrfail($id);
        $delCase->delete();

        $module = [
            'message' => '{' . $delCase->id  . '}',
            'module' => $delCase,
            'activity' => 'Delete',
            'type' => 'erp',
            'path' => null,
        ];

        $this->logable($module);

        return redirect()->back();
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
        $this->log($request);
    }
}
