<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\loggedInUsers;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     *
     * @return \Illuminate\View\View
     */
    public function create(Request $request)
    {
        if ($request->query('withpassword') == 1) {
            return view('auth.login');
        }
        
		return view('auth.facelogincj');
    }

    /**
     * Handle an incoming authentication request.
     *
     * @param  \App\Http\Requests\Auth\LoginRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(LoginRequest $request)
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(getDashboardURL());
    }

    /**
     * Destroy an authenticated session.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->flush();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function checkLogin(Request $request){
        $data = $request->all();
        unset($data['_token']);
        Auth::attempt($data);
        

        if(Auth::check()){

            loggedInUsers::create([
                'user_id' => Auth::user()->id,
                'last_active_time' => Carbon::now()->format('Y-m-d H:i:s'),
                'loggedin_time' => Carbon::now()
            ]);
            
            return redirect(getDashboardURL());
        }
        else{
            return back()->with('error', 'Username or password is wrong!');
        }
    }
}