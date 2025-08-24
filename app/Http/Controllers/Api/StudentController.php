<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json([
            'status' => true,
            'message' => 'All Students',
            'students' => StudentResource::collection(Student::all())
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:students,email',
            'gender' => 'required|in:male,female,other'
        ]);

        Student::create($data);

        return response()->json([
            'sautes' => true,
            'message' => 'student created successfully'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $student = Student::find($id);
        if ($student) {
            return response()->json([
                'status' => true,
                'message' => 'Student found',
                'students' => new StudentResource($student)
            ], 201);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Student not found',
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'status' => false,
                'message' => 'Student not found'
            ], 404);
        }

        $data = $request->validate([
            'name' => 'sometimes|string',
            'email' => 'sometimes|email|unique:students,email,' . $student->id,
            'gender' => 'sometimes|in:male,female,other'
        ]);

        $student->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Student updated successfully'
        ]);
    }




    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return response()->json([
            'status' => true,
            'message' => 'student deleted successfully',
        ]);
    }
}
