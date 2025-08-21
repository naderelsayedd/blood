<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class update_account extends FormRequest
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
            "name"=>["required"],
            "phone"=>["required",'unique:users,phone,'.auth()->user()['id']],
            "blood_id"=>["required"],
            "governorate_id"=>["required"],
            "city_id"=>["required"],

        ];
    }
}
