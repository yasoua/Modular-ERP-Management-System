<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;

class UserSessionController extends Controller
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
     * Show user details.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\View\View
     */
    public function user_show(Request $request)
    {
        if (auth()->user()->status != 1) {
            return view('404');
        }

        $user = User::find($request->id);
        $school = School::where('id', $user->school_id)->get();

        return [$user, $school];
    }

    /**
     * Edit user details.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\View\View
     */
    public function user_edit(Request $request)
    {
        if (auth()->user()->status != 1) {
            return view('404');
        }

        $update = [
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'school_id' => $request->school_id,
            'status' => $request->status,
        ];

        $edit = User::where('id', $request->id)->update($update);

        if ($edit) {
            return [
                'status' => 'ok',
                'success' => true,
                'message' => 'Record updated successfully!',
            ];
        }

        return [
            'status' => 'ok',
            'success' => false,
            'message' => 'Record update failed!',
        ];
    }

    /**
     * Show all users.
     *
     * @return \Illuminate\View\View
     */
    public function ShowUsers()
    {
        if (auth()->user()->role_id != 1) {
            return view('404');
        }

        $users = User::all();

        return view('Users.index', ['users' => $users]);
    }
}
