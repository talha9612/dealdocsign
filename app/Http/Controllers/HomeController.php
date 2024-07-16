<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Signature;
use App\Models\User;

class HomeController extends Controller
{
    public function dashboard(){
        return view ('dashboard');
    }

    public function signaturepage(){
        $data['drawSignatures'] = Signature::where('user_id',auth()->user()->id)->get();
        $data['createSignatures'] = Signature::where('user_id',auth()->user()->id)->get();
        return view ('document.signaturpage' ,$data);
    }

}