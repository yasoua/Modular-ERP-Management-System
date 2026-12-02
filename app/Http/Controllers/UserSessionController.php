<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;
use function Laravel\Prompts\password;

class UserSessionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');


    }

    function user_show(Request $request){
        //$user = User::find($request->id);
        //bcrypt($user->password);
        //dd($user->password);
        if (auth()->user()->status == 1) {
            $user = User::find($request->id);
            $school = School::where('id',$user->school_id)->get();
            //dd($school);
            //dd(['user'=>User::find($request->id),'schools'=>School::all()]);
            return [$user,$school];
        }else{
            return view('404');
        }
    }

    function user_edit(Request $request){

        //dd($request);
        if (auth()->user()->status == 1) {
            //
            $update = [
                'name' => $request->name,
                'email'=> $request->email,
                //'password' => $request->password,
                'role_id' => $request->role_id,
                'school_id' => $request->school_id,
                'status' => $request->status,
            ];
            //dd($update);
            $edit = User::where('id', $request->id)->update($update);
            if($edit){
                $response = [
                    'status'=>'ok',
                    'success'=>true,
                    'message'=>'Record updated succesfully!'
                ];
                return $response;
            }else{
                $response = [
                    'status'=>'ok',
                    'success'=>false,
                    'message'=>'Record updated failed!'
                ];
                return $response;

            }
        }else{
            return view('404');
        }
    }

    public function ShowUsers()
    {
        //if (auth()->user()->status == 1) {
        //dd(auth()->user()->role_id == 1);
            if (auth()->user()->role_id == 1) {
                $users = User::all();
//                foreach ($users as $user) {
//                    if ($user->role->name == 'admin') {
//                        $user->role->name = 'مسوؤل';
//                    } else {
//                        $user->role->name = 'مستخدم عادي';
//                    }
//                }


                return view('Users.index', ['users' => $users/*, 'UserType' => $Usertype*/]);
            } else {
                return view('404');

            }
        /*}else{
            return view('404');
        }*/
    }
}
