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
use Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\Route;

class SchoolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $query;

    public function __construct()
    {
        $this->middleware('auth');
        $this->query = School::query();


    }
    public function cadreAlhamdaniya(){
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2) {
            $count = 1;
            $cadres = School::where('cadre_id', 1)->paginate(20);
            if (request('name') != "") {
                $this->query->where('name', 'LIKE', '%' . request('name') . '%')->paginate(1);

            }
            $query = $this->query->paginate(1);

            if (request('name')) {
                //dd($query);
                return view('cadre.cadre_alhamdaniya', ['cadres' => $query], compact('count'));

            } else {

                //dd($eeee);
                return view('cadre.cadre_alhamdaniya', ['cadres' => $cadres], compact('count'));
            }
        }else{
            return view('404');
        }
    }

    public function cadreBartillah(){
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2) {

        $count = 1;
        $cadres = School::where('cadre_id',2)->paginate(20);
        if(request('name') != "" ) {
            $this->query->where('name', 'LIKE', '%' . request('name') . '%')->paginate(1);

        }
        $query=$this->query->paginate(1);

        if (request('name')){
            return view('cadre.cadre_bartillah',  ['cadres'=>$query],compact('count'));

        }else {
            return view('cadre.cadre_bartillah',  ['cadres'=>$cadres],compact('count'));

        }

        }else{
            return view('404');
        }
    }

    public function cadreQueer(){
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2) {

            $count = 1;
        $cadres = School::where('cadre_id',3)->paginate(20);
        if(request('name') != "" ) {
            $this->query->where('name', 'LIKE', '%' . request('name') . '%')->paginate(1);

        }
        $query=$this->query->paginate(1);

        if (request('name')){
            return view('cadre.cadre_bartillah',  ['cadres'=>$query],compact('count'));

        }else {
            return view('cadre.cadre_queer', ['cadres'=>$cadres],compact('count'));

        }
        }else{
            return view('404');
        }
    }

    public function cadrebackup()
    {
//        Log::info($this->Input['UserId'] );
        //dd('ewfwef');
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2) {

            $sourcePath = storage_path('app/exports/schools.csv');
        $destinationPath = storage_path('app/exports/');
        // Check if the destination directory exists; create it if not
        if (!File::isDirectory($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true, true);
        }

        //$table = School::all();

            $table = DB::select("
            SELECT *
            FROM`schools`
            ");

        $filename = "schools.csv";
        $handle = fopen($destinationPath . $filename, 'w+');
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

        fputcsv($handle, array('اسم المدرسة','النوع','الكادر','عدد الطلبة','عدد الشُعب','المدرسة المدمجة','عدد الصفوف','الكادر التعليمي'));

        foreach($table as $row) {
            if($row->id > 1){
                //dd($row);
                $schooltype = School_Type::where('id',$row->school_type_id )->value('name');
                $cadre = Cadre::where('id', $row->cadre_id)->value('name');
                $employee = Employee::where('school_id',$row->id)->count();
                //dd($table[1]->employee->count());
                fputcsv($handle, array($row->name,$schooltype,$cadre,$row->students_number,$row->rows_category_number, $row->integrated_school, $row->row_student_number,$employee));
            }
        }
        File::copy($sourcePath, $destinationPath . $filename);
        fclose($handle);
        $headers = array(
            'Content-Type' => 'text/csv',
        );
        $filePath = storage_path('app/exports/schools.csv'); // Path to your CSV file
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
        //dd(auth()->user());
//        dd(redirect(route('cadre.employee','id',auth()->user()->school_id)));
        if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2){
        $school = School::all();

        $cadres = School::paginate(20);
        $count = 1;



        $al_hamdaniya = $school->where('cadre_id',1)->count();
        $bartillah = $school->where('cadre_id',2)->count();
        $queer = $school->where('cadre_id',3)->count();
        if(request('name') != "" ) {
            $this->query->where('name', 'LIKE', '%' . request('name') . '%')->paginate(1);

        }
        $query=$this->query->paginate(1);

        if (request('name')){
            //dd($query);
            return view ( 'cadre.index', ['count'=>$count,'cadres' => $query, 'al_hamdaniya' => $al_hamdaniya, 'bartillah' => $bartillah, 'queer' => $queer] );

        }else {

            //dd($eeee);
            return view('cadre.index', compact('cadres'), ['count'=>$count,'al_hamdaniya' => $al_hamdaniya, 'bartillah' => $bartillah, 'queer' => $queer]);
        }
        } else {
            return view('404');
        }
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2  ) {

            $schoolTypes = School_Type::all();
            $cadres = Cadre::all();

            return view('cadre.cadre_create', ['schoolTypes' => $schoolTypes, 'cadres' => $cadres]);
        }else{
            return view('404');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2  ) {

            //dd($request);
        $attributes = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'school_type_id' => 'required|in:1,2,3',
            'cadre_id' => 'required|in:1,2,3',
            'students_number' => 'required|numeric',
            'rows_category_number' => 'required|numeric',
            'integrated_school' => 'required|string|max:255',
            'row_student_number' => 'required|numeric',

        ]);
        $cadre = new School();
        $cadre->name = $request->name;
        $cadre->school_type_id = $request->school_type_id;
        $cadre->cadre_id = $request->cadre_id;
        $cadre->students_number = $request->students_number;
        $cadre->rows_category_number = $request->rows_category_number;
        $cadre->integrated_school = $request->integrated_school;
        $cadre->row_student_number = $request->row_student_number;

        $cadre->save();
        session()->flash('flash_icon', 'success');
        session()->flash('flash_message', 'تم اضافة المدرسة بنجاح');
        //return response()->json(['status' => 'success']);

        return redirect(route('cadre.create'));
        }else{
            return view('404');
        }


    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //if (auth()->user()->status == 1) {
        //$id = decrypt($id);
            //dd(date('Yd-m-Y-H-i-s'));
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2  ) {

            $cadre = Cadre::findOrFail($id);


            return view('cadre.cadre_show', ['cadre' => $cadre]);
        }else{
            return view('404');
        }
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2 || auth()->user()->school_id != 1 && $id == auth()->user()->school_id  ){
        $cadre = School::findOrFail($id);
        //dd($cadre);
        $schoolTypes = School_Type::all();
        $cadres = Cadre::all();


        return view('cadre.cadre_edit', ['cadre' => $cadre,'cadres' => $cadres, 'schoolTypes'=>$schoolTypes]);
        }else{
            return  view('404');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2 || auth()->user()->school_id != 1 && $id == auth()->user()->school_id  ){

            $attributes = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'school_type_id' => 'required|in:1,2,3',
            'cadre_id' => 'required|in:1,2,3',
            'students_number' => 'required|numeric',
            'rows_category_number' => 'required|numeric',
            'integrated_school' => 'required|string|max:255',
            'row_student_number' => 'required|numeric',

        ]);
        $cadre = School::findOrFail($id);
        $cadre->name = $request->name;
        $cadre->school_type_id = $request->school_type_id;
        $cadre->cadre_id = $request->cadre_id;
        $cadre->students_number = $request->students_number;
        $cadre->rows_category_number = $request->rows_category_number;
        $cadre->integrated_school = $request->integrated_school;
        $cadre->row_student_number = $request->row_student_number;

        $cadre->update();
        return redirect(route('cadre.index'));
        }else{
            return  view('404');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //$cadre = School::findOrFail($id);
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2  ){

        School::destroy($id);
        session()->flash('flash_icon', 'success');
        session()->flash('flash_message', 'تم مسح المدرسة بنجاح');
        return response()->json(['status' => 'success']);
        }else{
            return  view('404');
        }


    }
}
