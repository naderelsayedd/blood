<?php


if (!function_exists('my_asset')) {

    function my_asset($path){
        return asset(''.$path);
    }
}

if (!function_exists('getfile')) {
    function getfile($id)

    {
        $file=\App\Models\Upload::find($id);

        $abouts=\App\Models\Setting::first();
        $plac='';
        if(isset($abouts)){
            $plac=\App\Models\Upload::find($abouts['default_image']);
        }

        if(isset($file)&&file_exists(public_path().'/'.$file['file_name'])){

            return my_asset($file['file_name']);

        }elseif (isset($plac['file_name'])&&file_exists(public_path().'/'.$plac['file_name'])){

            return  my_asset($plac['file_name']);
        }else{
            return my_asset('assets/images/placeholder.jpg');
        }
    }

}
if (!function_exists('getfile_name')) {
    function getfile_name($id)

    {
        $file=\App\Models\Upload::find($id);

        $abouts=\App\Models\Setting::first();
        $plac='';
        if(isset($abouts)){
            $plac=\App\Models\Upload::find($abouts['default_image']);
        }

        if(isset($file)&&file_exists(public_path().'/'.$file['file_name'])){

            return $file['file_name'];

        }elseif (isset($plac['file_name'])&&file_exists(public_path().'/'.$plac['file_name'])){

            return  $plac['file_name'];
        }else{
            return 'assets/images/placeholder.jpg';
        }
    }

}







