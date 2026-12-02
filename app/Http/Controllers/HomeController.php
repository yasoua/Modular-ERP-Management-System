<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $employee = Employee::all();
        if(auth()){
        if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2 ){
            return view('dashboard');
        }else {
            //$id = auth()->user()->id;
            //$employee = Employee::all();
            $school_id = auth()->user()->school_id;
            $school = School::findOrfail($school_id);
            $cadre_employees = $employee
                ->where('school_id', $school_id);
            $nisab_school_employees = $employee
                ->where('nisab_school_complement_id', '!=' ,1);

            //dd($nisab_school_employees);

        return view('employee.index',['nisab_school_employees'=>$nisab_school_employees,"cadre_employees"=>$cadre_employees, 'school'=>$school] );
        }

        }else{
            return view('404');
        }
    }
}
