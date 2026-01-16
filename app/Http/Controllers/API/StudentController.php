<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    // GET: api/students
    public function index()
    {
        try {
            $students = Student::all();

            return response()->json([
                'status' => true,
                'message' => 'Student list retrieved successfully',
                'data' => $students
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // POST: api/students
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'StuName' => 'required|string|max:255',
            'Gender'  => 'required|in:Male,Female',
            'DOB'     => 'required|date',
            'POB'     => 'required|string',
            'Address' => 'required|string',
            'Phone'   => 'required|string',
            'Email'   => 'required|email|unique:tbl_students,Email',
            'Photo'   => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $student = Student::create($request->all());

            return response()->json([
                'status' => true,
                'message' => 'Student created successfully',
                'data' => $student
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // GET: api/students/{id}
    public function show($id)
    {
        try {
            $student = Student::with('studies.subject')->find($id);

            if (!$student) {
                return response()->json([
                    'status' => false,
                    'message' => 'Student not found'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'data' => $student
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // PUT: api/students/{id}
    public function update(Request $request, $id)
    {
        try {
            $student = Student::find($id);

            if (!$student) {
                return response()->json([
                    'status' => false,
                    'message' => 'Student not found'
                ], 404);
            }

            $student->update($request->all());

            return response()->json([
                'status' => true,
                'message' => 'Student updated successfully',
                'data' => $student
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // DELETE: api/students/{id}
    public function destroy($id)
    {
        try {
            $student = Student::find($id);

            if (!$student) {
                return response()->json([
                    'status' => false,
                    'message' => 'Student not found'
                ], 404);
            }

            $student->delete();

            return response()->json([
                'status' => true,
                'message' => 'Student deleted successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
