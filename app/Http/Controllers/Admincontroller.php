<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class Admincontroller extends Controller
{
    public function getcontact()
    {
        $rec = Contact::get();
        return view('admin.index', compact('rec'));
    }
}

