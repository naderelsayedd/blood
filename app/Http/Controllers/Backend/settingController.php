<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\setings\setingcreate;
use App\Models\Models\Address;
use App\Models\Setting;
use App\Models\SettingsTags;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class settingController extends backendController
{
    public function __construct(Setting $model)
    {
        parent::__construct($model);
    }

    public function index()
    {
        $route_pref = $this->route_pref();

        $where = $this->where();

        $array='';
        $row = $this->model->first();
        if($row) {
            $keywords = $row->keywords()->get()->pluck('tag')->toArray();

            $array = implode(',', $keywords);
        }




        return view('admin.' . $route_pref . '.index', compact('row', 'array','route_pref'));

    }



    public  function store(setingcreate $request){

        $array=$request->except(['default_image','logo','tages','icon']);

        if($request->hasFile('default_image')){
            $array['default_image']=$this->save_img($request['default_image'],'setting','default_image');

        }
        if($request->hasFile('logo')){
            $array['logo']=$this->save_img($request['logo'],'setting','logo');

        }

        if($request->hasFile('icon')){
            $array['icon']=$this->save_img($request['icon'],'setting','icon');

        }


        $row=$this->model::create($array);

        if(json_decode($request['tages'])!=null){
            foreach (json_decode($request['tages']) as $keywords) {
                SettingsTags::create(
                    [
                        'setting_id' => $row['id'],
                        'tag' => $keywords->value
                    ]
                );
            }
        }

        return back();
    }
    public function update(setingcreate $request,$id){
        $row=Setting::find($id);
        $array=$request->except(['default_image','logo','icon','tages']);
        if($request->hasFile('default_image')){
            $array['default_image']=$this->save_img($request['default_image'],'setting','default_image');

        }

        if($request->hasFile('logo')){
            $array['logo']=$this->save_img($request['logo'],'setting','logo');

        }
        if($request->hasFile('icon')){
            $array['icon']=$this->save_img($request['icon'],'setting','icon');

        }


        $row->update($array);
        SettingsTags::where(['setting_id' => $row['id']])->delete();
        if(json_decode($request['tages'])!=null){
            foreach (json_decode($request['tages']) as $keywords) {
                SettingsTags::create(
                    [
                        'setting_id' => $row['id'],
                        'tag' => $keywords->value
                    ]
                );
            }
        }

        return back();

    }
}
