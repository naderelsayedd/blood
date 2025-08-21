<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransactionRequest;
use App\Models\blood;
use App\Models\DepartmentBlood;
use App\Models\Transaction;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use function Sodium\increment;

class TransactionController extends backendController
{
    public function __construct(Transaction $model)
    {
        parent::__construct($model);
    }
    public function append()
    {
        return[
          "bloods"=>blood::get()
        ];
    }
    public function where(){
        $array=[];
        if(auth("admin")->user()['department_id']>0){
            $array=[
                "department_id"=>auth("admin")->user()['department_id']
            ];
        }
        return $array;
    }

    public function store(TransactionRequest $request){
        $image=0;
        if($request->hasFile("image")){
            $image=$this->save_img($request['image'],"image_transactions");
        }
        $this->model::create([
            "name"=>$request['name'],
        "phone"=>$request['phone'],
        "nid"=>$request['nid'],
        "department_id"=>auth('admin')->user()['department_id'],
     "blood_id"=>$request['blood_id'],
        "type"=>$request['type'],
            "count"=>$request['count'],
            "image"=>$image
        ]);


      $count= DepartmentBlood::where([
          "department_id"=>auth('admin')->user()['department_id'],
          "blood_id"=>$request['blood_id'],

       ])->first();
      if($count){
          $count_transaction=$request['type']=="سحب"?$count['count']-$request['count']:
              $count['count']+$request['count'];
          $count->update([
             "count"=>$count_transaction
          ]);

      }
      else{
          DepartmentBlood::create([
              "department_id"=>auth('admin')->user()['department_id'],
              "blood_id"=>$request['blood_id'],
"count"=>$request['count']
          ]) ;

      }
      return back();
    }
}
