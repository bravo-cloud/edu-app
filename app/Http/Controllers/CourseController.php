<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $id = Auth::guard('tech')->user()->id ;
      $courses =  Course::where("teacher_id" , $id)->get() ;
        return view("dashboard.pages.courses.view" , compact('courses')) ;

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.pages.courses.add') ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      $teacher_id =  Auth::guard('tech')->user()->id ;
      $teacher_data = Teacher::find($teacher_id) ;
      $sub_id = $teacher_data['sub_id'] ;


      $img_name = $request->img->getClientOriginalName() ;
      $extension = $request->img->extension() ;
      $tmp = $_FILES['img']['tmp_name'] ;
      $img_name = uniqid() . "." . $extension ;

      move_uploaded_file($tmp , storage_path("app/public/images/courses/$img_name") ) ;

      Course::create([
        "name" => $request->name ,
        "price" => $request->price ,
        "desc" => $request->desc ,
        "img" => $img_name ,
        "teacher_id" => $teacher_id,
        "sub_id" => $sub_id
      ]) ;


      return to_route('course.index') ;


    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
