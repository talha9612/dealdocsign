<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Signature;
use Illuminate\Http\Request;

class RecipientsController extends Controller
{
    public function view($id){
        $data['document'] = Document::where('id',$id)->firstorfail();
        $data['drawSignatures'] = Signature::where('user_id',auth()->user()->id)->get();
        $data['createSignatures'] = Signature::where('user_id',auth()->user()->id)->get();
        return view('emails.recipients',$data);
    }

    public function update(Request $request, $id)
    {
        $document = Document::find($id);
        $document->draggable_inputs = $request->input('draggable_inputs');
        $document->status = 'completed';
        $document->save();
        return response()->json(['message' => 'Document updated successfully!']);
    }
}
