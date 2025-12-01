<?php

namespace App\Http\Controllers;

use App\Models\Lession;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
        $request->validate([
            'title' => "required|string|min:3" ,
            "course_id" => "required|exists:courses,id" ,
            "vid" => "required|mimes:mp4,mkv" ,
        ]) ;

        $video = $request->vid->getClientOriginalName() ;
        $extension = $request->vid->extension() ;
        $tmp = $_FILES['vid']['tmp_name'] ;
        $video = uniqid() . "." . $extension ;

        move_uploaded_file($tmp , storage_path("app/public/videos/$video")) ;

        Lession::create([
            "title" => $request->title ,
            "video" => $video ,
            "course_id" => $request->course_id ,
        ]) ;

        return to_route('lesson.show', $request->course_id) ;



    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $lessons =  Lession::where("course_id" , $id)->get() ;


        return  view('dashboard.pages.lessons.all' , compact(["id" , 'lessons'])) ;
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
