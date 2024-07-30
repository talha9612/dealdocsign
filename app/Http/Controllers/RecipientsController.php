<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DrawnSign;
use App\Models\UploadSign;
use App\Models\CreateSign;
use Illuminate\Http\Request;

class RecipientsController extends Controller
{
    public function view($primary_id){
        $document = Document::where('primary_id' , $primary_id)->firstorfail();
        $update = Document::where('primary_id' , $primary_id)->update([
            'view' => '2', 
        ]);
        $rawJson = $document->signature;
        $decodedOnce = json_decode($rawJson, true);
        $inputConfig = json_decode($decodedOnce, true);
        $data['document'] = Document::where('primary_id',$primary_id)->firstorfail();
        $data['drawSignatures'] = DrawnSign::where('user_id',auth()->user()->id)->orderBy('id','DESC')->take(1)->get();
        $data['createSignatures'] = CreateSign::where('user_id',auth()->user()->id)->orderBy('id','DESC')->take(1)->get();
        $data['uploadSignatures'] = UploadSign::where('user_id',auth()->user()->id)->orderBy('id','DESC')->take(1)->get();
        // if ($document->view == 2) {
            // return view('links.expired');
        // } else{
            return view('emails.recipients',$data,['inputConfig' => $inputConfig]);
        // }
    }

    public function update(Request $request, $primary_id)
    {
        $document = Document::find($primary_id);
        $document->draggable_inputs = $request->input('draggable_inputs');
        $document->signature = null;
        $document->signatures = $request->input('signatures');
        $document->status = 'completed';
        $document->save();
        return response()->json(['message' => 'Document updated successfully!']);
    }
}