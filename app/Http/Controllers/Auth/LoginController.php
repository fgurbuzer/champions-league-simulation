<?php

namespace App\Http\Controllers\Auth;

use App\UserInfo;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use App\User;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    // public function authenticate(Request $request)
    // {
    //     $credentials = $request->only('email', 'password');
    //     $remember = $request->has('remember') ? true : false;

    //     if (Auth::attempt($credentials, $remember)) {
    //         // Authentication passed...

    //         if(Auth::viaRemember())
    //         {
    //             dd("remembered successfully");
    //         }else{
    //             dd("failed to remember");
    //         }

    //         return redirect()->intended('dashboard');
    //     }
    // }

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        //$this->redirectTo = route('project.index');
        //var_dump('test');
        //$api_token = createToken();
        //return redirect()->intended('/');

    }

    public function index()
    {
        $page_title = 'Login';
        return view('auth/login', compact('page_title'));
    }


    public function login(Request $request)
    {


        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        $this->validateLogin($request);

        if($this->guard()->validate($this->credentials($request))) {

            if(Auth::attempt(['email' => $request->email, 'password' => $request->password/*, 'is_activated' => 1*/],$request->has('remember'))) {
                $user = Auth::user();
               /* if (Auth::viaRemember()) {

                }*/

                $user->api_token = createToken();
               // $user->jwt_token = createCubeToken();
                $user->save();
                //$username = Auth::user()->only($this->username());
               //$user_id = User::where($username)->get();

               // $request->session()->push('module_own',User::with('modules')->findOrFail(json_decode($user_id)[0]->id));

                $userinfo = UserInfo::where('user_id', $user->id)->first();
                //session()->push('user_info',$userinfo);
                //Session::put('user_info', $userinfo);
                session()->put('user_info', $userinfo);
/*
                if($user->hasRole('normal-user')){
                    return redirect('/appointments');
                }else if($user->hasRole('instructor')){
                    return redirect('/assignments');
                }else{
                    return redirect('/');
                }*/
                return json_encode($user);
                //return redirect('/');
                //var_dump(json_encode(User::with('modules')->where($username)->modules()));

            }  else {
                $this->incrementLoginAttempts($request);

                return response()->json([
                'error' => 'The provided credentials do not match our records.'
                ], 401);
                /*return back()->withErrors([
                    'email' => 'The provided credentials do not match our records.',
                ])->onlyInput('email');*/
            }
        } else {
            // dd('ok');
            $this->incrementLoginAttempts($request);
            return response()->json([
                'error' => 'The provided credentials do not match our records.'
            ], 401);
           /* return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->onlyInput('email');*/
        }
    }



    public function logout(Request $request)
    {
        // kullanıcının api_token'ını kaldır
        $username = Auth::user()->only($this->username());
        User::where( $username)->update(['api_token' => null]);

        $this->guard()->logout();

        $request->session()->invalidate();

        return $this->loggedOut($request) ?: redirect('/');
    }


}
