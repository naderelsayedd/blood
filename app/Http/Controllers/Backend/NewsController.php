<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewsRequest\Create;
use App\Models\News;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class NewsController extends backendController
{
    public function __construct(News $model)
    {
        parent::__construct($model);
    }
    public function store(Create $request){
        $image=0;
        if($request->hasFile("image")){
            $image=$this->save_img($request['image'],"image_news");
        }
      $this->model::create([
            "image"=>$image,
           "title"=>$request['title'],
           "description"=>$request['description']

        ]);
       return back();

    }
    public function update(Create $request ,$id){
        $row=$this->model::find($id);
        $image=$row['image'];
        if($request->hasFile("image")){
            $this->remove_img($image);
            $image=$this->save_img($request['image'],"image_news");
        }
       $row->update([
            "image"=>$image,
           "title"=>$request['title'],
           "description"=>$request['description']
        ]);

        return back();

    }
}
