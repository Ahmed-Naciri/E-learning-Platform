<?php

namespace App\Http\Controllers;
use Mail;
use App\Models\ContactMessage;

use Illuminate\Http\Request;

class ContactController extends Controller
{

    //contact_us form
    function contact_us(){
        return view('contact_us');
    }

    //team
    function team(){
        return view('team');
    }

     //about
     function about(){
        return view('AboutUs');
    }


     //save contact us form
     function savecontact_us(Request $request){

        $data = array(
            'name'=>$request->full_name,
            'email'=>$request->email,
            'subject'=>$request->subject,
            'msg'=>$request->message,
        );

        Mail::send('mail', $data, function($message){
            $message->to('mehdi7jbali@gmail.com', 'Mehdi Ben Jbali')->subject('Contact Us Query');
            $message->from('mehdi7jbali@gmail.com','HotelWebSite');
        });

        return redirect('savecontact-us')->with('success','Mail has been sent.');
       
     }

     public function store(Request $request)
     {
         $request->validate([
             'name' => 'required|string|max:255',
             'email' => 'required|email',
             'subject' => 'required|string|max:255',
             'message' => 'required|string',
         ]);
 
         ContactMessage::create($request->all());
 
         return redirect()->back()->with('success', 'Your message has been sent!');
     }

     
     public function showMessages()
{
    $messages = ContactMessage::all();
    return view('messages', compact('messages'));
}
}