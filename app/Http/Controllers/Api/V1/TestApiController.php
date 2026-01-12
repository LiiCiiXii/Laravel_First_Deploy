<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TestApiController extends Controller
{
    //
    public function test1(){
        $students = [
            [
                "id" => 1,
                "name" => "Nak",
                "email" => "nak@gmail.com"
            ],
            [
                "id" => 2,
                "name" => "Jin",
                "email" => "jin@gmail.com"
            ],

        ];

        return response()->json($students);
    }
}
