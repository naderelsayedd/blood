<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SettingResource;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class SettingController extends constract
{
    public function __construct(Setting $model)
    {
        parent::__construct($model);
    }

    public function index(Request $request){
        $row=$this->model::first();
        app()->setLocale($request->header('Accept-Language')??'ar');
        $date=New SettingResource($row);
        $message="success";
        return  $this->sendSuccess($date,$message);
    }
}
