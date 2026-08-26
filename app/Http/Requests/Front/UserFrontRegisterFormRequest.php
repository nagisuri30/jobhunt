<?php

namespace App\Http\Requests\Front;

use Auth;
use App\Http\Requests\Request;

class UserFrontRegisterFormRequest extends Request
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
            'name' => 'required|max:150',
            'email' => 'required|unique:users,email|email|max:100',
            'phone' => 'required|max:150',
            'vitrego' => 'required|max:150',
            'id_photo' => 'required',
            //'id_photo' => 'image',
            'pwd' => 'required|confirmed|min:6|max:50',
            'confirm' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'name.required' => __('Name is required'),
            'email.required' => __('Email is required'),
            'email.email' => __('The email must be a valid email address'),
            'email.unique' => __('This email has already been taken'),
            'phone.required' => __('Phone is required'),
            'vitrego.required' => __('Vit rego is required'),
            'id_photo.required' => __('ID card is required'),
            //'id_photo.image' => __('ID card must be an image'),
            'pwd.required' => __('Password is required'),
            'pwd.min' => __('The password should be more than 3 characters long'),
            'confirm.required' => __('Please accept terms of use'),
            //'g-recaptcha-response.required' => __('Please verify that you are not a robot'),
            //'g-recaptcha-response.captcha' => __('Captcha error! try again later or contact site admin'),
        ];
    }

}
