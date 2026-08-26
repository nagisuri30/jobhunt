<?php

namespace App\Http\Requests\Front;

use Auth;
use App\Http\Requests\Request;

class SchoolFrontRegisterFormRequest extends Request
{

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {

        return [
            'schoolname' => 'required|max:150',
            'deligate' => 'required|max:150',
            'phone' => 'required|max:150',
            'email' => 'required|unique:schools,email|email|max:100',
            'pwd' => 'required|confirmed|min:6|max:50',
            'studenroll' => 'required|max:100000',
            'ABN' => 'required|max:150',
            'confirm' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'schoolname.required' => __('Name is required'),
            'deligate.required' => __('Deligate is required'),
            'phone.required' => __('Phone is required'),
            'email.required' => __('Email is required'),
            'email.email' => __('The email must be a valid email address'),
            'email.unique' => __('This Email has already been taken'),
            'pwd.required' => __('Password is required'),
            'pwd.min' => __('The password should be more than 3 characters long'),
            'studenroll.required' => __('Student enrollments is required'),
            'ABN.required' => __('ABN is required'),
            'confirm.required' => __('Please confirm this account is for a registered school'),
            //'g-recaptcha-response.required' => __('Please verify that you are not a robot'),
            //'g-recaptcha-response.captcha' => __('Captcha error! try again later or contact site admin'),
        ];
    }

}
