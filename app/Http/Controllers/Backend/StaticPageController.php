<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StaticPage\StaticPageRequest;
use App\Models\StaticPage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class StaticPageController extends backendController
{
    public function __construct(StaticPage $model)
    {
        parent::__construct($model);
    }
    public function store(StaticPageRequest $request){
        $row=$this->model::create();
        foreach($request['title'] as $key => $title){
            app()->setLocale($key);

            $row['title'] = $title;
            $row['description'] = $request['description'][$key];

            $row->save();
        }
        return back();
    }
    public function update(StaticPageRequest $request,$id){
        $row=$this->model::find($id);

        foreach($request['title'] as $key => $title){
            app()->setLocale($key);

            $row['title'] = $title;
            $row['description'] = $request['description'][$key];

            $row->save();
        }
        return back();
    }
}
