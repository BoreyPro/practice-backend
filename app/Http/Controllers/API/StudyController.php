<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Study;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudyController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => Study::with(['student', 'subject'])->get()
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'StuID' => 'required|exists:tbl_students,StuID',
            'SubID' => 'required|exists:tbl_subjects,SubID',
            'TotalMidterm' => 'nullable|numeric|min:0|max:100',
            'FinalScore'   => 'nullable|numeric|min:0|max:100',
            'Remark'       => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $study = Study::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Study record created successfully',
            'data' => $study
        ], 201);
    }

    public function show($id)
    {
        $study = Study::with(['student','subject'])->find($id);

        if (!$study) {
            return response()->json([
                'status' => false,
                'message' => 'Study record not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $study
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $study = Study::find($id);

        if (!$study) {
            return response()->json([
                'status' => false,
                'message' => 'Study record not found'
            ], 404);
        }

        $study->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Study record updated successfully',
            'data' => $study
        ], 200);
    }

    public function destroy($id)
    {
        $study = Study::find($id);

        if (!$study) {
            return response()->json([
                'status' => false,
                'message' => 'Study record not found'
            ], 404);
        }

        $study->delete();

        return response()->json([
            'status' => true,
            'message' => 'Study record deleted successfully'
        ], 200);
    }
}
