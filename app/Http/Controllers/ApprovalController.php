<?php

namespace App\Http\Controllers;

use App\Models\ChangStatus;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function __construct(){
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     */
    //protected $query;

   /* public function __construct()
    {
        $this->middleware('auth');
        $this->query = ChangStatus::query();

    }*/
    public function allApproval($id){
        //$approvals = ChangStatus::all();
        //dd(auth()->user()->school_id);
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2 || auth()->user()->school_id != 1 && $id == auth()->user()->school_id  ) {

            $approvals = ChangStatus::where('school_id', $id)->paginate(20);

            return view('approvals.index', compact('approvals'));
        }else{
            return view('404');
        }
    }

    public function index()
    {
        //dd(auth()->user()->school_id);
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2   ) {

            $approvals = ChangStatus::paginate(20);

//dd(now()->addWeeks(2));
            //$cadres = School::paginate(20);

            return view('approvals.index', compact('approvals'));
        }else{
            return view('404');
        }
    }

    public function approverdelete()
    {

        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2 ) {
            $twoWeeksAgo = now()->subWeeks(2);

            ChangStatus::where('created_at', '<', $twoWeeksAgo)->delete();
            session()->flash('flash_icon', 'success');
            session()->flash('flash_message', 'تم مسح الموافقات بنجاح');
            return response()->json(['status' => 'success']);
        }else{
            return view('404');
        }
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('404');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return view('404');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('404');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('404');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        return view('404');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return view('404');
    }
}
