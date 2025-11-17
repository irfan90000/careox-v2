<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use Inertia\Inertia;
use App\Models\Salary;
use App\Models\Lookup;
use App\Models\Payroll;
use App\Models\Employee;
use App\Models\Adjustment;
use Illuminate\Http\Request;
use App\Services\Traits\Sort;
use Illuminate\Support\Str;
use App\Models\Attendences;
use App\Services\Traits\Filter;
use App\Services\Traits\Search;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Redirect;
use Maatwebsite\Excel\Facades\Excel;

use function GuzzleHttp\Promise\all;
use App\Services\Traits\DefaultActiveLog;
use App\Services\Traits\Logger;

class PayrollController extends Controller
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
        $currentURL = url()->current();
        $slice = Str::after($currentURL, '8000');

        $module = [
            'message' => 'grid',
            'module' => 'App\Module\Payroll',
            'activity' => 'View',
            'type' => 'erp',
            'path' => $slice,
        ];
        $this->defaultFun($module);


        $payrolls = Payroll::query();
        $payrolls = $request->get('in_progress') ? $payrolls->orWhere('status', 'in_progress') : $payrolls;
        $payrolls = $request->get('complete') ? $payrolls->where('status', 'complete') : $payrolls;
        $payrolls = $request->get('deleted') ? $payrolls->where('status', 'deleted') : $payrolls;
        $payrolls = $this->search($payrolls, [
            'to',
            'from',
            'total_tax',
            'total_paid',
            'working_days',
            'reference_no',
            'no_of_employees',

        ]);

        if ($request->has('direction')) {
            $columns = $this->sortables($request);
            $payrolls = $this->sort($payrolls, $columns, $request->get('direction'));
        }

        $payrolls =  $payrolls->orderBy('id', 'DESC')->with('salaries.employee', 'payrollStatus')->get();
        // $payrolls = $payrolls->orderBy('id', 'desc')->with('salaries.employee', 'payrollStatus')->paginate(10);

        $payrollStatus = Lookup::where('type', 'payroll_status')->get();
        $employees = Employee::where('is_status', 1)->get();

        $params = $request->all();
        $params['in_progress'] = $request->get('in_progress') == 'true' ? 'true' : '';
        $params['complete'] = $request->get('complete') == 'true' ? 'true' : '';
        $params['deleted'] = $request->get('deleted') == 'true' ? 'true' : '';

        return Inertia::render('Payroll/Index', [
            'params' =>  $params,
            'payrolls' =>  $payrolls,
            'employees' =>  $employees,
            'payrollStatus' =>  $payrollStatus
        ]);
    }
    public function sortables(Request $request)
    {
        $sorts = [];

        foreach ([
            'to',
            'from',
            'total_tax',
            'total_paid',
            'working_days',
            'reference_no',
            'no_of_employees',
        ] as $sort) {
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
        $currentURL = url()->current();
        $slice = Str::after($currentURL, '8000');

        $module = [
            'message' => 'page',
            'module' => 'App\Module\Payroll',
            'activity' => 'Create',
            'type' => 'erp',
            'path' => $slice
        ];
        $this->defaultFun($module);

        return Inertia::render('Payroll/Create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $employees = Employee::whereIn('id', $request->Saleryemployees)->with('attendence')->get();
        $monthYear =  date('Y-m', strtotime($request->from));

        $payroll = new Payroll();
        $payroll->company_id = Auth::user() ? Auth::user()->company_id : 1;
        $payroll->reference_no = $request->reference_no;
        $payroll->from = $request->from;
        $payroll->to = $request->to;
        $payroll->working_days = $request->working_days;
        $payroll->no_of_employees = count($request->Saleryemployees);
        $payroll->status = $request->status;
        $payroll->save();

            $currentURL = url()->current();
            $slice = Str::after($currentURL, '8000');
            $module = [
                'message' => '{' . $payroll->id  .'}',
                'module' => $payroll,
                'activity' => 'Store',
                'type' => 'erp',
                'path' => $slice,
            ];
            $this->logable($module);

        foreach ($employees as $employee) {
            $count = 0;
            $present = 0;
            foreach ($employee->attendence as $attendenceRecord) {
                $date = $attendenceRecord->date;
                $attendnceDate = date('Y-m', strtotime($date));
                $clockIn = $attendenceRecord->clock_in_at;
                $clockOut = $attendenceRecord->clock_out_at;

                if (($attendnceDate ===  $monthYear) && ($clockIn == !null || $clockOut == !null)) {
                    $present = $count + 1;
                    $count = $present;
                }
            }
            if ($present > $request->working_days) {
                $present = $request->working_days;
            }

            $absent = $request->working_days - $present;
            $salaryPerday =  $employee->total_salary / $request->working_days;
            $salaryDeduction = $salaryPerday * $absent;
            $salaryAmount =  $employee->total_salary - $salaryDeduction;

            if ($employee->total_salary > 50000) {
                $taxAmount = $employee->total_salary - 50000;
                $tax = 5 / 100 * $taxAmount;
                $net_total = $salaryAmount - $tax;
            } else {
                $tax = 0.00;
                $net_total =  $salaryAmount;
            }
            if ($net_total < 0) {
                $net_total = 0;
            }

            $payrollSalary = Payroll::latest()->first();
            $total_paid =  $payrollSalary->total_paid;
            $total_tax = $payrollSalary->total_tax;


            if ($payrollSalary == null) {

                $total_paid = 0.00;
                $total_tax = 0.00;
            } else {

                $total_paid =  $payrollSalary->total_paid;
                $total_tax = $payrollSalary->total_tax;
            }

            Payroll::updateOrCreate(
                [
                    'id' => $payroll->id,
                ],
                [
                    'total_tax' =>  $tax + $total_tax,
                    'total_paid' =>  $net_total +  $total_paid,
                ]
            );

            $payroll = Payroll::orderBy('id', 'DESC')->first();

            Salary::updateOrCreate(

                [
                    'company_id' => Auth::user() ? Auth::user()->company_id : '',
                    'payroll_id' => $payroll->id,
                    'employee_id' => $employee->id,
                    'gross' => $employee->total_salary,
                    'tax' => $tax,
                    'date' => $request->to,
                    'net_total' => $net_total,
                    'total_detuction' =>  $salaryDeduction + $tax,
                ]
            );
        }

        return Redirect::route('payrolls.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $employeeSalary = Salary::query();
        $employeeSalary = $this->search($employeeSalary, [
            'net_total',
            'total_detuction',
            'gross',
            'total_detuction',
        ]);

        $employeeSalary = Salary::where('payroll_id', $id)->with('employee', 'adjustments', 'payroll')->get();
      
        return Inertia::render('Payroll/Show', [
            'employeeSalary' => $employeeSalary,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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

        $employees = Employee::whereIn('id', $request->Saleryemployees)->with('attendence')->get();
        $monthYear =  date('Y-m', strtotime($request->from));
        $payrollSalary = Payroll::where('id', $id)->update([
            'total_paid' => 0,
            'total_tax'  => 0
        ]);
        Salary::where('payroll_id', $id)->delete();

        foreach ($employees as $employee) {
            $count = 0;
            $present = 0;

            foreach ($employee->attendence as $attendenceRecord) {
                $date = $attendenceRecord->date;
                $attendnceDate = date('Y-m', strtotime($date));
                $clockIn = $attendenceRecord->clock_in_at;
                $clockOut = $attendenceRecord->clock_out_at;

                if (($attendnceDate ===  $monthYear) && ($clockIn == !null || $clockOut == !null)) {
                    $present = $count + 1;
                    $count = $present;
                }
            }
            if ($present > $request->working_days) {
                $present = $request->working_days;
            }

            $absent = $request->working_days - $present;
            $salaryPerday =  $employee->total_salary / $request->working_days;
            $salaryDeduction = $salaryPerday * $absent;
            $salaryAmount =  $employee->total_salary - $salaryDeduction;

            if ($employee->total_salary > 50000) {
                $taxAmount = $employee->total_salary - 50000;
                $tax = 5 / 100 * $taxAmount;
                $net_total = $salaryAmount - $tax;
            } else {
                $tax = 0.00;
                $net_total =  $salaryAmount;
            }

            $payrollSalary = Payroll::where('id', $id)->first();
            $total_paid =  $payrollSalary->total_paid;
            $total_tax = $payrollSalary->total_tax;

            $payrollSalary->update(
                [
                    'reference_no' => $request->reference_no,
                    'from' =>   $request->from,
                    'to' =>   $request->to,
                    'no_of_employees' =>  count($request->Saleryemployees),
                    'working_days' =>   $request->working_days,
                    'status' =>   $request->status,
                    'total_tax' => $tax + $total_tax,
                    'total_paid' => $net_total +  $total_paid,
                ]
            );


            Salary::updateOrCreate(
                [
                    'payroll_id' => $id,
                    'employee_id' => $employee->id,
                ],
                [
                    'company_id' => Auth::user() ? Auth::user()->company_id : '',
                    'payroll_id' => $id,
                    'employee_id' => $employee->id,
                    'gross' => $employee->total_salary,
                    'tax' => $tax,
                    'date' => $request->to,
                    'net_total' => $net_total,
                    'total_detuction' =>  $salaryDeduction + $tax,
                ]
            );
        }
        return Redirect::route('payrolls.index');
    }

    public function adjustment(Request $request)
    {

        $this->validate($request, [
            'amount' => ['required'],
            'reason' => ['required'],
        ]);

        if ($request->deduction == true) {
            $amount = $request->amount * -1;
        } else {
            $amount = $request->amount;
        }

        Adjustment::updateOrCreate([
            'company_id' => Auth::user() ? Auth::user()->company_id : '',
            'salary_id' => $request->id,
            'amount' => $amount,
            'reason' => $request->reason,
        ]);

        $salary = Salary::where('id', $request->id)->first();

        Salary::updateOrCreate(
            [
                'payroll_id' => $salary->payroll_id,
            ],
            [
                'company_id' => Auth::user() ? Auth::user()->company_id : '',
                'payroll_id' => $salary->payroll_id,
                'employee_id' => $salary->employee_id,
                'net_total' => $salary->net_total + $amount,
            ]
        );

        $payroll = Payroll::where('id', $salary->payroll_id)->first();

        Payroll::updateOrCreate(
            [
                'id' => $payroll->id,
            ],
            [
                'id' => $payroll->id,
                'company_id' => Auth::user() ? Auth::user()->company_id : '',
                'total_paid' => $payroll->total_paid  +  $amount,
            ]
        );


        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $payroll = Payroll::find($id);
        $payroll->delete();

        return redirect()->back();
    }

    public function bankOrderLetter(Request $request, $id)
    {

        $employeeSalaries = Salary::where('payroll_id', $id)->with('employee.account')->get();
        $date = Carbon::now()->format('d M Y');
        $managerName = $request->manager;
        $bankAddress = $request->address;

         $pdf = App::make('dompdf.wrapper');
         $customPaper = array(0,0,650,841.89);
         $pdf->setPaper($customPaper, 'landscape');

        $pdf->loadView('bankorder', [
            'date' => $date,
            'managerName' => $managerName,
            'bankAddress' => $bankAddress,
            'employeeSalaries' => $employeeSalaries,

          ]);
        return $pdf->download('Bank_order_letter.pdf');
    }
    public function deleteSalary($id)
    {
        Salary::find($id)->delete();
        return redirect()->back();
    }
}
