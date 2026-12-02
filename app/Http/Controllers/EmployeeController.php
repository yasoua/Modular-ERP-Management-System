<?php

namespace App\Http\Controllers;

use App\Models\Cadre;
use App\Models\Career_title;
use App\Models\ChangStatus;
use App\Models\Employee;
use App\Models\School;
use App\Models\School_Type;
use App\Models\Specialist;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $query;

    public function __construct()
    {
        $this->middleware('auth');
        $this->query = Employee::query();


    }

    public function cadreEmployee($id)
    {
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2) {
            $employee = Employee::all();

        $school = School::findOrfail($id);

        $school_id = $school->id;

        $cadre_employees = $employee
            ->where('school_id', $school_id);
        $nisab_school_employees = $employee
            ->where('nisab_school_complement_id', '!=', 1);

        return view('employee.index', ['nisab_school_employees' => $nisab_school_employees, "cadre_employees" => $cadre_employees, 'school' => $school]);
    }else{
            return view('404');
        }

    }

    public function backup()
    {
//        Log::info($this->Input['UserId'] );
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2) {

            $sourcePath = storage_path('app/exports/employees.csv');
            $destinationPath = storage_path('app/exports/');
            // Check if the destination directory exists; create it if not
            if (!File::isDirectory($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true, true);
            }

            //$table = School::all();

            $table = DB::select("
            SELECT *
            FROM`employees`
            ");

            $filename = "employees.csv";
            $handle = fopen($destinationPath . $filename, 'w+');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, array('الاسم الرباعي واللقب', 'الجنس', 'تاريخ التولد', 'العنوان', 'الهاتف', 'الايميل', 'الحالة الاجتماعية', 'العنوان الوظيفي', 'الاختصاص الوظيفي', 'الشهادة', 'تاريخ التوظيف الاول', 'تاريخ التوظيف في المدرسة الحالية', 'المدرسة السابقة', 'المدرسة الحالية', 'عدد ايام الدوام', 'مدرسة تكملة النصاب', 'عدد ايام تكملة النصاب', 'الحالة'));

            foreach ($table as $row) {
                //dd($row->name);
                //dd($row);
                $gender = [];
                if ($row->gender == 1) {
                    $gender[0] = 'ذكر';
                } else {
                    $gender[] = 'انثى';
                }

                $gender = $gender[0];
                //dd($gender);

                $marital_status = [];
                if ($row->marital_status == 1) {
                    $marital_status[0] = 'متزوج/ة';
                } elseif ($row->marital_status == 2) {
                    $marital_status[0] = 'اعزب/عزباء';
                } elseif ($row->marital_status == 3) {
                    $marital_status[0] = 'مطلق/ة';
                } else {
                    $marital_status[0] = 'ارمل/ة';
                }
                $marital_status = $marital_status[0];
                //dd($marital_status);

                $educational_certificate = [];
                if ($row->educational_certificate == 1) {
                    $educational_certificate[0] = 'بكالوريوس';
                } elseif ($row->educational_certificate == 2) {
                    $educational_certificate[0] = 'دبلوم عالي';
                } elseif ($row->educational_certificate == 3) {
                    $educational_certificate[0] = 'ماجستير';
                } else {
                    $educational_certificate[0] = 'دكتوراه';
                }
                $educational_certificate = $educational_certificate[0];


                $career_title = Career_title::where('id', $row->career_title_id)->value('name');

                $specialist = Specialist::where('id', $row->specialist_id)->value('name');
                $last_school = School::where('id', $row->last_school_employment_id)->value('name');
                $current_school = School::where('id', $row->school_id)->value('name');
                $nisab_school = School::where('id', $row->nisab_school_complement_id)->value('name');
                $status = Status::where('id', $row->status_id)->value('name');
                //dd($status);
                //dd($table[1]->employee->count());
                fputcsv($handle, array($row->first_name, $gender, $row->birth_date, $row->address, $row->phone, $row->email, $marital_status, $career_title, $specialist, $educational_certificate, $row->first_employment_date, $row->current_school_employment_date, $last_school, $current_school, $row->school_working_days, $nisab_school, $row->nisab_school_working_days, $status));

            }
            File::copy($sourcePath, $destinationPath . $filename);
            fclose($handle);
            $headers = array(
                'Content-Type' => 'text/csv',
            );
            $filePath = storage_path('app/exports/employees.csv'); // Path to your CSV file
//return redirect()->back();
            //response()->json(['status' => 'success']);
            return response()->download($destinationPath . $filename, $filename, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename=' . $filename,
            ]);
        }else{
            return view('404');
        }

    }


    public function index()
    {
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2) {

            $employees = Employee::all();
            if (request('first_name') != "") {
                $this->query->where('first_name', 'LIKE', '%' . request('first_name') . '%')->paginate(1);

            }
            $query = $this->query->paginate(5);

            if (request('first_name')) {
                return view('employee.allEmployee', ['employees' => $query]);

            } else {
                return view('employee.allEmployee', ['employees' => $employees]);

            }
        }else{
            return view('404');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
//        $school = School::all();
        /*if(auth()->user()->school_id == 1){
            $school = School::where('cadre_id',1)->get();
            //dd($school[0]->name);
        }*/
//        dd(auth()->user()->school_id);
//        $school = School::where('id', auth()->user()->school_id);
        //$none_nisab = [];
        $status = Status::all();
        $none_nisab = $status->whereIn('id', [1,4])->all();
        //$none_nisab = $status->where('id',4);

        //dd($status->id);
        $careertitle = Career_title::all();
        $spichalist = Specialist::all();


        if(auth()->user()->role->name == 'مدير' || auth()->user()->role->name == 'مسوؤل'){
            $school = School::all();
            return view('employee.employee_create', ['spichalist'=>$spichalist,'careertitle'=>$careertitle,'currentschool'=>$school,'lastschool'=>$school,'none_nisab'=>$none_nisab]);

        } else {
            $currentschool = School::findOrfail(auth()->user()->school_id);
            $lastschool = School::all();

            return view('employee.employee_create', ['spichalist'=>$spichalist,'careertitle'=>$careertitle,'currentschool' => $currentschool, 'lastschool' => $lastschool, 'none_nisab' => $none_nisab]);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //$request->first_name = 'gedgbed';
//dd($request);
        $status = $request->input('status_id');
        if ($status == 1){
            $request->merge([
                'nisab_school_complement_id' => "1",
                'nisab_school_working_days' => "0",
                'school_working_days' => "5",
            ]);
        }

        $validationRules = [
            // Add your existing validation rules here
            'first_name' => 'required|unique:employees,first_name|max:255',
            'father_name' => 'nullable|string|max:255',
            'sure_name' => 'nullable|string|max:255',
            'gender' => 'required|in:1,0',
            'birth_date' => 'required|date',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:255', // Adjust the max length as needed
            'email' => 'nullable|email|max:255',
            'marital_status' => 'required|in:1,2,3,4', // Assuming marital_status is an integer field
            'status_id' => 'required|in:1,4',
            'career_title_id' => 'required|in:1,2,3,4,5,6,7,8',
            'specialist_id'=> 'required|in:1,2,3,4,5,6,7,8,9,10,11,12,13,14',
            //'last_last_school_id'=> 'nullable|max:255',
            'educational_certificate' => 'required|in:1,2,3,4',
            'first_employment_date' => 'required|date',
            'current_school_employment_date' => 'required|date',

            'last_school_employment_id' => 'required|numeric',
            'school_id' => 'required|numeric',
        ];
        if ($request->status_id == 1) {
            $validationRules['school_working_days'] = 'required|in:5';
            $validationRules['nisab_school_working_days'] = 'required|in:0';
            $validationRules['nisab_school_complement_id'] = 'required|in:1';

            // Add more rules as needed...
        }else{
            $validationRules['school_working_days'] = 'required|string|max:255';
            $validationRules['nisab_school_working_days'] = 'required|string|max:255';
            $validationRules['nisab_school_complement_id'] = 'required|string|max:255';
        }
        $request->validate($validationRules);

        if ($request->status_id == 4) {
            if ($request->school_working_days != 0 && $request->school_working_days + $request->nisab_school_working_days != 5 && $request->nisab_school_working_days != 0) {
                session()->flash('error_count', 'يجب ان يكون مجموع الحقلين = 5');
                session()->flash('flash_icon', 'error');
                session()->flash('flash_message', 'حدث خطا');
                $request->flash();
                return redirect(route('employee.create'));
            }
        }



        //dd($request);
        $employee = new Employee();
        $employee->first_name = $request->first_name;
       /* $employee->father_name = $request->father_name;
        $employee->sure_name = $request->sure_name;*/
        $employee->gender = $request->gender;
        $employee->birth_date = $request->birth_date;
        $employee->address = $request->address;
        $employee->phone = $request->phone;
        $employee->email = $request->email;
        $employee->marital_status = $request->marital_status;
        $employee->career_title_id = $request->career_title_id;
        $employee->specialist_id = $request->specialist_id;
        $employee->educational_certificate = $request->educational_certificate;
        $employee->first_employment_date = $request->first_employment_date;
        $employee->current_school_employment_date = $request->current_school_employment_date;
        $employee->last_school_employment_id = $request->last_school_employment_id;
        $employee->school_id = $request->school_id;
        $employee->status_id =  $request->status_id;

        if ($request->status_id == 1){
            $employee->nisab_school_complement_id = 1;

            $employee->school_working_days =  5;
            $employee->nisab_school_working_days =  0;

        } else{
            $employee->nisab_school_complement_id = $request->nisab_school_complement_id;
            $employee->school_working_days = $request->school_working_days;
            $employee->nisab_school_working_days = $request->nisab_school_working_days;

//        redirect(route('cadre.employee','id',auth()->user()->school_id)) this work

                /*$employee->save();
                session()->flash('flash_icon', 'success');
                session()->flash('flash_message', 'تم اضافة الموظف بنجاح');
                //return response()->json(['status' => 'success']);
                return redirect(route('employee.create'));*/



        }

            //dd($employee);
        /*if ($attributes-> && intval($employee->school_working_days) + intval($employee->nisab_school_working_days) > 6) {

            $employee->save();
        }*/
        $employee->save();
        session()->flash('flash_icon', 'success');
        session()->flash('flash_message', 'تم اضافة الموظف بنجاح');
        //return response()->json(['status' => 'success']);

//        redirect(route('cadre.employee','id',auth()->user()->school_id)) this work
        if (auth()->user()->role_id != 1 || auth()->user()->role_id != 2){
            return redirect(route('dashboard'));
        }else{

            return redirect(route('employee.create'));
        }

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2 || auth()->user()->school_id != 1 && auth()->user()->school_id == $id) {

            $employee = Employee::findOrfail($id);
//        $employee = Employee::findOrfail($id);
            //dd($employee->marital_status);
            $marital_status = [];
            if ($employee->marital_status == 1) {
                $marital_status[0] = 'متزوج/ة';
            } elseif ($employee->marital_status == 2) {
                $marital_status[0] = 'اعزب/عزباء';
            } elseif ($employee->marital_status == 3) {
                $marital_status[0] = 'مطلق/ة';
            } else {
                $marital_status[0] = 'ارمل/ة';

            }
            $educational_certificate = [];
            if ($employee->educational_certificate == 1) {
                $educational_certificate[0] = 'بكالوريوس';
            } elseif ($employee->educational_certificate == 2) {
                $educational_certificate[0] = 'دبلوم عالي';
            } elseif ($employee->educational_certificate == 3) {
                $educational_certificate[0] = 'ماجستير';
            } else {
                $educational_certificate[0] = 'دكتوراه';

            }
            //dd($educational_certificate);
            return view('employee.employee_show', compact('employee', 'marital_status', 'educational_certificate'));
        }else{
            return view('404');
        }
        }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //dd()
        $school = School::where('id',auth()->user()->school_id)->value('id');
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2 || auth()->user()->school_id != 1 && auth()->user()->school_id == $school) {

            //dd(auth()->user()->role_id != 2);
            $employee = Employee::findOrfail($id);
            if (auth()->user()->role_id != 1 && auth()->user()->role_id != 2) {
                if ($employee->status_id == 2) {
                    session()->flash('flash_icon', 'error');
                    session()->flash('flash_message', 'في انتظار موافقة التربية');
                    request()->flash();
                    return redirect(route('dashboard'));
                }
            }
            //dd($employee->marital_status);
            $marital_status = [];
            if ($employee->marital_status == 1) {
                $marital_status[0] = 'متزوج/ة';
            } elseif ($employee->marital_status == 2) {
                $marital_status[0] = 'اعزب/عزباء';
            } elseif ($employee->marital_status == 3) {
                $marital_status[0] = 'مطلق/ة';
            } else {
                $marital_status[0] = 'ارمل/ة';
            }


            $educational_certificate = [];
            if ($employee->educational_certificate == 1) {
                $educational_certificate[0] = 'بكالوريوس';
            } elseif ($employee->educational_certificate == 2) {
                $educational_certificate[0] = 'دبلوم عالي';
            } elseif ($employee->educational_certificate == 3) {
                $educational_certificate[0] = 'ماجستير';
            } else {
                $educational_certificate[0] = 'دكتوراه';

            }
            $schools = School::all();
            $last_last_school = '';
            if (auth()->user()->role->name == 'مدير' || auth()->user()->role->name == 'مسوؤل') {
                if ($employee->status_id == 2) {
                    $last_last_school = $schools->where('id', $employee->last_last_school_id)->value('name');
                    //$last_last_school = School::whereIn('id',[$employee->last_last_school_id])->get();

                    //dd($last_last_school);
                    // مدرسة التنسيب الجديد
                    $statuses = Status::whereIn('id', [5, 6])->get();

                } else {

                    $statuses = Status::whereIn('id', [1, 3, 4, 7, 8])->get();

                }

            } else {
                if ($employee->status_id == 2) {
                    $statuses = Status::whereIn('id', [2])->get();

                } else {

                    $statuses = Status::whereIn('id', [1, 3, 4, 7, 8])->get();
                }

            }
            //if ()
            $caderTitles = Career_title::all();
            $spichalistesAll = Specialist::all();
            $approvals = ChangStatus::all();
            //$approval = $approvals->where('employee_id',$id)->latest('created_at')->first()->value('status');
//        if($employee->status_id == 2 || $employee->status_id == 3 || $employee->status_id == 4 ){

            $approval = ChangStatus::where('employee_id', $id)->latest('created_at')->first();
            if ($approval == null) {
                $approval = 'لا يوجد';
            } else {

                $approval = $approval->status;
            }
            return view('employee.employee_edit', ['last_last_school' => $last_last_school, 'approval' => $approval, 'spichalistesAll' => $spichalistesAll, 'employee' => $employee, 'schools' => $schools, 'caderTitles' => $caderTitles, 'statuses' => $statuses, 'marital_status' => $marital_status[0], 'educational_certificate' => $educational_certificate[0]]);
        }else{
            return view('404');
        }
  }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $school = School::where('id',auth()->user()->school_id)->value('id');

        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2 || auth()->user()->school_id != 1 && auth()->user()->school_id == $school) {

            $school = School::all();
            //$approval = '';
            $approval = ChangStatus::where('employee_id', $id)->latest('created_at')->first();
            if ($approval == null) {
                $approval = 'لا يوجد';
            } else {

                $approval = $approval->status;
            }


            $status = $request->input('status_id');
            if ($status != 4 && $approval == 'تكملة نصاب') { // اذا لم تكن الحالة تكملة نصاب
                $request->merge([
                    'nisab_school_complement_id' => "1",
                    'nisab_school_working_days' => "0",
                    'school_working_days' => "5",
                ]);
            }
            //dd($request);

            $validationRules = [
                'gender' => 'required|in:1,0',
                'birth_date' => 'required|date',
                'address' => 'required|string|max:255',
                'phone' => 'required|string|max:255', // Adjust the max length as needed
                'email' => 'nullable|email|max:255',
                'marital_status' => 'required|in:1,2,3,4', // Assuming marital_status is an integer field
                'status_id' => 'required|in:1,3,4,5,6,7,8',
                'career_title_id' => 'required|in:1,2,3,4,5,6,7,8',
                'specialist_id' => 'required|in:1,2,3,4,5,6,7,8,9,10,11,12,13,14',
                'educational_certificate' => 'required|in:1,2,3,4',
                'first_employment_date' => 'required|date',
                'current_school_employment_date' => 'required|date',

            ];


            if ($status == 1 || $status == 7 || $status == 8) {
                $request->merge([
                    'nisab_school_complement_id' => "1",
                    'nisab_school_working_days' => "0",
                    'school_working_days' => "5",
                ]);
            }

            //dd($request);
            if ($request->status_id != 4 && $request->status_id == 1 || $request->status_id == 6 || $request->status_id == 7 || $request->status_id == 8) {
                $validationRules['school_working_days'] = 'required|in:5';
                $validationRules['nisab_school_working_days'] = 'required|in:0';
                $validationRules['nisab_school_complement_id'] = 'required|in:1';

                // Add more rules as needed...
            }


            if ($request->status_id == 3 && $request->status_id != 1) { // اذا كانت الحالة تنسيب
                $attributes = $request->validate([
                    'last_school_employment_id' => 'required|numeric',
                    'school_id' => 'required|numeric',
                    'last_last_school_id' => 'required|numeric',
                    //15 validate
                ]);
            }
            if ($request->status_id == 4 || $approval == 'تكملة نصاب' && $request->status_id != 1 && $request->status_id != 6) {  // اذا كانت الحالة تكملة نصاب
                $validationRules['school_working_days'] = 'required|in:1,2,3,4';
                $validationRules['nisab_school_working_days'] = 'required|numeric';
                $validationRules['nisab_school_complement_id'] = 'required|in:1,2,3,4';

            }
            $request->validate($validationRules);

            if ($request->status_id == 4) {
                if ($request->school_working_days + $request->nisab_school_working_days != 5 && $request->school_working_days != 0 && $request->nisab_school_working_days != 0) {
                    session()->flash('error_count', 'يجب ان يكون مجموع الحقلين = 5');
                    session()->flash('flash_icon', 'error');
                    session()->flash('flash_message', 'حدث خطا');
                    $request->flash();
                    return redirect(route('employee.edit', $id));
                }
            } // تاكيد عدد ايام الدوام

            if (auth()->user()->role->name == 'مدير' || auth()->user()->role->name == 'مسوؤل') {
                $attributes = $request->validate([
                    'first_name' => 'required|unique:employees,first_name|max:255',

                    /*'father_name' => 'required|string|max:255',
                    'sure_name' => 'required|string|max:255'*/
                ]);

            } // validate of the names


            $employee = Employee::findOrFail($id);
//dd($request);
            if (auth()->user()->role->name == 'مدير' || auth()->user()->role->name == 'مسوؤل') {
                $employee->first_name = $request->first_name;

            } // اضافة الاسم اذا كان مدير تربية فقط

            $employee->gender = $request->gender;
            $employee->birth_date = $request->birth_date;
            $employee->address = $request->address;
            $employee->phone = $request->phone;
            $employee->email = $request->email;
            $employee->marital_status = $request->marital_status;
            $employee->career_title_id = $request->career_title_id;
            $employee->specialist_id = $request->specialist_id;
            $employee->educational_certificate = $request->educational_certificate;
            $employee->first_employment_date = $request->first_employment_date;
            $employee->current_school_employment_date = $request->current_school_employment_date;

            if ($request->status_id == 1 || $request->status_id == 3 || $request->status_id == 7 || $request->status_id == 8) { // لا يوجد
                $employee->nisab_school_complement_id = 1;
                $employee->school_working_days = 5;
                $employee->nisab_school_working_days = 0;
                $employee->status_id = $request->status_id;


            } else {
                $employee->nisab_school_complement_id = $request->nisab_school_complement_id;
                $employee->school_working_days = $request->school_working_days;
                $employee->nisab_school_working_days = $request->nisab_school_working_days;
            }
            if ($request->status_id == 3) {
                // TODO
                $employee->status_id = 2; // في انتظار الموافقة
                ChangStatus::create([
                    'user_id' => auth()->user()->id,
                    'employee_id' => $employee->id,
                    'school_id' => $request->last_school_employment_id, // المدرسة الحالية قبل التنسيب
                    'action' => 'طلب تنسيب الموظف ' . ' ' . $employee->first_name . ' ' . ' من ' . ' ' . $school->where('id', $request->last_school_employment_id)->value('name') . ' ' . ' الى ' . $school->where('id', $request->school_id)->value('name'),
                    'status' => 'تنسيب',
                    'timestamp' => now(),
                ]);
                // srequest->school_id التنسيب الجديد
                // request->last_school_employment_id  التنسيب القديم
                $employee->last_last_school_id = $request->school_id;
                $employee->last_school_employment_id = $request->last_last_school_id;
                $employee->school_id = $request->last_school_employment_id;
                $employee->nisab_school_complement_id = 1;
                $employee->school_working_days = 5;
                $employee->nisab_school_working_days = 0;
                // if admin aprove this will be the new school
                $employee->update();
                session()->flash('flash_icon', 'success');
                session()->flash('flash_message', 'تم تعديل الموظف بنجاح');
                if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2) {

                    return redirect(route('approval.index'));
                } else {
                    return redirect(route('approval.all', auth()->user()->school_id));
                }
            } // طلب تنسيب

            if ($request->status_id == 4) {
                // TODO
                $employee->status_id = 2; // في انتظار الموافقة
                ChangStatus::create([
                    'user_id' => auth()->user()->id,
                    'employee_id' => $employee->id,
                    'school_id' => $employee->school_id,
                    'status' => 'تكملة نصاب',
                    'action' => 'طلب تكملة نصاب الموظف ' . ' ' . $employee->first_name . ' ' . ' في ' . ' ' . $school->where('id', $request->nisab_school_complement_id)->value('name'),
                    'timestamp' => now(),
                ]);
                /* $employee->last_last_school_id = $request->last_last_school_id;
                 $employee->last_school_employment_id = $request->last_school_employment_id;
                 $employee->school_id = $request->school_id;*/
                $employee->nisab_school_complement_id = $request->nisab_school_complement_id;
                $employee->school_working_days = $request->school_working_days;
                $employee->nisab_school_working_days = $request->nisab_school_working_days;
                $employee->update();
                session()->flash('flash_icon', 'success');
                session()->flash('flash_message', 'تم تعديل الموظف بنجاح');
                if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2) {

                    return redirect(route('approval.index'));
                } else {
                    return redirect(route('approval.all', auth()->user()->school_id));
                }
            }   //طلب تكملة نصاب

            if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2) {
                //$approvals = ChangStatus::all();
                //$approval = $approvals->where('employee_id',$id)->value('status');

                if ($request->status_id == 5 && $approval == 'تنسيب') {  // تمت الموافقة
                    // TODO
                    //dd($request);
                    $employee->status_id = 1; // لا يوجد
                    ChangStatus::create([
                        'user_id' => auth()->user()->id,
                        'employee_id' => $employee->id,
                        'school_id' => $request->school_id, // المدرسة الحالية بعد التنسيب
                        'action' => 'تمت الموافقة على تنسيب ' . ' ' . $employee->first_name . ' ' . ' من ' . ' ' . $school->where('id', $request->last_school_employment_id)->value('name') . ' ' . ' الى ' . $school->where('id', $request->school_id)->value('name'),
                        'status' => 'تمت الموافقة',
                        'timestamp' => now(),
                    ]);
                    // srequest->school_id التنسيب الجديد
                    // request->last_school_employment_id  التنسيب القديم
                    //$employee->last_last_school_id = $request->school_id;
                    $employee->last_school_employment_id = $request->last_school_employment_id;
                    $employee->school_id = $request->school_id;
                    $employee->nisab_school_complement_id = 1;
                    $employee->school_working_days = 5;
                    $employee->nisab_school_working_days = 0;
                    // if admin aprove this will be the new school
                    $employee->update();
                    session()->flash('flash_icon', 'success');
                    session()->flash('flash_message', 'تم تنسيب الموظف بنجاح');

                    return redirect(route('approval.index'));
                }

                if ($request->status_id == 6 && $approval == 'تنسيب') {  // رفض
                    // TODO
                    //dd($request);
                    $employee->status_id = 1; // لا يوجد
                    ChangStatus::create([
                        'user_id' => auth()->user()->id,
                        'employee_id' => $employee->id,
                        'school_id' => $employee->school_id, // المدرسة الحالية بعد الرفض هي نفسها
                        'action' => 'تم رفض تنسيب الموظف ' . ' ' . $employee->first_name . ' ' . ' من ' . ' ' . $school->where('id', $employee->school_id)->value('name') . ' ' . ' الى ' . $school->where('id', $employee->last_last_school_id)->value('name'),
                        'status' => 'رفض التنسيب',
                        'timestamp' => now(),
                    ]);
                    // srequest->school_id التنسيب الجديد
                    // request->last_school_employment_id  التنسيب القديم
                    //$employee->last_last_school_id = $request->school_id;
                    $last = $employee->last_school_employment_id;
                    $same = $employee->school_id;
                    $employee->last_school_employment_id = $last;
                    $employee->school_id = $same;
                    // if admin aprove this will be the new school
                    $employee->update();
                    session()->flash('flash_icon', 'success');
                    session()->flash('flash_message', 'تم رفض تنسيب الموظف بنجاح');

                    return redirect(route('approval.index'));
                }

                if ($request->status_id == 6 && $approval == 'تكملة نصاب') {
                    // TODO
                    //dd();
                    $last_nisab = $request->last_nisab_school_id;
                    $employee->status_id = 1; // رفض
                    ChangStatus::create([
                        'user_id' => auth()->user()->id,
                        'employee_id' => $employee->id,
                        'school_id' => $employee->school_id,
                        'status' => 'رفض تكملة نصاب',
                        'action' => 'تم رفض تكملة نصاب الموظف ' . ' ' . $employee->first_name . ' ' . ' في ' . ' ' . $school->where('id', $last_nisab)->value('name'),
                        'timestamp' => now(),
                    ]);
                    /* $employee->last_last_school_id = $request->last_last_school_id;
                     $employee->last_school_employment_id = $request->last_school_employment_id;
                     $employee->school_id = $request->school_id;*/
                    $employee->nisab_school_complement_id = 1;
                    $employee->school_working_days = 5;
                    $employee->nisab_school_working_days = 0;
                    $employee->update();
                    session()->flash('flash_icon', 'success');
                    session()->flash('flash_message', 'تم تعديل الموظف بنجاح');
                    if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2) {

                        return redirect(route('approval.index'));
                    }
                }

                if ($request->status_id == 5 && $approval == 'تكملة نصاب') {
                    // TODO
                    //dd($request);
                    $employee->status_id = 4; // الموافقة على تكملة النصاب
                    $nisab = $request->nisab_school_complement_id;

                    ChangStatus::create([
                        'user_id' => auth()->user()->id,
                        'employee_id' => $employee->id,
                        'school_id' => $employee->school_id,
                        'status' => 'تكملة نصاب',
                        'action' => 'تمت الموافقة على تكملة نصاب الموظف ' . ' ' . $employee->first_name . ' ' . ' في ' . ' ' . $school->where('id', $nisab)->value('name'),
                        'timestamp' => now(),
                    ]);
                    /* $employee->last_last_school_id = $request->last_last_school_id;
                     $employee->last_school_employment_id = $request->last_school_employment_id;
                     $employee->school_id = $request->school_id;*/
                    $employee->nisab_school_complement_id = $nisab;
                    $employee->school_working_days = $request->school_working_days;
                    $employee->nisab_school_working_days = $request->nisab_school_working_days;
                    $employee->update();
                    session()->flash('flash_icon', 'success');
                    session()->flash('flash_message', 'تم تعديل الموظف بنجاح');
                    if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2) {

                        return redirect(route('approval.index'));
                    }
                }


            }  // موافقات ورفض


            $employee->update();
            //dd($employee->update());
            session()->flash('flash_icon', 'success');
            session()->flash('flash_message', 'تم تعديل الموظف بنجاح');
            return redirect(route('employee.edit', $id));
        }else{
            return view('404');
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2 ) {
            Employee::destroy($id);
            session()->flash('flash_icon', 'success');
            session()->flash('flash_message', 'تم مسح الموظف بنجاح');
            return response()->json(['status' => 'success']);
        }else{
            return view('404');
        }
    }
}
