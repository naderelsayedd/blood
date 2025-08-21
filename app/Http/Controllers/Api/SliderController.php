<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SliderResource;
use App\Models\Slider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class SliderController extends constract
{
    public function __construct(Slider $model)
    {
        parent::__construct($model);
    }

    public function index(Request $request){
        $lang=app()->setLocale('ar');

        $rows=Slider::orderby('id',"desc")->take(4)->get();
        $data=SliderResource::collection($rows);

        return $this->sendSuccess($data,"");
    }
}
