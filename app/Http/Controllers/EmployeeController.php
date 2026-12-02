<?php

namespace App\Http\Controllers;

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
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        if (!in_array(auth()->user()->role_id, [1, 2])) {
            return view('404');
        }

        $query = Employee::query();

        if (request('first_name')) {
            $query->where('first_name', 'LIKE', '%' . request('first_name') . '%');
            $employees = $query->paginate(5);

            return view('employee.allEmployee', ['employees' => $employees]);
        }

        $employees = Employee::paginate(20);

        return view('employee.allEmployee', ['employees' => $employees]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $statuses = Status::all();
        $noneNisab = $statuses->whereIn('id', [1, 4])->all();
        $careerTitles = Career_title::all();
        $specialists = Specialist::all();

        if (in_array(auth()->user()->role->name, ['مدير', 'مسوؤل'])) {
            $schools = School::all();

            return view('employee.employee_create', [
                'specialists' => $specialists,
                'careerTitles' => $careerTitles,
                'currentSchool' => $schools,
                'lastSchool' => $schools,
                'noneNisab' => $noneNisab,
            ]);
        }

        $currentSchool = School::findOrFail(auth()->user()->school_id);
        $lastSchools = School::all();

        return view('employee.employee_create', [
            'specialists' => $specialists,
            'careerTitles' => $careerTitles,
            'currentSchool' => $currentSchool,
            'lastSchool' => $lastSchools,
            'noneNisab' => $noneNisab,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|unique:employees,first_name|max:255',
            'father_name' => 'nullable|string|max:255',
            'sure_name' => 'nullable|string|max:255',
            'gender' => 'required|in:1,0',
            'birth_date' => 'required|date',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'marital_status' => 'required|in:1,2,3,4',
            'status_id' => 'required|in:1,4',
            'career_title_id' => 'required|in:1,2,3,4,5,6,7,8',
            'specialist_id' => 'required|in:1,2,3,4,5,6,7,8,9,10,11,12,13,14',
            'educational_certificate' => 'required|in:1,2,3,4',
            'first_employment_date' => 'required|date',
            'current_school_employment_date' => 'required|date',
            'last_school_employment_id' => 'required|numeric',
            'school_id' => 'required|numeric',
        ]);

        if ($request->status_id == 1) {
            $validated['nisab_school_complement_id'] = 1;
            $validated['nisab_school_working_days'] = 0;
            $validated['school_working_days'] = 5;
        } else {
            $validated['school_working_days'] = 'required|string|max:255';
            $validated['nisab_school_working_days'] = 'required|string|max:255';
            $validated['nisab_school_complement_id'] = 'required|string|max:255';
        }

        if ($request->status_id == 4) {
            if ($request->school_working_days != 0 &&
                $request->school_working_days + $request->nisab_school_working_days != 5 &&
                $request->nisab_school_working_days != 0) {
                session()->flash('error_count', 'يجب ان يكون مجموع الحقلين = 5');
                session()->flash('flash_icon', 'error');
                session()->flash('flash_message', 'حدث خطا');

                return redirect(route('employee.create'))->withInput();
            }
        }

        $employee = Employee::create($validated);

        session()->flash('flash_icon', 'success');
        session()->flash('flash_message', 'تم اضافة الموظف بنجاح');

        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2) {
            return redirect(route('employee.create'));
        }

        return redirect(route('dashboard'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        if (!in_array(auth()->user()->role_id, [1, 2]) &&
            (auth()->user()->school_id == 1 || auth()->user()->school_id != $id)) {
            return view('404');
        }

        $employee = Employee::findOrFail($id);

        $maritalStatus = $this->getMaritalStatusLabel($employee->marital_status);
        $educationalCertificate = $this->getEducationalCertificateLabel($employee->educational_certificate);

        return view('employee.employee_show', compact(
            'employee',
            'maritalStatus',
            'educationalCertificate'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $schoolId = School::where('id', auth()->user()->school_id)->value('id');

        if (!in_array(auth()->user()->role_id, [1, 2]) &&
            (auth()->user()->school_id == 1 || auth()->user()->school_id != $schoolId)) {
            return view('404');
        }

        $employee = Employee::findOrFail($id);

        if (!in_array(auth()->user()->role_id, [1, 2]) && $employee->status_id == 2) {
            session()->flash('flash_icon', 'error');
            session()->flash('flash_message', 'في انتظار موافقة التربية');

            return redirect(route('dashboard'));
        }

        $maritalStatus = $this->getMaritalStatusLabel($employee->marital_status);
        $educationalCertificate = $this->getEducationalCertificateLabel($employee->educational_certificate);
        $schools = School::all();
        $careerTitles = Career_title::all();
        $specialists = Specialist::all();
        $approvals = ChangStatus::all();

        $lastLastSchool = '';
        $statuses = Status::whereIn('id', [1, 3, 4, 7, 8])->get();

        if (in_array(auth()->user()->role->name, ['مدير', 'مسوؤل'])) {
            if ($employee->status_id == 2) {
                $lastLastSchool = $schools->where('id', $employee->last_last_school_id)->value('name');
                $statuses = Status::whereIn('id', [5, 6])->get();
            }
        } else {
            if ($employee->status_id == 2) {
                $statuses = Status::whereIn('id', [2])->get();
            }
        }

        $approval = ChangStatus::where('employee_id', $id)->latest('created_at')->first();
        $approvalStatus = $approval ? $approval->status : 'لا يوجد';

        return view('employee.employee_edit', [
            'lastLastSchool' => $lastLastSchool,
            'approval' => $approvalStatus,
            'specialists' => $specialists,
            'employee' => $employee,
            'schools' => $schools,
            'careerTitles' => $careerTitles,
            'statuses' => $statuses,
            'maritalStatus' => $maritalStatus,
            'educationalCertificate' => $educationalCertificate,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $schoolId = School::where('id', auth()->user()->school_id)->value('id');

        if (!in_array(auth()->user()->role_id, [1, 2]) &&
            (auth()->user()->school_id == 1 || auth()->user()->school_id != $schoolId)) {
            return view('404');
        }

        $schools = School::all();
        $approval = ChangStatus::where('employee_id', $id)->latest('created_at')->first();
        $approvalStatus = $approval ? $approval->status : 'لا يوجد';

        $status = $request->input('status_id');

        if ($status != 4 && $approvalStatus == 'تكملة نصاب') {
            $request->merge([
                'nisab_school_complement_id' => '1',
                'nisab_school_working_days' => '0',
                'school_working_days' => '5',
            ]);
        }

        $validationRules = [
            'gender' => 'required|in:1,0',
            'birth_date' => 'required|date',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'marital_status' => 'required|in:1,2,3,4',
            'status_id' => 'required|in:1,3,4,5,6,7,8',
            'career_title_id' => 'required|in:1,2,3,4,5,6,7,8',
            'specialist_id' => 'required|in:1,2,3,4,5,6,7,8,9,10,11,12,13,14',
            'educational_certificate' => 'required|in:1,2,3,4',
            'first_employment_date' => 'required|date',
            'current_school_employment_date' => 'required|date',
        ];

        if (in_array($status, [1, 7, 8])) {
            $request->merge([
                'nisab_school_complement_id' => '1',
                'nisab_school_working_days' => '0',
                'school_working_days' => '5',
            ]);
        }

        if (($request->status_id != 4 && $request->status_id == 1) ||
            in_array($request->status_id, [6, 7, 8])) {
            $validationRules['school_working_days'] = 'required|in:5';
            $validationRules['nisab_school_working_days'] = 'required|in:0';
            $validationRules['nisab_school_complement_id'] = 'required|in:1';
        }

        if ($request->status_id == 3) {
            $attributes = $request->validate([
                'last_school_employment_id' => 'required|numeric',
                'school_id' => 'required|numeric',
                'last_last_school_id' => 'required|numeric',
            ]);
        }

        if ($request->status_id == 4 ||
            ($approvalStatus == 'تكملة نصاب' && $request->status_id != 1 && $request->status_id != 6)) {
            $validationRules['school_working_days'] = 'required|in:1,2,3,4';
            $validationRules['nisab_school_working_days'] = 'required|numeric';
            $validationRules['nisab_school_complement_id'] = 'required|in:1,2,3,4';
        }

        $request->validate($validationRules);

        if ($request->status_id == 4) {
            if ($request->school_working_days + $request->nisab_school_working_days != 5 &&
                $request->school_working_days != 0 &&
                $request->nisab_school_working_days != 0) {
                session()->flash('error_count', 'يجب ان يكون مجموع الحقلين = 5');
                session()->flash('flash_icon', 'error');
                session()->flash('flash_message', 'حدث خطا');

                return redirect(route('employee.edit', $id))->withInput();
            }
        }

        $employee = Employee::findOrFail($id);

        if (in_array(auth()->user()->role->name, ['مدير', 'مسوؤل'])) {
            $employee->first_name = $request->first_name;
        }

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

        if (in_array($request->status_id, [1, 3, 7, 8])) {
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
            $employee->status_id = 2;
            ChangStatus::create([
                'user_id' => auth()->user()->id,
                'employee_id' => $employee->id,
                'school_id' => $request->last_school_employment_id,
                'action' => 'طلب تنسيب الموظف ' . $employee->first_name .
                    ' من ' . School::where('id', $request->last_school_employment_id)->value('name') .
                    ' إلى ' . School::where('id', $request->school_id)->value('name'),
                'status' => 'تنسيب',
                'timestamp' => now(),
            ]);
            $employee->last_last_school_id = $request->school_id;
            $employee->last_school_employment_id = $request->last_last_school_id;
            $employee->school_id = $request->last_school_employment_id;
            $employee->nisab_school_complement_id = 1;
            $employee->school_working_days = 5;
            $employee->nisab_school_working_days = 0;
            $employee->update();

            session()->flash('flash_icon', 'success');
            session()->flash('flash_message', 'تم تعديل الموظف بنجاح');

            if (in_array(auth()->user()->role_id, [1, 2])) {
                return redirect(route('approval.index'));
            }

            return redirect(route('approval.all', auth()->user()->school_id));
        }

        if ($request->status_id == 4) {
            $employee->status_id = 2;
            ChangStatus::create([
                'user_id' => auth()->user()->id,
                'employee_id' => $employee->id,
                'school_id' => $employee->school_id,
                'status' => 'تكملة نصاب',
                'action' => 'طلب تكملة نصاب الموظف ' . $employee->first_name .
                    ' في ' . School::where('id', $request->nisab_school_complement_id)->value('name'),
                'timestamp' => now(),
            ]);
            $employee->nisab_school_complement_id = $request->nisab_school_complement_id;
            $employee->school_working_days = $request->school_working_days;
            $employee->nisab_school_working_days = $request->nisab_school_working_days;
            $employee->update();

            session()->flash('flash_icon', 'success');
            session()->flash('flash_message', 'تم تعديل الموظف بنجاح');

            if (in_array(auth()->user()->role_id, [1, 2])) {
                return redirect(route('approval.index'));
            }

            return redirect(route('approval.all', auth()->user()->school_id));
        }

        if (in_array(auth()->user()->role_id, [1, 2])) {
            if ($request->status_id == 5 && $approvalStatus == 'تنسيب') {
                $employee->status_id = 1;
                ChangStatus::create([
                    'user_id' => auth()->user()->id,
                    'employee_id' => $employee->id,
                    'school_id' => $request->school_id,
                    'action' => 'تمت الموافقة على تنسيب ' . $employee->first_name .
                        ' من ' . School::where('id', $request->last_school_employment_id)->value('name') .
                        ' إلى ' . School::where('id', $request->school_id)->value('name'),
                    'status' => 'تمت الموافقة',
                    'timestamp' => now(),
                ]);
                $employee->last_school_employment_id = $request->last_school_employment_id;
                $employee->school_id = $request->school_id;
                $employee->nisab_school_complement_id = 1;
                $employee->school_working_days = 5;
                $employee->nisab_school_working_days = 0;
                $employee->update();

                session()->flash('flash_icon', 'success');
                session()->flash('flash_message', 'تم تنسيب الموظف بنجاح');

                return redirect(route('approval.index'));
            }

            if ($request->status_id == 6 && $approvalStatus == 'تنسيب') {
                $employee->status_id = 1;
                ChangStatus::create([
                    'user_id' => auth()->user()->id,
                    'employee_id' => $employee->id,
                    'school_id' => $employee->school_id,
                    'action' => 'تم رفض تنسيب الموظف ' . $employee->first_name .
                        ' من ' . School::where('id', $employee->school_id)->value('name') .
                        ' إلى ' . School::where('id', $employee->last_last_school_id)->value('name'),
                    'status' => 'رفض التنسيب',
                    'timestamp' => now(),
                ]);
                $employee->update();

                session()->flash('flash_icon', 'success');
                session()->flash('flash_message', 'تم رفض تنسيب الموظف بنجاح');

                return redirect(route('approval.index'));
            }

            if ($request->status_id == 6 && $approvalStatus == 'تكملة نصاب') {
                $employee->status_id = 1;
                ChangStatus::create([
                    'user_id' => auth()->user()->id,
                    'employee_id' => $employee->id,
                    'school_id' => $employee->school_id,
                    'status' => 'رفض تكملة نصاب',
                    'action' => 'تم رفض تكملة نصاب الموظف ' . $employee->first_name .
                        ' في ' . School::where('id', $request->last_nisab_school_id)->value('name'),
                    'timestamp' => now(),
                ]);
                $employee->nisab_school_complement_id = 1;
                $employee->school_working_days = 5;
                $employee->nisab_school_working_days = 0;
                $employee->update();

                session()->flash('flash_icon', 'success');
                session()->flash('flash_message', 'تم تعديل الموظف بنجاح');

                return redirect(route('approval.index'));
            }

            if ($request->status_id == 5 && $approvalStatus == 'تكملة نصاب') {
                $employee->status_id = 4;
                $nisab = $request->nisab_school_complement_id;

                ChangStatus::create([
                    'user_id' => auth()->user()->id,
                    'employee_id' => $employee->id,
                    'school_id' => $employee->school_id,
                    'status' => 'تكملة نصاب',
                    'action' => 'تمت الموافقة على تكملة نصاب الموظف ' . $employee->first_name .
                        ' في ' . School::where('id', $nisab)->value('name'),
                    'timestamp' => now(),
                ]);
                $employee->nisab_school_complement_id = $nisab;
                $employee->school_working_days = $request->school_working_days;
                $employee->nisab_school_working_days = $request->nisab_school_working_days;
                $employee->update();

                session()->flash('flash_icon', 'success');
                session()->flash('flash_message', 'تم تعديل الموظف بنجاح');

                return redirect(route('approval.index'));
            }
        }

        $employee->update();

        session()->flash('flash_icon', 'success');
        session()->flash('flash_message', 'تم تعديل الموظف بنجاح');

        return redirect(route('employee.edit', $id));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        if (!in_array(auth()->user()->role_id, [1, 2])) {
            return view('404');
        }

        Employee::destroy($id);

        session()->flash('flash_icon', 'success');
        session()->flash('flash_message', 'تم مسح الموظف بنجاح');

        return response()->json(['status' => 'success']);
    }

    /**
     * Get employees for a specific cadre/school.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function cadreEmployee($id)
    {
        if (!in_array(auth()->user()->role_id, [1, 2])) {
            return view('404');
        }

        $school = School::findOrFail($id);
        $schoolId = $school->id;

        $employees = Employee::where('school_id', $schoolId)->get();
        $nisabSchoolEmployees = Employee::where('nisab_school_complement_id', '!=', 1)->get();

        return view('employee.index', [
            'nisabSchoolEmployees' => $nisabSchoolEmployees,
            'cadreEmployees' => $employees,
            'school' => $school,
        ]);
    }

    /**
     * Export employees to CSV and download.
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function backup()
    {
        if (!in_array(auth()->user()->role_id, [1, 2])) {
            return view('404');
        }

        $sourcePath = storage_path('app/exports/employees.csv');
        $destinationPath = storage_path('app/exports/');

        if (!File::isDirectory($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true, true);
        }

        $table = DB::select('SELECT * FROM employees');

        $filename = 'employees.csv';
        $handle = fopen($destinationPath . $filename, 'w+');
        fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($handle, [
            'الاسم الرباعي واللقب', 'الجنس', 'تاريخ التولد', 'العنوان', 'الهاتف', 'الايميل',
            'الحالة الاجتماعية', 'العنوان الوظيفي', 'الاختصاص الوظيفي', 'الشهادة',
            'تاريخ التوظيف الاول', 'تاريخ التوظيف في المدرسة الحالية', 'المدرسة السابقة',
            'المدرسة الحالية', 'عدد ايام الدوام', 'مدرسة تكملة النصاب', 'عدد ايام تكملة النصاب', 'الحالة',
        ]);

        foreach ($table as $row) {
            $gender = $row->gender == 1 ? 'ذكر' : 'انثى';

            $maritalStatus = match ($row->marital_status) {
                1 => 'متزوج/ة',
                2 => 'اعزب/عزباء',
                3 => 'مطلق/ة',
                default => 'ارمل/ة',
            };

            $educationalCertificate = match ($row->educational_certificate) {
                1 => 'بكالوريوس',
                2 => 'دبلوم عالي',
                3 => 'ماجستير',
                default => 'دكتوراه',
            };

            $careerTitle = Career_title::where('id', $row->career_title_id)->value('name');
            $specialist = Specialist::where('id', $row->specialist_id)->value('name');
            $lastSchool = School::where('id', $row->last_school_employment_id)->value('name');
            $currentSchool = School::where('id', $row->school_id)->value('name');
            $nisabSchool = School::where('id', $row->nisab_school_complement_id)->value('name');
            $status = Status::where('id', $row->status_id)->value('name');

            fputcsv($handle, [
                $row->first_name, $gender, $row->birth_date, $row->address, $row->phone,
                $row->email, $maritalStatus, $careerTitle, $specialist, $educationalCertificate,
                $row->first_employment_date, $row->current_school_employment_date, $lastSchool,
                $currentSchool, $row->school_working_days, $nisabSchool,
                $row->nisab_school_working_days, $status,
            ]);
        }

        fclose($handle);

        return response()->download($destinationPath . $filename, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename=' . $filename,
        ]);
    }

    /**
     * Get marital status label in Arabic.
     *
     * @param  int  $status
     * @return string
     */
    private function getMaritalStatusLabel($status)
    {
        return match ($status) {
            1 => 'متزوج/ة',
            2 => 'اعزب/عزباء',
            3 => 'مطلق/ة',
            default => 'ارمل/ة',
        };
    }

    /**
     * Get educational certificate label in Arabic.
     *
     * @param  int  $certificate
     * @return string
     */
    private function getEducationalCertificateLabel($certificate)
    {
        return match ($certificate) {
            1 => 'بكالوريوس',
            2 => 'دبلوم عالي',
            3 => 'ماجستير',
            default => 'دكتوراه',
        };
    }
}
