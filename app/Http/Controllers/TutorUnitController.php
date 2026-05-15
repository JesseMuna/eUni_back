<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TutorUnitController extends Controller
{
    public function getCourses(){
        return response()->json([
            'courses' => Course::all()
        ]);
    }

    public function getUnitsByCourse(Course $course){
        return response()->json([
            'course' => $course->name,
            'units' => $course->units
        ]);
    }

    public function storeUnits(Request $request){
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'unit_ids' => 'required|array|min:1',
            'unit_ids.*' => [
                'required',
                Rule::exists('units', 'id')->where('course_id', $request->course_id),
            ],
        ]);

        $user = $request->user();

        $existingOtherUnits = $user->tutoringUnits()
        ->where('course_id', '!=', $validated['course_id'])
        ->pluck('units.id');

        $user->tutoringUnits()->sync(
            $existingOtherUnits->merge($validated['unit_ids'])
        );

        return response()->json([
            'message' => 'Units Saved Successfully',
            'units' => $user->tutoringUnits()->with('course')->get()->groupBy('course.name'),
        ]);
    }

    public function myUnits(Request $request){
        return response()->json([
            'units' => $request->user()
                ->tutoringUnits()
                ->with('course')
                ->get()
                ->groupBy('course.name')
        ]);
    }

    public function searchTutors(Request $request){
        $request->validate([
            'unit_id' => 'required|exists:units,id',
            'course_id' => 'required|exists:courses,id'
        ]);

        $tutors = User::whereHas('tutoringUnits', function ($query) use ($request) {
            $query->where('units.id', $request->unit_id)
                  ->where('units.course_id' , $request->course_id);

        })
        ->where('role','tutor')
        ->select('id', 'name' , 'university', 'description', 'sessionLength', 'phoneNumber')
        ->with(['tutoringUnits' => function ($query) {                                       
                $query->select('units.id', 'units.name', 'units.course_id')->with('course:id,name');
            }])
        ->get();
        
        return response()->json(['tutors' => $tutors]);
    }
}
