<?php

namespace App\Http\Controllers;

use App\Models\Upload;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Str;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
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
        $upload['user_id']=auth()->user()['id'];


        if($upload->save()){
            if (file_exists(public_path() . '/' . $file_name)) {
                unlink(public_path() . '/' . $file_name);
            }

            $filles->move(public_path($path), $file_name);
            return $upload['id'];
        }
    }
    public function remove_img($id){
        $ubload=Upload::where('id', $id)->first();

        if(isset($ubload)) {
            if (file_exists(public_path() . '/' . Upload::where('id', $id)->first()->file_name)) {
                unlink(public_path() . '/' . Upload::where('id', $id)->first()->file_name);
            }
            Upload::destroy($id);
        }
        return  true;

    }
}
