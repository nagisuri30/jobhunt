<?php

namespace App\Http\Controllers\School;

use Mail;
use Hash;
use File;
use ImgUploader;
use Auth;
use Validator;
use DB;
use Input;
use Redirect;
use App\Subscription;
use Newsletter;
use App\User;
use App\School;
use App\SchoolMessage;
use App\ApplicantMessage;
use App\Country;
use App\CountryDetail;
use App\JobApplyRejected;
use App\State;
use App\City;
use App\Unlocked_users;
use App\Industry;
use App\FavouriteSchool;
use App\Package;
use App\FavouriteApplicant;
use App\OwnershipType;
use App\JobApply;
use Carbon\Carbon;
use App\Helpers\MiscHelper;
use App\Helpers\DataArrayHelper;
use App\Http\Requests;
use App\Mail\SchoolContactMail;
use App\Mail\ApplicantContactMail;
use App\Mail\JobSeekerRejectedMailable;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Http\Requests\Front\SchoolFrontFormRequest;
use App\Http\Controllers\Controller;
use App\Traits\SchoolTrait;
use App\Traits\Cron;
use Illuminate\Support\Str;

class SchoolController extends Controller
{

    use SchoolTrait;
    use Cron;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('school', ['except' => ['schoolDetail', 'sendContactForm']]);
        $this->runCheckPackageValidity();
    }

    public function index()
    {
        return view('school_home');
    }
    public function school_listing()
    {
        $data['schools']=School::paginate(20);
        return view('school.listing')->with($data);
    }

    public function schoolProfile()
    {
        $countries = DataArrayHelper::defaultCountriesArray();
        $industries = DataArrayHelper::defaultIndustriesArray();
        $ownershipTypes = DataArrayHelper::defaultOwnershipTypesArray();
        $school = School::findOrFail(Auth::guard('school')->user()->id);
        return view('school.edit_profile')
                        ->with('school', $school)
                        ->with('countries', $countries)
                        ->with('industries', $industries)
                        ->with('ownershipTypes', $ownershipTypes);
    }

    public function updateSchoolProfile(SchoolFrontFormRequest $request)
    {
        $school = School::findOrFail(Auth::guard('school')->user()->id);
        /*         * **************************************** */
        if ($request->hasFile('logo')) {
            $is_deleted = $this->deleteSchoolLogo($school->id);
            $image = $request->file('logo');
            $fileName = ImgUploader::UploadImage('school_logos', $image, $request->input('name'), 300, 300, false);
            $school->logo = $fileName;
        }
        /*         * ************************************** */
        $school->name = $request->input('name');
        $school->email = $request->input('email');
        if (!empty($request->input('password'))) {
            $school->password = Hash::make($request->input('password'));
        }
        $school->deligate = $request->input('deligate');
        $school->industry_id = $request->input('industry_id');
        $school->ownership_type_id = $request->input('ownership_type_id');
        $school->description = $request->input('description');
        $school->location = $request->input('location');
        $school->student_enrollments = $request->input('student_enrollments');
        $school->abn = $request->input('abn');
        $school->map = $request->input('map');
        $school->no_of_offices = $request->input('no_of_offices');
        $website = $request->input('website');
        $school->website = (false === strpos($website, 'http')) ? 'http://' . $website : $website;
        $school->no_of_employees = $request->input('no_of_employees');
        $school->established_in = $request->input('established_in');
        $school->fax = $request->input('fax');
        $school->phone = $request->input('phone');
        $school->facebook = $request->input('facebook');
        $school->twitter = $request->input('twitter');
        $school->linkedin = $request->input('linkedin');
        $school->google_plus = $request->input('google_plus');
        $school->pinterest = $request->input('pinterest');
        $school->country_id = $request->input('country_id');
        $school->state_id = $request->input('state_id');
        $school->city_id = $request->input('city_id');
		$school->is_subscribed = $request->input('is_subscribed', 0);
		
        $school->slug = Str::slug($school->name, '-') . '-' . $school->id;
        $school->update();
		/*************************/
		Subscription::where('email', 'like', $school->email)->delete();
		if((bool)$school->is_subscribed)
		{			
			$subscription = new Subscription();
			$subscription->email = $school->email;
			$subscription->name = $school->name;
			$subscription->save();
			/*************************/
			Newsletter::subscribeOrUpdate($subscription->email, ['FNAME'=>$subscription->name]);
			/*************************/
		}
		else
		{
			/*************************/
			Newsletter::unsubscribe($school->email);
			/*************************/
		}

        
        flash(__('School has been updated'))->success();
        return \Redirect::route('school.profile');
    }

    public function addToFavouriteApplicant(Request $request, $application_id, $user_id, $job_id, $school_id)
    {
        $data['user_id'] = $user_id;
        $data['job_id'] = $job_id;
        $data['school_id'] = $school_id;

        $data_save = FavouriteApplicant::create($data);
        flash(__('Job seeker has been added in favorites list'))->success();
        return \Redirect::route('applicant.profile', $application_id);
    }

    public function removeFromFavouriteApplicant(Request $request, $application_id, $user_id, $job_id, $school_id)
    {
        $data['user_id'] = $user_id;
        $data['job_id'] = $job_id;
        $data['school_id'] = $school_id;
        FavouriteApplicant::where('user_id', $user_id)
                ->where('job_id', '=', $job_id)
                ->where('school_id', '=', $school_id)
                ->delete();

        flash(__('Job seeker has been removed from favorites list'))->success();
        return \Redirect::route('applicant.profile', $application_id);
    } 


    public function hireFromFavouriteApplicant(Request $request, $application_id, $user_id, $job_id, $school_id)
    {
        $data['user_id'] = $user_id;
        $data['job_id'] = $job_id;
        $data['school_id'] = $school_id;
        $fev = FavouriteApplicant::where('user_id', $user_id)
                ->where('job_id', '=', $job_id)
                ->where('school_id', '=', $school_id)
                ->first();
        $fev->status = 'hired';
        $fev->update();        

        flash(__('Job seeker has been Hired from favorites list'))->success();
        return \Redirect::route('applicant.profile', $application_id);
    }

    public function removehireFromFavouriteApplicant(Request $request, $application_id, $user_id, $job_id, $school_id)
    {
        $data['user_id'] = $user_id;
        $data['job_id'] = $job_id;
        $data['school_id'] = $school_id;
        $fev = FavouriteApplicant::where('user_id', $user_id)
                ->where('job_id', '=', $job_id)
                ->where('school_id', '=', $school_id)
                ->first();
        $fev->status = null;
        $fev->update();        

        flash(__('Job seeker has been removed from hired list'))->success();
        return \Redirect::route('applicant.profile', $application_id);
    }

    public function schoolDetail(Request $request, $school_slug)
    {
        $school = School::where('slug', 'like', $school_slug)->firstOrFail();
        /*         * ************************************************** */
        $seo = $this->getSchoolSEO($school);
        /*         * ************************************************** */
        return view('school.detail')
                        ->with('school', $school)
                        ->with('seo', $seo);
    }

    public function sendContactForm(Request $request)
    {
        $msgresponse = Array();
        $rules = array(
            'from_name' => 'required|max:100|between:4,70',
            'from_email' => 'required|email|max:100',
            'subject' => 'required|max:200',
            'message' => 'required',
            'to_id' => 'required',
            'g-recaptcha-response' => 'required|captcha',
        );
        $rules_messages = array(
            'from_name.required' => __('Name is required'),
            'from_email.required' => __('E-mail address is required'),
            'from_email.email' => __('Valid e-mail address is required'),
            'subject.required' => __('Subject is required'),
            'message.required' => __('Message is required'),
            'to_id.required' => __('Recieving School details missing'),
            'g-recaptcha-response.required' => __('Please verify that you are not a robot'),
            'g-recaptcha-response.captcha' => __('Captcha error! try again'),
        );
        $validation = Validator::make($request->all(), $rules, $rules_messages);
        if ($validation->fails()) {
            $msgresponse = $validation->messages()->toJson();
            echo $msgresponse;
            exit;
        } else {
            $receiver_school = School::findOrFail($request->input('to_id'));
            $data['school_id'] = $request->input('school_id');
            $data['school_name'] = $request->input('school_name');
            $data['from_id'] = $request->input('from_id');
            $data['to_id'] = $request->input('to_id');
            $data['from_name'] = $request->input('from_name');
            $data['from_email'] = $request->input('from_email');
            $data['from_phone'] = $request->input('from_phone');
            $data['subject'] = $request->input('subject');
            $data['message_txt'] = $request->input('message');
            $data['to_email'] = $receiver_school->email;
            $data['to_name'] = $receiver_school->name;
            $msg_save = SchoolMessage::create($data);
            $when = Carbon::now()->addMinutes(5);
            Mail::send(new SchoolContactMail($data));
            $msgresponse = ['success' => 'success', 'message' => __('Message sent successfully')];
            echo json_encode($msgresponse);
            exit;
        }
    }

    public function sendApplicantContactForm(Request $request)
    {
        $msgresponse = Array();
        $rules = array(
            'from_name' => 'required|max:100|between:4,70',
            'from_email' => 'required|email|max:100',
            'subject' => 'required|max:200',
            'message' => 'required',
            'to_id' => 'required',
        );
        $rules_messages = array(
            'from_name.required' => __('Name is required'),
            'from_email.required' => __('E-mail address is required'),
            'from_email.email' => __('Valid e-mail address is required'),
            'subject.required' => __('Subject is required'),
            'message.required' => __('Message is required'),
            'to_id.required' => __('Recieving applicant details missing'),
            'g-recaptcha-response.required' => __('Please verify that you are not a robot'),
            'g-recaptcha-response.captcha' => __('Captcha error! try again'),
        );
        $validation = Validator::make($request->all(), $rules, $rules_messages);
        if ($validation->fails()) {
            $msgresponse = $validation->messages()->toJson();
            echo $msgresponse;
            exit;
        } else {
            $receiver_user = User::findOrFail($request->input('to_id'));
            $data['user_id'] = $request->input('user_id');
            $data['user_name'] = $request->input('user_name');
            $data['from_id'] = $request->input('from_id');
            $data['to_id'] = $request->input('to_id');
            $data['from_name'] = $request->input('from_name');
            $data['from_email'] = $request->input('from_email');
            $data['from_phone'] = $request->input('from_phone');
            $data['subject'] = $request->input('subject');
            $data['message_txt'] = $request->input('message');
            $data['to_email'] = $receiver_user->email;
            $data['to_name'] = $receiver_user->getName();
            $msg_save = ApplicantMessage::create($data);
            $when = Carbon::now()->addMinutes(5);
            Mail::send(new ApplicantContactMail($data));
            $msgresponse = ['success' => 'success', 'message' => __('Message sent successfully')];
            echo json_encode($msgresponse);
            exit;
        }
    }

    public function postedJobs(Request $request)
    {
        $jobs = Auth::guard('school')->user()->jobs()->paginate(10);
        return view('job.school_posted_jobs')
                        ->with('jobs', $jobs);
    }

    public function listAppliedUsers(Request $request, $job_id)
    {
        $job_applications = JobApply::where('job_id', '=', $job_id)->get();

        return view('job.job_applications')
                        ->with('job_applications', $job_applications);
    }

    public function listHiredUsers(Request $request, $job_id)
    {
        $school_id = Auth::guard('school')->user()->id;
        $user_ids = FavouriteApplicant::where('job_id', '=', $job_id)->where('school_id', '=', $school_id)->where('status','hired')->pluck('user_id')->toArray();
        $job_applications = JobApply::where('job_id', '=', $job_id)->whereIn('user_id', $user_ids)->get();

        return view('job.hired_applications')
                        ->with('job_applications', $job_applications);
    }

    public function listRejectedUsers(Request $request, $job_id)
    {
        $job_applications = JobApplyRejected::where('job_id', '=', $job_id)->get();

        return view('job.job_rejected_users')
                        ->with('job_applications', $job_applications);
    }

    public function listFavouriteAppliedUsers(Request $request, $job_id)
    {
        $school_id = Auth::guard('school')->user()->id;
        $user_ids = FavouriteApplicant::where('job_id', '=', $job_id)->where('school_id', '=', $school_id)->where('status',null)->pluck('user_id')->toArray();
        $job_applications = JobApply::where('job_id', '=', $job_id)->whereIn('user_id', $user_ids)->get();

        return view('job.job_applications')
                        ->with('job_applications', $job_applications);
    }

    public function applicantProfile($application_id)
    {

        $job_application = JobApply::findOrFail($application_id);
        $user = $job_application->getUser();
        $job = $job_application->getJob();
        $school = $job->getSchool();
        $profileCv = $job_application->getProfileCv();

        /*         * ********************************************** */
        $num_profile_views = $user->num_profile_views + 1;
        $user->num_profile_views = $num_profile_views;
        $user->update();
        $is_applicant = 'yes';
        /*         * ********************************************** */
        return view('user.applicant_profile')
                        ->with('job_application', $job_application)
                        ->with('user', $user)
                        ->with('job', $job)
                        ->with('school', $school)
                        ->with('profileCv', $profileCv)
                        ->with('page_title', 'Applicant Profile')
                        ->with('form_title', 'Contact Applicant')
                        ->with('is_applicant', $is_applicant);
    }
    public function rejectApplicantProfile($application_id)
    {

        $job_application = JobApply::findOrFail($application_id);

        $rej = new JobApplyRejected();
        $rej->apply_id = $job_application->id;
        $rej->user_id = $job_application->user_id;
        $rej->job_id = $job_application->job_id;
        $rej->cv_id = $job_application->cv_id;
        $rej->current_salary = $job_application->current_salary;
        $rej->expected_salary = $job_application->expected_salary;
        $rej->salary_currency = $job_application->salary_currency;
        $rej->save();

        $job = $rej->getJob();

        $job_application->delete();
        Mail::send(new JobSeekerRejectedMailable($job,$rej));


        flash(__('Job seeker has been rejected successfully'))->success();
        return \Redirect::route('rejected-users',$job->id);
    }

    public function userProfile($id)
    {

        $user = User::findOrFail($id);
        $profileCv = $user->getDefaultCv();

        /*         * ********************************************** */
        $num_profile_views = $user->num_profile_views + 1;
        $user->num_profile_views = $num_profile_views;
        $user->update();
        /*         * ********************************************** */
        return view('user.applicant_profile')
                        ->with('user', $user)
                        ->with('profileCv', $profileCv)
                        ->with('page_title', 'Job Seeker Profile')
                        ->with('form_title', 'Contact Job Seeker');
    }

    public function schoolFollowers()
    {
        $school = School::findOrFail(Auth::guard('school')->user()->id);
        $userIdsArray = $school->getFollowerIdsArray();
        $users = User::whereIn('id', $userIdsArray)->get();

        return view('school.follower_users')
                        ->with('users', $users)
                        ->with('school', $school);
    }

    public function schoolMessages()
    {
        $school = School::findOrFail(Auth::guard('school')->user()->id);
        $messages = SchoolMessage::where('school_id', '=', $school->id)
                ->orderBy('is_read', 'asc')
                ->orderBy('created_at', 'desc')
                ->get();

        return view('school.school_messages')
                        ->with('school', $school)
                        ->with('messages', $messages);
    }

    public function schoolMessageDetail($message_id)
    {
        $school = School::findOrFail(Auth::guard('school')->user()->id);
        $message = SchoolMessage::findOrFail($message_id);
        $message->update(['is_read' => 1]);

        return view('school.school_message_detail')
                        ->with('school', $school)
                        ->with('message', $message);
    }

    
    public function resume_search_packages()

    {
        //dd('yrdy');
        $data['packages'] = Package::where('package_for', 'cv_search')->get();
        //dd(Auth::guard('school')->user()->cvs_package_id);
        if (Auth::guard('school')->user()->cvs_package_id > 0) {
            $data['success_package'] = Package::findorfail(Auth::guard('school')->user()->cvs_package_id);
        } else {
            $data['success_package'] = '';
        }

        //dd($data['success_package']);
        return view('school_resume_search_packages')->with($data);
    }
    public function unlocked_users()

    {
        $data = array();
        $unlocked_users = Unlocked_users::where('school_id', Auth::guard('school')->user()->id)->first();
        if (null !== ($unlocked_users)) {
            $data['users'] = User::whereIn('id', explode(',', $unlocked_users->unlocked_users_ids))->get();
        }
        //dd($data['users']);

        return view('school.unlocked_users')->with($data);
    }

    public function unlock($user_id)
    {
        $cvsSearch = Auth::guard('school')->user();
        if (null !== ($cvsSearch)) {
            if ($cvsSearch->availed_cvs_ids != '') {

                $newString = $this->addtoString($cvsSearch->availed_cvs_ids, $user_id);
            } else {
                $newString = $user_id;
            }

            $cvsSearch->availed_cvs_ids  = $newString;
            $cvsSearch->availed_cvs_quota += 1;
            $cvsSearch->update();

            $unlock = Unlocked_users::where('school_id', Auth::guard('school')->user()->id)->first();
            if (null !== ($unlock)) {
                $unlock->unlocked_users_ids  = $newString;
                $unlock->update();
            } else {
                $unlock = new Unlocked_users();

                $unlock->school_id  = Auth::guard('school')->user()->id;
                $unlock->unlocked_users_ids  = $newString;
                $unlock->save();
            }
            return redirect()->back();
        } else {
            return redirect('/school-packages');
        }
    }
    function addtoString($str, $item)
    {
        $parts = explode(',', $str);
        $parts[] = $item;

        return implode(',', $parts);
    }

}
