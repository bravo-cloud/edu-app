<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManagerAuthController extends Controller
{
    public function show_form(){
        return view('dashboard.pages.auth.login') ;
    }


    public function login_check(Request $request){
        $request->validate([
            "email" => "required|email" ,
            "password" => "required|min:6" ,
        ]) ;


        if(Auth::guard('manage')->attempt($request->except("_token"))){
            return to_route("dash.index") ;
        }elseif(Auth::guard('tech')->attempt($request->except('_token'))){
            return to_route("dash.index2") ;
        }else{
            return to_route('manager.auth.form') ;
        }


    }



    public function logout(){
        Auth::guard('manage')->logout() ;
        Auth::guard('tech')->logout() ;

        return to_route('manager.auth.form') ;
    }
}
