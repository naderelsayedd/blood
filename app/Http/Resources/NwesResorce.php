<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NwesResorce extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
       return [
           "title"=>$this['title'],
           "image"=>getfile($this['image']),
           'id'=>$this['id'],
           "description"=>$this->description

       ];
    }
}
