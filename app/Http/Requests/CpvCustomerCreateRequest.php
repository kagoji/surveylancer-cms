<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CpvCustomerCreateRequest extends FormRequest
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
            'cpvCustomerName' => 'required|string',
            'cpvCustomerContactNumber' => 'required|regex:/^[^0-9]*(88)?0/|max:11',
            'email' => 'required|email|unique:cpv_customers',
        ];
    }
}
