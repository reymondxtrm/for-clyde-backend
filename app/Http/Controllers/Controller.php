<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

abstract class Controller
{
    public function addEmployee(Request $rq)
    {
        $employee = new Employee();
        $employee->name = $rq->name;
        $employee->age = $rq->age;
        $employee->email = $rq->email;
        $employee->address = $rq->address;
        $employee->save();

        return response(['message' => "success"], 200);
    }
    public function getAllEmployee()
    {
        return Employee::all();
    }
    public function getSingleEmployee(Request $rq)
    {
        return Employee::find($rq->id);
    }
    public function editEmployee(Request $rq, $id)
    {
        $employee = Employee::find($id);
        $employee->name = $rq->name;
        $employee->age = $rq->age;
        $employee->email = $rq->email;
        $employee->address = $rq->address;
        $employee->save();
        return response(['message' => "updating success"], 200);
    }
    public function deleteUser($id)
    {
        $employee = Employee::find($id);
        $employee->delete();
        return response(['message' => "deleting success"], 200);
    }
}
