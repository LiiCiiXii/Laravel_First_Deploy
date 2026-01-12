<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    //
    public function test1(){
        return "Hello from test1";
    }

    public function test2(){
        return response() -> json([
            "status" => "success",
            "message" => "Hello from test2"
        ]);
    }


}
