<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Signature;
use App\Models\Document;

class HomeController extends Controller
{
    public function dashboard(){
        $data['total'] = Document::count();
        $data['pending'] = Document::where('status' , 'pending')->count();
        $data['completed'] = Document::where('status' , 'completed')->count();
        return view ('dashboard' ,$data);
    }

    public function signaturepage(){
        $data['drawSignatures'] = Signature::where('user_id',auth()->user()->id)->get();
        $data['createSignatures'] = Signature::where('user_id',auth()->user()->id)->get();
        $data['myTemaplates'] = Document::where('user_id',auth()->user()->id)->get();
        return view ('document.signaturpage' ,$data);
    }

    public function selfsignaturepage(){
         $data['drawSignatures'] = Signature::where('user_id',auth()->user()->id)->get();
        $data['createSignatures'] = Signature::where('user_id',auth()->user()->id)->get();
        $data['myTemaplates'] = Document::where('user_id',auth()->user()->id)->get();
        return view ('document.selfsignature' ,$data);
    }

}