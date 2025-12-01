<?php

namespace App\Http\Controllers;
session_start() ;

use App\Models\Book;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Srmklive\PayPal\Services\PayPal;

class PayPalController extends Controller
{
    public function checkout($id){
        // session('course_id' , $id) ;
        // return $id ;
        $_SESSION['course_id'] = $id ;
        $course = Course::find($id) ;
        $price = $course->price ;
        $_SESSION['price'] = $price ;

        return view('edu-app.pages.payments.checkout') ;



    }


    public function createPayment()
    {
        $provider = new PayPal();
        $provider->setApiCredentials(config('paypal'));
        $paypalToken = $provider->getAccessToken();

        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "purchase_units" => [
                [
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => $_SESSION['price'] ,
                    ]
                ]
            ],
            "application_context" => [
                "return_url" => route('paypal.success'),
                "cancel_url" => route('paypal.cancel'),
            ]
        ]);





        foreach ($response['links'] as $link ) {
            if($link['rel'] == "approve"){
                return redirect()->away($link['href']) ;
            }
        }



    }


    public function successPayMent(Request $request){


        // dd($request) ;
                $provider = new PayPal();
        $provider->setApiCredentials(config('paypal'));
        $paypalToken = $provider->getAccessToken();

        $response = $provider->capturePaymentOrder($request->query('token') ) ;
    //    return $response ;

    if($response['status'] == 'COMPLETED'){

        Book::create([
            "course_id" => $_SESSION['course_id'] ,
            "student_id" => Auth::guard('edu')->user()->id
        ]) ;

        return to_route('edu.index') ;


    }else{
        return to_route('paypal.cancel') ;
    }



    }


    public function cancel(){

    }
}
