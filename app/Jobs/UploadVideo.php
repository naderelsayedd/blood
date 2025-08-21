<?php

namespace App\Jobs;

use App\Models\Ads;
use App\Models\Upload;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Str;

class UploadVideo implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public $data;
    public function __construct($data)
    {
        $this->data=$data;

    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {

        $name='adds/'.time() . Str::random(10);
        $id=file_put_contents(public_path( $name. ".mp4"),file_get_contents($this->data['video']));
        $upload = new Upload;
        $upload['type']='video';
        $upload['file_name'] = $name.'.mp4';
        $upload['extension'] = 'mp4';

        $upload->file_size = $this->data['size'];

        $upload->file_original_name='mp4';
        $upload['user_id']=auth()->user()['id'];
        $upload->save();

        Ads::where('id',$this->data['id'])->update([
            'video_path'=>$upload['id']
        ]);
    }



}
