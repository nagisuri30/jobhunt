<?php

namespace App\Http\Requests;

use App\Http\Requests\Request;

class ProfileWwcFormRequest extends Request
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
                    $id = (int) $this->input('id', 0);
                    $wwc_file = ($id > 0) ? '' : 'required|';
                    return [
                        "wwc_file" => $wwc_file . 'mimes:pdf,jpg,png',
                    ];
                }
            default:break;
        }
    }

    public function messages()
    {
        return [
            'wwc_file.required' => 'Please select form file.',
            'wwc_file.mimes' => 'Only PDF and image files can be uploaded.',
        ];
    }

}
