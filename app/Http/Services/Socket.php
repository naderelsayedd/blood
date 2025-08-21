<?php

namespace App\Http\Services;

class Socket
{

    public static function send_new_ads($users,$data,$event_name)
    {


        try {
            $error['success'] = true;


            $url = 'https://socket.hvps.exdezign.com/send_new_ads';

            $postRequest = [
                'users' => json_encode($users),
                'data' => json_encode($data),
                    'event_name'=>$event_name
            ];



            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postRequest));

            $response = curl_exec($ch);
            curl_close($ch);


            $response_a = json_decode($response, true);


            if ($response_a['status'] == 200) {
                return array(
                    'success' => true,
                    "message" => $response_a['message']
                );
            } else {
                return array(
                    'success' => false,
                    "message" => $response_a['message']
                );
            }
        } catch (\Exception $exception) {


            $error['success'] = false;
            $error['message'] = 'error';
            return $error;
        }
    }



}
