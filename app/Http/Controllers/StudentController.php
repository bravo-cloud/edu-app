<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Year;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $students = Student::with('year')->get() ;
        return view('dashboard.pages.students.view' , compact("students")) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $years = Year::all() ;
        return view("dashboard.pages.students.add" , compact('years')) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Student::create($request->toArray()) ;
        return to_route("student.index") ;
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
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
    public function update(Request $request, Student $student)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        //
    }
}
