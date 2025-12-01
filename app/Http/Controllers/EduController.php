<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lession;
use App\Models\Message;
use App\Models\Teacher;
use Illuminate\Http\Request;

class EduController extends Controller
{
    public function index(){
        // return Lession::where("course_id" , 1)->count() ;
        $courses = Course::paginate(1) ;
        return view('edu-app.pages.index' , compact('courses') ) ;
    }


    public function show_teachers(){
       $inst = Teacher::with('sub')->get() ;
        return view('edu-app.pages.inst' , compact('inst')) ;
    }



    public function show_contact(){
        return view('edu-app.pages.contact') ;
    }



    public function store_contact(Request $request){
        // return $request ;
        // Message::create($request->toArray()) ;
        Message::create([
            "name" => $request->name ,
            "email" => $request->email ,
            "phone" => $request->phone ,
            "message" => $request->ms ,
        ])  ;

        return "<div> تم ارسال رسالتك بنجاح </div>" ;
    }
}
