<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::UsersHOME;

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
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        //dd($data);
        if (auth()->user()->role->name == 'مدير') {
//            dd($data);
              $data['pass'] = $data['password'];
              //dd($data);
            return Validator::make($data, [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'pass' => ['nullable', 'string', 'min:8'],
                'role_id' => 'required|in:1,2,3',
                'school_id' => 'nullable|numeric',
                'status' => 'required|in:0,1'
            ]);

        }elseif (auth()->user()->role->name == 'مسوؤل'){
            return Validator::make($data, [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'pass' => ['nullable', 'string', 'min:8', 'confirmed'],
                'role_id' => 'required|in:3',
                'school_id' => 'nullable|numeric',
                'status' => 'required|in:0,1'
            ]);
        }
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        //dd($data);
        if (auth()->user()->role->name == 'مدير' || auth()->user()->role->name == 'مسوؤل' ) {
            $data['pass'] = $data['password'];
            if ($data['role_id'] == 1 || $data['role_id'] == 2){
                $data['school_id'] = 1;
            }

            //dd($data);
            return User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'pass' => $data['pass'],
                'role_id' => $data['role_id'],
                'school_id' => $data['school_id'],
                'status' => $data['status'],
            ]);
        }
    }
}
