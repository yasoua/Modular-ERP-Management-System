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
        if (!auth()->check()) {
            return view('404');
        }

        $employee = Employee::all();

        if (in_array(auth()->user()->role_id, [1, 2])) {
            return view('dashboard');
        }

        $schoolId = auth()->user()->school_id;
        $school = School::findOrFail($schoolId);

        $cadreEmployees = $employee->where('school_id', $schoolId);
        $nisabSchoolEmployees = $employee->where('nisab_school_complement_id', '!=', 1);

        return view('employee.index', [
            'nisabSchoolEmployees' => $nisabSchoolEmployees,
            'cadreEmployees' => $cadreEmployees,
            'school' => $school,
        ]);
    }
}
