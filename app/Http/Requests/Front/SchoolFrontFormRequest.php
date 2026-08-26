<?php

namespace App\Http\Requests\Front;

use Auth;
use App\Http\Requests\Request;

class SchoolFrontFormRequest extends Request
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
        switch ($this->method()) {
            case 'PUT':
            case 'POST': {
                    $id = (int) Auth::guard('school')->user()->id;
                    $unique_id = ($id > 0) ? ',' . $id : '';
                    return [
                        "id" => "",
                        "name" => "required|max:150",
                        'deligate' => 'required|max:150',
                        'email' => 'required|unique:schools,email' . $unique_id . '|email|max:100',
                        "deligate" => "required|max:60",
                        //"industry_id" => "required",
                        //"ownership_type_id" => "required",
                        //"description" => "required",
                        //"location" => "required|max:150",
                        "student_enrollments" => "required|max:10000",
                        "abn" => "required|max:150",
                        //"map" => "required",
                        //"no_of_offices" => "required|max:11",
                        //"website" => "required|url|max:150",
                        //"no_of_employees" => "required|max:15",
                        //"established_in" => "required|max:12",
                        //"fax" => "required|max:30",
                        "phone" => "required|max:30",
                        //"logo" => 'image',
                        //"country_id" => "required",
                        //"state_id" => "required",
                        //"city_id" => "required",
                    ];
                }
            default:break;
        }
    }

    public function messages()
    {
        return [
            'name.required' => __('Name is required'),
            'email.required' => __('Email is required'),
            'email.email' => __('The email must be a valid email address'),
            'email.unique' => __('This Email has already been taken'),
            'password.required' => __('Password is required'),
            'deligate.required' => __('Deligate name is required'),
            'industry_id.required' => __('Please select Industry'),
            'ownership_type_id.required' => __('Please select Ownership Type'),
            'description.required' => __('Description required'),
            'location.required' => __('Location required'),
            'student_enrollments.required' => __('Student enrollments is required'),
            'abn.required' => __('ABN is required'),
            'map.required' => __('Google Map required'),
            'no_of_offices.required' => __('Number of offices required'),
            'website.required' => __('Website required'),
            'website.url' => __('Complete url of website required'),
            'no_of_employees.required' => __('Number of employees required'),
            'established_in.required' => __('Established in year required'),
            'fax.required' => __('Fax number required'),
            'phone.required' => __('Phone number required'),
            'logo.image' => __('Only Images can be used as logo'),
            'country_id.required' => __('Please select country'),
            'state_id.required' => __('Please select state'),
            'city_id.required' => __('Please select city'),
        ];
    }

}
