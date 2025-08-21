<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SliderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $item=$this->model()->first();


       return [
           "title"=>$item['title']??'',
           "description"=>$item['description']??'',
           "image"=>getfile($item['image']),
           'id'=>$this['model_id'],
           "name"=>explode("\\",$this['name'])[2]??"news"


       ];
    }
}
