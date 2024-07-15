<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Signature;
use Illuminate\Http\Request;

class RecipientsController extends Controller
{
    public function view($id){
          $document = Document::find($id);

    // Debug the raw JSON string from the database
    $rawJson = $document->signature;

    // First decode to handle the double quotes
    $decodedOnce = json_decode($rawJson, true);

    // Check for JSON errors and handle double encoding
    if (json_last_error() !== JSON_ERROR_NONE) {
        // Handle error
        return response()->json(['error' => 'Invalid JSON format'], 400);
    }

    // Second decode to handle the inner JSON
    $inputConfig = json_decode($decodedOnce, true);

    // Check for JSON errors after the second decode
    if (json_last_error() !== JSON_ERROR_NONE) {
        // Handle error
        return response()->json(['error' => 'Invalid JSON format after second decode'], 400);
    }

        $data['document'] = Document::where('id',$id)->firstorfail();
        $data['drawSignatures'] = Signature::where('user_id',auth()->user()->id)->get();
        $data['createSignatures'] = Signature::where('user_id',auth()->user()->id)->get();
        return view('emails.recipients',$data,['inputConfig' => $inputConfig]);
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
