<?php

namespace App\Http\Controllers\Job;

use Auth;
use DB;
use Input;
use Redirect;
use Mail;
use Carbon\Carbon;
use App\User;
use App\School;
use App\SchoolMessage;
use App\Helpers\MiscHelper;
use App\Helpers\DataArrayHelper;
use App\Http\Requests;
use Illuminate\Http\Request;
use App\Mail\MessageSendMail;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Http\Controllers\Controller;

class SeekerSendController extends Controller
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
    public function all_messages()
    {
        $messages = SchoolMessage::where('seeker_id', Auth::user()->id)->get();
        $ids = array();
        foreach ($messages as $key => $value) {
            $ids[] = $value->school_id;
        }
        $data['schools'] = School::whereIn('id', $ids)->get();
        return view('seeker.all-messages')->with($data);
    }
    public function append_messages(Request $request)
    {
        $seeker_id = Auth::user()->id;
        $school_id = $request->get('school_id');
        $messages = SchoolMessage::where('school_id', $school_id)->where('seeker_id', $seeker_id)->get();
     
        $seeker = User::where('id', $seeker_id)->first();
        $school = School::where('id', $school_id)->first();
        $search = view("seeker.append-messages", compact('messages', 'seeker', 'school'))->render();
        return $search;
    }



    function submit_message(Request $request)
    {
        $this->validate($request, [
            'message' => 'required',
        ], [
            'message.required' => 'Message is required.',
        ]);
        $message = new SchoolMessage();
        $message->school_id = $request->school_id;
        $message->message = $request->message;
        $message->seeker_id = Auth::user()->id;
        $message->save();
        $school = School::where('id', $request->school_id)->first();
        $user = User::where('id', Auth::user()->id)->first();
        $data['name'] = $school->name;
        $data['email'] = $school->email;
        $data['seeker_name'] = $user->name;

        //Mail::send(new MessageSendMail($data));

        if ($message->save() == true) {
            $arr = array('msg' => 'Your message have successfully been posted. ', 'status' => true);
        }
        return Response()->json($arr);
    }
    function submitnew_message(Request $request)
    {
        $this->validate($request, [
            'message' => 'required',
        ], [
            'message.required' => 'Message is required.',
        ]);
        $message = new SchoolMessage();
        $message->school_id = $request->school_id;
        $message->message = $request->message;
        $message->seeker_id = Auth::user()->id;
        $message->save();
        $school = School::where('id', $request->school_id)->first();
        $user = User::where('id', Auth::user()->id)->first();
        $data['name'] = $school->name;
        $data['email'] = $school->email;
        $data['seeker_name'] = $user->name;

        //Mail::send(new MessageSendMail($data));
        if ($message->save() == true) {
            $messages = SchoolMessage::where('school_id', $request->school_id)->where('seeker_id', Auth::user()->id)->get();
            $seeker = User::where('id', Auth::user()->id)->first();
            $school = School::where('id', $request->school_id)->first();
            $search = view("seeker.appendonly-messages", compact('messages', 'seeker', 'school'))->render();
            return $search;
        }
    }

    public function appendonly_messages(Request $request)
    {
        $seeker_id = Auth::user()->id;
        $school_id = $request->get('school_id');
        $messages = SchoolMessage::where('school_id', $school_id)->where('seeker_id', $seeker_id)->get();
        $seeker = User::where('id', $seeker_id)->first();
        $school = School::where('id', $school_id)->first();
        $search = view("seeker.appendonly-messages", compact('messages', 'seeker', 'school'))->render();
        $data = array();
        $data['html_data'] = $search;
        $data['school_id'] = $school_id;
        return \Response::json($data);
    }
    public function change_message_status(Request $request)
    {
        $school_id = $request->get('sender_id');
        $seeker_id = Auth::user()->id;
        $messages = SchoolMessage::where('school_id', $school_id)->where('seeker_id', $seeker_id)->get();
        if ($messages) {
            foreach ($messages as $key => $value) {
                $message = SchoolMessage::findOrFail($value->id);
                $message->status = 'viewed';
                $message->update();
            }
        }
        echo 'done';
    }
}
