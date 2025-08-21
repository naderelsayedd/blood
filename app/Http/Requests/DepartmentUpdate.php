<?php

namespace App\Http\Requests;

use App\Models\Admin;
use Illuminate\Foundation\Http\FormRequest;

class DepartmentUpdate extends FormRequest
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
        $admin=Admin::where("department_id",$this->department)->first();

        return [
            "name"=>['required'],
            "governorate_id"=>"required",
            "city_id"=>['required'],
            "employ_name"=>['required'],
            "phone"=>['required',"unique:admins,phone,".$admin['id']],
            "user_name"=>['required',"unique:admins,user_name,".$admin['id']],

        ];
    }
}
