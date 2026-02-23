<?php

namespace App\Http\Helpers;

trait Response
{ 
    public function responseapi($message,$status=false,$code,$data=[], $token=null){
        $response = [
                        'status' => $status,
                        'message' => $message,
                        'data'=>$data
                    ];
        if(!is_null($token)){
             $response['access_token'] = $token;
        }  
        return response()->json($response, $code);
    }
}
