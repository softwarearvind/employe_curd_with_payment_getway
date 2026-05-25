<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Razorpay\Api\Api;
use App\Models\Salary;
class ControllerEmploye extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
     $departments = Employee::select('department',DB::raw('count(*) as total'))->groupBy('department')->get();
      $salaryData = Employee::select('department',DB::raw('SUM(salary) as total_salary'))->groupBy('department')->get();
    $employees = Employee::latest()->get();
    return view('employee.index',compact('employees','departments','salaryData'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([

            'name'       => 'required',
            'email'      => 'required|email',
            'phone'      => 'required',
            'department' => 'required',
            'salary'     => 'required',
            'address'    => 'required',
            'image'      => 'nullable|image|mimes:jpg,png,jpeg',

        ]);


        // IMAGE
        $imageName = null;

        if($request->hasFile('image'))
        {
            $imageName = time().'.'.$request->image->extension();

            $request->image->move(
                public_path('employees'),
                $imageName
            );
        }


        // ADD + UPDATE
        Employee::updateOrCreate(

            [
                'id' => $request->employee_id
            ],

            [
                'name'       => $request->name,
                'email'      => $request->email,
                'phone'      => $request->phone,
                'department' => $request->department,
                'salary'     => $request->salary,
                'address'    => $request->address,
                'image'      => $imageName,
            ]
        );

        return redirect()->back()->with('success','Employee Saved Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Employee::find($id)->delete();

        return redirect()
                ->back()
                ->with('success',
                'Employee Deleted Successfully');
    }

    public function salaryOrder(Request $request)
{
    $api = new Api(
        env('RAZORPAY_KEY'),
        env('RAZORPAY_SECRET')
    );

    $order = $api->order->create([

        'receipt' => 'salary_'.$request->employee_id,

        'amount' => $request->amount * 100,

        'currency' => 'INR'
    ]);

    return response()->json([

        'order_id' => $order['id'],

        'amount' => $request->amount * 100,

        'key' => env('RAZORPAY_KEY')
    ]);
}

public function salarySuccess(Request $request)
{
    $api = new Api(
        env('RAZORPAY_KEY'),
        env('RAZORPAY_SECRET')
    );

    try {

        $attributes = [

            'razorpay_order_id' =>
            $request->razorpay_order_id,

            'razorpay_payment_id' =>
            $request->razorpay_payment_id,

            'razorpay_signature' =>
            $request->razorpay_signature
        ];

        $api->utility->verifyPaymentSignature($attributes);

        Salary::create([

            'employee_id' => $request->employee_id,

            'amount' => $request->amount,

            'payment_id' => $request->razorpay_payment_id,

            'order_id' => $request->razorpay_order_id,

            'pay_date' => now(),
        ]);

        return response()->json([

            'success' => true,

            'message' => 'Salary Paid Successfully'
        ]);

    } catch (\Exception $e) {

        return response()->json([

            'success' => false,

            'message' => $e->getMessage()
        ]);
    }
}
}
