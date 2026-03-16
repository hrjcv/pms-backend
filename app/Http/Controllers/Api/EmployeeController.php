<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    //get all employess
    public function index()
    {
        return response()->json(Employee::all());
    }

    public function store(Request $request)
    {
        $employee = Employee::create($request->all());

        return response()->json($employee, 201); 
    }

    //Payroll Calculation
    public function payroll($id)
    {
        $emp = Employee::findOrFail($id);

        $hra = $emp->basic_salary * 0.20;
        $pf = $emp->basic_salary * 0.12;
        $tax = $emp->basic_salary * 0.10;

        $gross = $emp->basic_salary + $hra;

        $deductions = $pf + $tax;
        $net = $gross - $deductions;

        return response()->json([
            'name' => $empl->name,
            'designation' => $empl->designation,
            'basic_salary' => $empl->basic_salary,
            'hra' => $hra,
            'pf' => $pf,
            'tax' => $hra,
            'net_salary' => $net


        ]);

    }
}
