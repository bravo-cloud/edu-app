<?php

namespace App\Http\Controllers;

use App\Http\Requests\TeacherRequest;
use App\Models\Sub;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::with('sub')->get();
        return view('dashboard.pages.teachers.view' , compact("teachers")) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $subs = Sub::all() ;
        return view('dashboard.pages.teachers.add' , compact('subs')) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {



        $tmp = $_FILES['img']['tmp_name'] ;
        $img_name = $_FILES['img']['name'] ;
        $extension = $request->img->extension() ;
        $img_name = uniqid() . "." . $extension ;

        move_uploaded_file($tmp , storage_path("app/public/images/teachers/$img_name")) ;

        Teacher::create([
            "name" => $request->name ,
            "email" => $request->email ,
            "password" => $request->password ,
            "phone" => $request->phone ,
            "bio" => $request->bio ,
            "img" => $img_name ,
            "sub_id" => $request->sub_id
        ]) ;

        // return $img_name ;

        return to_route('teacher.index')  ;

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
