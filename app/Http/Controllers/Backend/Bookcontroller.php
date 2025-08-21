<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Bookrequest\BookRequest;
use App\Models\Book;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Bookcontroller extends backendController
{
    public function __construct(Book $model)
    {
        parent::__construct($model);
    }
    public function store(BookRequest $request){
        $image=$this->save_img($request['image'],'book_image');
        $book=$this->save_img($request['book'],'book_book');
        $audio=0;
        if($request->hasFile("audio")){
            $audio=$this->save_img($request['audio'],'book_audio');
        }

       $row= $this->model::create([
            "image"=>$image,
            "audio"=>$audio,
            "book"=>$book
        ]);
        foreach ($request['title'] as $key=>$title){
            app()->setLocale($key);
            $row->title=$title;
            $row['description']=$request['description'][$key];
            $row->save();
        }
        return back();

    }
    public function update(BookRequest $request,$id){
        $row=$this->model::find($id);
        $image=$row['image'];
        $audio=$row['audio'];
        $book=$row['book'];
        if($request->hasFile("image")){
            $image=$this->save_img($request['image'],'book_image');
        }
        if($request->hasFile("book")){
            $book=$this->save_img($request['book'],'book_book');
        }
        if($request->hasFile("audio")){
            $audio=$this->save_img($request['audio'],'book_audio');
        }




       $row->update([
            "image"=>$image,
            "audio"=>$audio,
            "book"=>$book
        ]);
        foreach ($request['title'] as $key=>$title){
            app()->setLocale($key);
            $row->title=$title;
            $row['description']=$request['description'][$key];
            $row->save();
        }
        return back();

    }
}
