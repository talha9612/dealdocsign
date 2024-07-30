<?php

namespace App\Http\Controllers;

use App\Models\CreateSign;
use App\Models\Document;
use App\Models\DrawnSign;
use App\Models\Template;
use App\Models\UploadSign;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function dashboard(){
        $data['total'] = Document::where('user_id' , auth()->user()->id)->count();
        $data['pending'] = Document::where(['status' => 'pending' , 'user_id' => auth()->user()->id])->count();
        $data['completed'] = Document::where(['status' => 'completed' , 'user_id' => auth()->user()->id])->count();
        return view ('dashboard' ,$data);
    }

    public function signaturepage(){

        $data['drawSignatures'] = DrawnSign::where('user_id',auth()->user()->id)->orderBy('id','DESC')->take(1)->get();
        $data['createSignatures'] = CreateSign::where('user_id',auth()->user()->id)->orderBy('id','DESC')->take(1)->get();
        $data['uploadSignatures'] = UploadSign::where('user_id',auth()->user()->id)->orderBy('id','DESC')->take(1)->get();
        $data['myTemaplates'] = Document::where('user_id',auth()->user()->id)->get();
        $data['templates'] = Template::where('user_id', auth()->user()->id)
                                    ->orWhereNull('user_id')
                                    ->get();
        return view ('document.signaturpage' ,$data);
    }

    public function selfsignaturepage(){
        $data['drawSignatures'] = DrawnSign::where('user_id',auth()->user()->id)->orderBy('id','DESC')->take(1)->get();
        $data['createSignatures'] = CreateSign::where('user_id',auth()->user()->id)->orderBy('id','DESC')->take(1)->get();
        $data['uploadSignatures'] = UploadSign::where('user_id',auth()->user()->id)->orderBy('id','DESC')->take(1)->get();
        $data['myTemaplates'] = Document::where('user_id',auth()->user()->id)->get();
        return view ('document.selfsignature' ,$data);
    }

}
