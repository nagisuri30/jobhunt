<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\School;
use App\SchoolMessage;
use App\User;
use Image;
use Auth;
use Mail;
use App\Mail\MessageSendSchoolMail;

use Session;
use Illuminate\Support\Facades\Input;
use Validator;
use Illuminate\Support\Facades\Redirect;

class SchoolMessagesController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    private $post_input = 'post_input';
    public function __construct()
    {
        $this->middleware('school');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    function submitnew_message_seeker(Request $request)
    {
        $this->validate($request, [
            'message' => 'required',
        ], [
            'message.required' => 'Message is required.',
        ]);
        $message = new SchoolMessage();
        $message->school_id = Auth::guard('school')->user()->id;
        $message->message = $request->message;
        $message->seeker_id = $request->seeker_id;
        $message->type = 'reply';
        $message->save();

        $school = School::where('id', Auth::guard('school')->user()->id)->first();
        $user = User::where('id', $request->seeker_id)->first();
        $data['name'] = $user->name;
        $data['email'] = $user->email;
        $data['school_name'] = $school->name;

        /*Mail::send(new MessageSendSchoolMail($data));*/
        if ($message->save() == true) {
            $arr = array('msg' => 'Your message have successfully been posted. ', 'status' => true);
        }
        return Response()->json($arr);
    }
    function submit_message(Request $request)
    {
        $this->validate($request, [
            'message' => 'required',
        ], [
            'message.required' => 'Message is required.',
        ]);
        $message = new SchoolMessage();
        $message->school_id = Auth::guard('school')->user()->id;
        $message->message = $request->message;
        $message->seeker_id = $request->seeker_id;
        $message->type = 'reply';
        $message->save();
        
        $school = School::where('id', Auth::guard('school')->user()->id)->first();
        $user = User::where('id', $request->seeker_id)->first();
        $data['name'] = $user->name;
        $data['email'] = $user->email;
        $data['school_name'] = $school->name;

        // Mail::send(new MessageSendSchoolMail($data));
        if ($message->save() == true) {
            $seeker_id = $request->seeker_id;
            $school_id = Auth::guard('school')->user()->id;
            $messages = SchoolMessage::where('school_id', $school_id)->where('seeker_id', $seeker_id)->get();
            $seeker = User::where('id', $seeker_id)->first();
            $school = School::where('id', $school_id)->first();
            $search = view("school.appendonly-messages", compact('messages', 'seeker', 'school'))->render();
            return $search;
        }
    }
    public function all_messages()
    {

        $messages = SchoolMessage::where('school_id', Auth::guard('school')->user()->id)->get();
        $ids = array();
        foreach ($messages as $key => $value) {
            $ids[] = $value->seeker_id;
        }
        $data['seekers'] = User::whereIn('id', $ids)->get();
        return view('school.all-messages')->with($data);
    }
    public function append_messages(Request $request)
    {
        $seeker_id = $request->get('seeker_id');
        $school_id = Auth::guard('school')->user()->id;
        $messages = SchoolMessage::where('school_id', $school_id)->where('seeker_id', $seeker_id)->get();
        $seeker = User::where('id', $seeker_id)->first();
        $school = School::where('id', $school_id)->first();
        $search = view("school.append-messages", compact('messages', 'seeker', 'school'))->render();
        return $search;
    }
    public function appendonly_messages(Request $request)
    {
        $seeker_id = $request->get('seeker_id');
        $school_id = Auth::guard('school')->user()->id;
        $messages = SchoolMessage::where('school_id', $school_id)->where('seeker_id', $seeker_id)->get();
        $seeker = User::where('id', $seeker_id)->first();
        $school = School::where('id', $school_id)->first();
        $search = view("school.appendonly-messages", compact('messages', 'seeker', 'school'))->render();
        $data = array();
        $data['html_data'] = $search;
        $data['seeker_id'] = $seeker_id;
        return \Response::json($data);
    }

    public function change_message_status(Request $request)
    {
        $school_id = Auth::guard('school')->user()->id;
        $seeker_id = $request->get('sender_id');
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
