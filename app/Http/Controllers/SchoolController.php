<?php

namespace App\Http\Controllers;

use App\Models\Cadre;
use App\Models\Employee;
use App\Models\School;
use App\Models\School_Type;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class SchoolController extends Controller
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

        $schools = School::all();
        $cadres = School::paginate(20);
        $count = 1;

        $alHamdaniya = $schools->where('cadre_id', 1)->count();
        $bartillah = $schools->where('cadre_id', 2)->count();
        $queer = $schools->where('cadre_id', 3)->count();

        if (request('name')) {
            $query = School::where('name', 'LIKE', '%' . request('name') . '%')->paginate(20);

            return view('cadre.index', [
                'count' => $count,
                'cadres' => $query,
                'alHamdaniya' => $alHamdaniya,
                'bartillah' => $bartillah,
                'queer' => $queer,
            ]);
        }

        return view('cadre.index', compact('cadres'), [
            'count' => $count,
            'alHamdaniya' => $alHamdaniya,
            'bartillah' => $bartillah,
            'queer' => $queer,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        if (!in_array(auth()->user()->role_id, [1, 2])) {
            return view('404');
        }

        $schoolTypes = School_Type::all();
        $cadres = Cadre::all();

        return view('cadre.cadre_create', [
            'schoolTypes' => $schoolTypes,
            'cadres' => $cadres,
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
        if (!in_array(auth()->user()->role_id, [1, 2])) {
            return view('404');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'school_type_id' => 'required|in:1,2,3',
            'cadre_id' => 'required|in:1,2,3',
            'students_number' => 'required|numeric',
            'rows_category_number' => 'required|numeric',
            'integrated_school' => 'required|string|max:255',
            'row_student_number' => 'required|numeric',
        ]);

        $school = School::create($validated);

        session()->flash('flash_icon', 'success');
        session()->flash('flash_message', 'تم اضافة المدرسة بنجاح');

        return redirect(route('cadre.create'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        if (!in_array(auth()->user()->role_id, [1, 2])) {
            return view('404');
        }

        $cadre = Cadre::findOrFail($id);

        return view('cadre.cadre_show', ['cadre' => $cadre]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        if (!in_array(auth()->user()->role_id, [1, 2]) &&
            (auth()->user()->school_id == 1 || auth()->user()->school_id != $id)) {
            return view('404');
        }

        $cadre = School::findOrFail($id);
        $schoolTypes = School_Type::all();
        $cadres = Cadre::all();

        return view('cadre.cadre_edit', [
            'cadre' => $cadre,
            'cadres' => $cadres,
            'schoolTypes' => $schoolTypes,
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
        if (!in_array(auth()->user()->role_id, [1, 2]) &&
            (auth()->user()->school_id == 1 || auth()->user()->school_id != $id)) {
            return view('404');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'school_type_id' => 'required|in:1,2,3',
            'cadre_id' => 'required|in:1,2,3',
            'students_number' => 'required|numeric',
            'rows_category_number' => 'required|numeric',
            'integrated_school' => 'required|string|max:255',
            'row_student_number' => 'required|numeric',
        ]);

        $school = School::findOrFail($id);
        $school->update($validated);

        return redirect(route('cadre.index'));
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

        School::destroy($id);

        session()->flash('flash_icon', 'success');
        session()->flash('flash_message', 'تم مسح المدرسة بنجاح');

        return response()->json(['status' => 'success']);
    }

    /**
     * Get schools for Al-Hamdaniya cadre.
     *
     * @return \Illuminate\View\View
     */
    public function cadreAlhamdaniya()
    {
        if (!in_array(auth()->user()->role_id, [1, 2])) {
            return view('404');
        }

        $count = 1;
        $cadres = School::where('cadre_id', 1)->paginate(20);

        if (request('name')) {
            $query = School::where('name', 'LIKE', '%' . request('name') . '%')->paginate(20);

            return view('cadre.cadre_alhamdaniya', [
                'cadres' => $query,
                'count' => $count,
            ]);
        }

        return view('cadre.cadre_alhamdaniya', [
            'cadres' => $cadres,
            'count' => $count,
        ]);
    }

    /**
     * Get schools for Bartillah cadre.
     *
     * @return \Illuminate\View\View
     */
    public function cadreBartillah()
    {
        if (!in_array(auth()->user()->role_id, [1, 2])) {
            return view('404');
        }

        $count = 1;
        $cadres = School::where('cadre_id', 2)->paginate(20);

        if (request('name')) {
            $query = School::where('name', 'LIKE', '%' . request('name') . '%')->paginate(20);

            return view('cadre.cadre_bartillah', [
                'cadres' => $query,
                'count' => $count,
            ]);
        }

        return view('cadre.cadre_bartillah', [
            'cadres' => $cadres,
            'count' => $count,
        ]);
    }

    /**
     * Get schools for Queer cadre.
     *
     * @return \Illuminate\View\View
     */
    public function cadreQueer()
    {
        if (!in_array(auth()->user()->role_id, [1, 2])) {
            return view('404');
        }

        $count = 1;
        $cadres = School::where('cadre_id', 3)->paginate(20);

        if (request('name')) {
            $query = School::where('name', 'LIKE', '%' . request('name') . '%')->paginate(20);

            return view('cadre.cadre_queer', [
                'cadres' => $query,
                'count' => $count,
            ]);
        }

        return view('cadre.cadre_queer', [
            'cadres' => $cadres,
            'count' => $count,
        ]);
    }

    /**
     * Export schools to CSV and download.
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function cadrebackup()
    {
        if (!in_array(auth()->user()->role_id, [1, 2])) {
            return view('404');
        }

        $sourcePath = storage_path('app/exports/schools.csv');
        $destinationPath = storage_path('app/exports/');

        if (!File::isDirectory($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true, true);
        }

        $table = DB::select('SELECT * FROM schools');

        $filename = 'schools.csv';
        $handle = fopen($destinationPath . $filename, 'w+');
        fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($handle, [
            'اسم المدرسة', 'النوع', 'الكادر', 'عدد الطلبة', 'عدد الشُعب',
            'المدرسة المدمجة', 'عدد الصفوف', 'الكادر التعليمي',
        ]);

        foreach ($table as $row) {
            if ($row->id > 1) {
                $schoolType = School_Type::where('id', $row->school_type_id)->value('name');
                $cadre = Cadre::where('id', $row->cadre_id)->value('name');
                $employeeCount = Employee::where('school_id', $row->id)->count();

                fputcsv($handle, [
                    $row->name, $schoolType, $cadre, $row->students_number,
                    $row->rows_category_number, $row->integrated_school,
                    $row->row_student_number, $employeeCount,
                ]);
            }
        }

        fclose($handle);

        return response()->download($destinationPath . $filename, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename=' . $filename,
        ]);
    }
}
