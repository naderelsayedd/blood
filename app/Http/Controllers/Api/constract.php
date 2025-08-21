<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\CityResource;
use App\Http\Resources\CountryREsource;
use App\Models\Upload;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class constract extends Controller
{
    protected $model;

    public function __construct(Model $model)
    {
        $this->model = $model;


    }

    public function not_aut(){
        if(auth('api')->user()){
            return $this->sendError("لم يتم استكمال البيانات");
        }
        return response()->json([

            'success' => false,
            'status' => 401,
            'error' => 'لم يتم تسجيل الدخول '
        ]);
    }
    public function save_img($filles,$path,$name=null){
        $type = array(
            "jpg"=>"image",
            "jpeg"=>"image",
            "png"=>"image",
            'jfif'=>"image",
            "svg"=>"image",
            "webp"=>"image",
            "gif"=>"image",
            "mp4"=>"video",
            "mpg"=>"video",
            "mpeg"=>"video",
            "webm"=>"video",
            "ogg"=>"video",
            "avi"=>"video",
            "mov"=>"video",
            "flv"=>"video",
            "swf"=>"video",
            "mkv"=>"video",
            "wmv"=>"video",
            "wma"=>"audio",
            "aac"=>"audio",
            "wav"=>"audio",
            "mp3"=>"audio",
            "zip"=>"archive",
            "rar"=>"archive",
            "7z"=>"archive",
            "doc"=>"document",
            "txt"=>"document",
            "docx"=>"document",
            "pdf"=>"document",
            "csv"=>"document",
            "xml"=>"document",
            "ods"=>"document",
            "xlr"=>"document",
            "xls"=>"document",
            "xlsx"=>"document"
        );

        $upload = new Upload;
        $ext=$filles->getClientOriginalExtension();
        if(isset($type[$filles->getClientOriginalExtension()]) &&$type[$filles->getClientOriginalExtension()]=='image'){
            $ext='webp';
        }
        if($name=='icon'){
            $ext='icon';
        }

        else{
            $upload->type = "others";
        }
        if($name== null){
            $name=time() . Str::random(10);

        }


        $file_name= $path.'/'.$name . '.' . $ext;
        $upload['file_name'] = $file_name;
        $upload['extension'] = $ext;

        $upload->file_size = $filles->getSize();

        $upload->file_original_name=$ext;
        $upload['user_id']=auth('admin')->user()['id']??0;


        if($upload->save()){
            if (file_exists(public_path() . '/' . $file_name)) {
                unlink(public_path() . '/' . $file_name);
            }

            $filles->move(public_path($path), $file_name);
            return $upload['id'];
        }
    }

    public  function random(){
        $number=random_int(1000, 9999);
        $user=User::where('active_code',$number)->first();
        if(isset($user)){
            $this->random();
        }return $number;
    }
    public function sendError($data,$status=404){
        return response()->json([

            'error' => false,
            'message'=>$data,
            'status' => $status,

        ]);
    }
    public function sendSuccess($data , $message=null){
        return response()->json([
            'data' => $data,
            'message'=>$message,
            'success' => true,
            'status' => 200,

        ]);
    }
    protected function respondWithToken($token,$user,$message=null)
    {
        $user['access_token']=$token;
        return response()->json([



            'data'=>$user,
            'success' => true,
            'message'=>$message,
            'status' => 200,
        ]);
    }
    public function inforamtion_user($row){

        $user=[];
        $user['id']=$row['id'];

        $user['name']=$row['name'];
        $user['phone']=$row['phone'];

        $user['email']=$row['email'];
        $user['profile_image']=getfile($row['profile_image']);
        $user['nick_name']=$row['nick_name'];
        $user['employ_type']=$row['employ_type'];

        $user['country']=new CountryREsource($row['country']);


        return $user;
    }
}
