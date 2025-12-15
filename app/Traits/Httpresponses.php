<?php

namespace App\Traits;

use App\Models\Produto;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\MessageBag;

trait Httpresponses{

    public function response(string $message, string|int $status, array|Model $data = []){

        return response()->json(['message'=>$message,
        'status'=>$status,
        'data' =>$data    
        ]);

    }

    public function error(string $message, string|int $status, array|MessageBag $errors = [], array|MessageBag $data = []){

        return response()->json(['message'=>$message,
        'status'=>$status,
        'errors'=>$errors,
        'data' =>$data    
        ], $status);

    }
}