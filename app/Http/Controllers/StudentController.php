<?php

namespace App\Http\Controllers;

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
        "status" => "success",
        "data" => Student::all()
    ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $student = Student::create($request->all());

    return response()->json([
        "status" => "success",
        "data" => $student
    ]);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $student = Student::find($id);

    if (!$student) {
        return response()->json([
            "status" => "error",
            "message" => "Student not found"
        ], 404);
    }

    return response()->json([
        "status" => "success",
        "data" => $student
    ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
         $student = Student::find($id);

    if (!$student) {
        return response()->json([
            "status" => "error",
            "message" => "Student not found"
        ], 404);
    }

    $student->update($request->all());

    return response()->json([
        "status" => "success",
        "data" => $student
    ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
         $student = Student::find($id);

    if (!$student) {
        return response()->json([
            "status" => "error",
            "message" => "Student not found"
        ], 404);
    }

    $student->delete();

    return response()->json([
        "status" => "success",
        "message" => "Student deleted"
    ]);
    }
}
