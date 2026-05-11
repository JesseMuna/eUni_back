<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index(Course $course){
        $units = $course->units()->orderBy('name')->get();
        return response()->json(['units' => $units]);
    }

    public function store(Request $request, Course $course)
    {
        $request->validate([
            'name' => 'required|string',
            'code' => 'required|string'
        ]);

        $unit = $course->units()->create([
            'name' => $request->name,
            'code' => $request->code,
        ]);

        return response()->json([
            'unit' => $unit
            ], 201);
    }

    public function update(Request $request, Course $course, Unit $unit){
        if($unit->course_id !== $course->id){
            return response()->json(['message' => 'Unit not found in this course'], 404);
        }

        $request->validate([
            'name' => 'sometimes|required|string',
            'code' => 'sometimes|required|string'
        ]);
        $unit->update($request->only('name', 'code'));
        return response()->json(['unit' => $unit]);
    }

    public function destroy(Course $course, Unit $unit) {
        if ($unit->course_id !== $course->id){
            return response()->json([
                'message' => 'Unit not found in this course'
            ], 404);
        }

        $unit->delete();
        return response()->json(['message' => 'Unit deleted successfully'], 200);

        
    }
}
 