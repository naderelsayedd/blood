<?php

namespace App\Http\Requests\profile;

use Illuminate\Foundation\Http\FormRequest;

class MyProfile extends FormRequest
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
        $rules= [

            'name'=>['required'],
            'country_id'=>['required'],
            'email'=>'required_without:phoneNumber',
            'phoneNumber'=>'required_without:email',

            'password'=>['min:4','sometimes'],
        ];


        if(!empty($this->email)){
            $array['email']='unique:users,email,'.auth()->user()['id'];

        }
        if(!empty($this->phoneNumber)){
            $array['phoneNumber']='required|unique:users,phoneNumber,'.auth()->user()['id'];

        }
        if(!empty($this->userName)){
            $array['userName']='unique:users,userName,'.auth()->user()['id'];

        }

        if(auth()->user()['password'] === null){
            $rules['password'] = ['required','min:4'];
}

        return $rules;
    }
}
