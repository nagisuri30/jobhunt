<?php

namespace App\Http\Requests;

use App\Http\Requests\Request;

class ProfileVidproofFormRequest extends Request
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
                    $vidproof_file = ($id > 0) ? '' : 'required|';
                    return [
                        "vidproof_file" => $vidproof_file . 'mimes:mp4,webm,mov,avi',
                    ];
                }
            default:break;
        }
    }

    public function messages()
    {
        return [
            'vidproof_file.required' => 'Please select file.',
            'vidproof_file.mimes' => 'Only MP4,  WEBM, MOV or AVI can be uploaded.',
        ];
    }

}
