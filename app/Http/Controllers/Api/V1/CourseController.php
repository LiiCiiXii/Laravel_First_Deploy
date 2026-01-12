<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception; // Add this import
use App\Models\Course; // You were missing this
use Illuminate\Support\Facades\Validator;

class CourseController extends Controller
{
    //


    public function index(){
        try{
            $course = Course::all();

        }catch(Exceptiopn $e){
            return response()->json([
                "status" => "error",
                "message" => "Course Retrieval Failed",
                "error" => $e->getMessage(),

            ]);

        }
         return response()->json([
                "status" => "success",
                "message" => "Course Retrieval successfully",
                "course" => $course,

            ]);

    }


    public function show($id){
        //
        try{
            $course = Course::find($id);
            if(!$course){
                return response()->json([
                    "status" => "error",
                    "message" => "Course not found",
                    "error" => $e->getMessage(),
                ]);
            }

        }catch(Exception $e){
            return response()->json([
                "status" => "error",
                "message" => "Course Retrieval Failed",
                "error" => $e->getMessage(),
            ],404);

        }
            return response()->json([
                    "status" => "success",
                    "message" => "Course Retrieval successfully",
                    "course" => $course,
                ]);
    }


    public function store(Request $request){



        $name = $request->name;
        $created_at = now();
        $updated_at = now();

        try{
            // $sql = "insert into course (name , create at , update at) values ('$name','$created_at','$updated_at')";
            // DB::insert($sql);
            // $sql = "insert into course (name, created_at, updated_at) values ('$name','$created_at','$updated_at')";
            // DB::insert($sql);

            Course::create([
                "name" => $name,
                "created_at" => $created_at,
                "updated_at" => $updated_at,
            ]);

        }catch(Exception $e){
            return response()->json([
                "status" => "error",
                "message" => "Course Create Failed",
                "error" => $e->getMessage(),
            ]);

        }


        return response()->json([
            "status" => "success",
            "message" => "Course created successfully",
            'request' => $request->all(),

        ]);

    }


    public function destroy($id){
        //
        try{
            $course = Course::find($id);
            if(!$course){
                return response()->json([
                    "status" => "error",
                    "message" => "Course not found",
                ],404);
            }

            $course->delete();

            return response()->json([
                "status" => "success",
                "message" => "Course deleted successfully",
            ],200);


        }catch(Exception $e){
        return response()->json([
                "status" => "error",
                "message" => "Course Deletion Failed",
                "error" => $e->getMessage(),
            ]);
        }

    }

    public function update(Request $request, $id){
        //
        try{

            $course = Course::find($id);

            if (!$course) {
                return response()->json([
                    "status" => "error",
                    "message" => "Course not found",
                ], 404);
            }

            // $course->update($request->all());
            $course->update([
                "name" => $request->name,
                "updated_at" => now(),
            ]);

            return response()->json([
                "status" => "success",
                "message" => "Course updated successfully",
                "course" => $course,
            ], 200);

        }catch(Exception $e){
            return response()->json([
                "status" => "error",
                "message" => "Course Update Failed",
                "error" => $e->getMessage(),
            ]);

        }
    }
}
