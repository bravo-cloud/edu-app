<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(){
        $messages = Message::all() ;
        return view("dashboard.pages.messages.index" , compact("messages")) ;
    }


    public function up_ms(Request $request){
        $id = $request->id ;
        Message::where("id" , $id )->update([
            "view" => '1'
        ]) ;
    }
}
