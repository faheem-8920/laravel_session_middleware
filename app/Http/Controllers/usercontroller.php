<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class UserController extends Controller
{
    public function formdata(Request $req)
    {
        $name = $req->name;
        $email = $req->email;
        $contact = $req->phone;

        $data = new Contact();
        $data->name = $name;
        $data->email = $email;
        $data->phone = $contact;
        $data->save();

        

        $error1 = "Please Enter your name";
        $error2 = "Please Enter your email";
        $error3 = "Please Enter your number";

        if ($name == "") {
    return view("index", compact("error1"));
    }

    elseif($email == ""){
    return view("index", compact("error2"));
    }

    elseif($contact == ""){
    return view("index", compact("error3"));
    }
    

     else {
            session()->put('mysession','123');
            return redirect('/admin');
        }
    }

    
}
