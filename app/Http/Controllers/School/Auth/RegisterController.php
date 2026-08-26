<?php

namespace App\Http\Controllers\School\Auth;

use Auth;
use App\School;
use App\Http\Requests;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;
use Jrean\UserVerification\Traits\VerifiesUsers;
use Jrean\UserVerification\Facades\UserVerification;
use App\Http\Requests\Front\SchoolFrontRegisterFormRequest;
use Illuminate\Auth\Events\Registered;
use App\Events\SchoolRegistered;
use Illuminate\Support\Str;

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
    use VerifiesUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/thankyou';
    protected $userTable = 'schools';
    protected $redirectIfVerified = '/thankyou';
    protected $redirectAfterVerification = '/thankyou';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('school.guest', ['except' => ['getVerification', 'getVerificationError']]);
    }

    /**
     * Get the guard to be used during registration.
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard()
    {
        return Auth::guard('school');
    }

//    public function register(SchoolFrontRegisterFormRequest $request)
//   {
//        $school = new School();
//        $school->name = $request->input('name');
//        $school->email = $request->input('email');
//        $school->password = bcrypt($request->input('password'));
//        $school->is_active = 0;
//        $school->verified = 0;
//        $school->save();
//        /*         * ******************** */
//        $school->slug = Str::slug($school->name, '-') . '-' . $school->id;
//        $school->update();
        /*         * ******************** */

//        event(new Registered($school));
//        event(new SchoolRegistered($school));
//        $this->guard()->login($school);
//        UserVerification::generate($school);
//        UserVerification::send($school, 'School Verification', config('mail.recieve_to.address'), config('mail.recieve_to.name'));
//        return $this->registered($request, $school) ?: redirect($this->redirectPath());
//    }

    /**
     * Register through EdenEdu's form
     * 
     * @return \Illuminate\Http\Response
     */
    public function register(SchoolFrontRegisterFormRequest $request)
    {
        $school = new School();
        $school->name = $request->input('schoolname');
        $school->deligate = $request->input('deligate');
        $school->phone = $request->input('phone');
        $school->email = $request->input('email');
        $school->password = bcrypt($request->input('pwd'));
        $school->student_enrollments = $request->input('studenroll');
        $school->abn = $request->input('ABN');
        $school->is_active = 0;
        $school->verified = 0;
        $school->save();
        /*         * ******************** */
        $school->slug = Str::slug($school->name, '-') . '-' . $school->id;
        $school->update();
        /*         * ******************** */

        event(new Registered($school));
        event(new SchoolRegistered($school));
        Auth::login($school, true);
        UserVerification::generate($school);
        UserVerification::send($school, 'School Verification', config('mail.recieve_to.address'), config('mail.recieve_to.name'));
        return $this->registered($request, $school) ?: redirect($this->redirectPath());
    }

    /**
     * Show school registration form.
     * 
     * @return \Illuminate\Http\Response
     */
    public function showSchoolRegistrationForm()
    {
        return view('auth.school_register');
    }

}
