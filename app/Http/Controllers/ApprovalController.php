<?php

namespace App\Http\Controllers;

use App\Models\ChangStatus;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2) {
            $approvals = ChangStatus::paginate(20);

            return view('approvals.index', compact('approvals'));
        }

        return view('404');
    }

    /**
     * Show all approvals for a specific school.
     */
    public function allApproval($id)
    {
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2 || auth()->user()->school_id != 1 && $id == auth()->user()->school_id) {
            $approvals = ChangStatus::where('school_id', $id)->paginate(20);

            return view('approvals.index', compact('approvals'));
        }

        return view('404');
    }

    /**
     * Delete old approval records older than 2 weeks.
     */
    public function approverdelete()
    {
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2) {
            $twoWeeksAgo = now()->subWeeks(2);

            ChangStatus::where('created_at', '<', $twoWeeksAgo)->delete();

            session()->flash('flash_icon', 'success');
            session()->flash('flash_message', 'تم مسح الموافقات بنجاح');

            return response()->json(['status' => 'success']);
        }

        return view('404');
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
