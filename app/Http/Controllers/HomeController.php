<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    Public function dashboard(){
        return view ('dashboard');
    }

public function signaturepage(){
    return view ('document.signaturpage');
}

}