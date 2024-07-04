<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Folder;
use App\Models\User;
use Illuminate\Http\Request;
use PDF;
use TCPDF;

class DocumentController extends Controller
{
    public function index(){
        $data['documents'] = Document::where('user_id' , auth()->user()->id)->orderBy('id','DESC')->get();
        $data['folders'] = Folder::where('user_id' , auth()->user()->id)->get();
        return view('document.index' ,$data);
    }

    public function view($id){
        $data['document'] = Document::where('id' , $id)->firstorfail();
        return view('document.view' ,$data);
    }

    public function download($id)
    {
        $document = Document::find($id);
        $pdf = PDF::loadView('pdf.document', compact('document'));
        return $pdf->download('DealDocSign.pdf');
    }


    // public function download($id)
    // {
    //     $document = Document::find($id);
    //     $html = '';

    //     foreach (array_map(function ($input) {
    //         return json_decode($input, true);
    //     }, json_decode($document->draggable_inputs)) as $inputData) {
    //         $html .= '<input type="' . $inputData['type'] . '" placeholder="' . $inputData['placeholder'] . '" value="' . $inputData['value'] . '">';
    //     }

    //     $pdf = new TCPDF();
    //     $pdf->AddPage();
    //     $pdf->writeHTML($html);

    //     $pdf->Output('DealDocSign.pdf', 'D');
    // }



    // public function download($id)
    // {
    //     $document = Document::find($id);

    //     $html = '

    //                 <img src="' . asset('storage/files/'.$document->chosen_file_image) . '" alt="" class="image">
    // ';

    // $pdf = new TCPDF();
    // $pdf->AddPage();
    // $pdf->writeHTML($html);

    // $pdf->Output('DealDocSign.pdf', 'D');
    // }




    public function softDelete($id){
        $document = Document::where('id',$id)->delete();

        return redirect()->back()->with('success' , 'Document Deleted Successfully!');
    }

    public function delete($id){
        Document::where('id',$id)->forceDelete();

        return redirect()->back()->with('success' , 'Document Deleted Successfully!');
    }


    public function trash(){
        $data['documents'] = Document::where('user_id' , auth()->user()->id)->onlyTrashed()->get();
        return view('document.trash' ,$data);
    }



    public function template(){
        $data['documents'] = Document::where(['user_id' => auth()->user()->id , 'status' => 'completed'])->orderBy('id','DESC')->get();
        return view('document.template' ,$data);
    }

    public function restore($id){

        Document::whereId($id)->restore();
        return redirect()->back()->with('success' , 'Document Restore Successfully!');

    }


public function duplicate(Request $request)
{
    $id = $request->input('id');
    $document = Document::find($id);
    if ($document) {
        $newDocument = $document->replicate();
        $newDocument->save();
        return response()->json(['success' => true]);
    } else {
        return response()->json(['error' => 'Document not found'], 404);
    }
}

public function updateFolder(Request $request)
{
    $document = Document::find($request->input('document_id'));
    $document->folder_id = $request->input('folder_id');
    $document->save();
    return response()->json(['message' => 'Folder updated successfully']);
}
}
