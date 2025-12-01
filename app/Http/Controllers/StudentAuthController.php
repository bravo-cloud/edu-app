<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentAuthController extends Controller
{
    public function show_form()
    {
        return view('edu-app.pages.login') ;
    }


    public function check(Request $request){
        // return $request ;
        if(Auth::guard('edu')->attempt($request->except('_token'))){
            return to_route("edu.index") ;
        }else{
            return to_route("student.login.form") ;
        }
    }


    public function logout(){
        Auth::guard('edu')->logout() ;
            return to_route("student.login.form") ;

    }
}
