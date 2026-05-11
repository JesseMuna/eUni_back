<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(){

    $course = Course::orderBy('name')->get();
    return response()->json(['courses' => $course]);
    }

    public function store(Request $request){

    $request->validate([
        'name' => 'required|string|unique:courses,name',
        'code' => 'required|string|unique:courses,code'
    ]);

    $course = Course::create([
        'name' => $request->name,
        'code' => $request->code
    ]);

    return response()->json([
        'course' => $course
    ], 201);
    }

    public function show(Course $course){
        $course->load('units');
        return response()->json(['course' => $course]);
    }

    public function update(Request $request, Course $course)  {
        $request->validate([
            'name' => 'sometimes|required|string|unique:courses,name,' . $course->id,
            'code' => 'sometimes|required|string|unique:courses,code,' . $course->id,
        ]);

        $course->update($request->only('name', 'code'));
        return response()->json(['course' => $course]);
    }

    public function destroy(Course $course){
        $course->delete();
        return response()->json(['message' => 'Course deleted successfully']);
    }

}

