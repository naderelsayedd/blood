<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Quote\QuoteRequest;
use App\Models\Quote;
use App\Models\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class QuoteController extends backendController
{
    public function __construct(Quote $model)
    {
        parent::__construct($model);
    }
    public function append()
    {
       return [
           "services"=>Service::get()
       ];
    }

    public  function store(QuoteRequest $request){

        $image=$this->save_img($request['image'],"quote_image");
        $row=$this->model::create([
            "image"=>$image,
            "service_id"=>$request['service_id']
        ]);

        foreach ($request['title'] as $key=>$title ){
            app()->setLocale($key);
            $row['title']=$title;
            $row->save();

        }
        return back();
    }
    public  function update(QuoteRequest $request,$id){
        $row=$this->model::find($id);
        $image=$row['image'];
        if($request->hasFile('image')) {
            $image = $this->save_img($request['image'], "quote_image");
        }
        $row->update([
            "image"=>$image,
            "service_id"=>$request['service_id']
        ]);
        foreach ($request['title'] as $key=>$title ){
            app()->setLocale($key);
            $row['title']=$title;
            $row->save();

        }
        return back();
    }
}
