<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Folder;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade as PDF;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\Response;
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
        if (!$document) {
            return response()->json(['error' => 'Document not found'], 404);
        }

        $filePath = storage_path('app/public/files/' . $document->chosen_file_image);

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->setPaper('A4', 'portrait');

        $fileMimeType = mime_content_type($filePath);
        \Log::info('File Path:', ['path' => $filePath]);
        \Log::info('File MIME Type:', ['type' => $fileMimeType]);

        if ($fileMimeType === 'application/pdf') {
            $existingPdf = file_get_contents($filePath);
            $base64Pdf = base64_encode($existingPdf);
            $dompdf->loadHtml('<iframe src="data:application/pdf;base64,' . $base64Pdf . '" width="100%" height="100%" style="border:none;"></iframe>');
        } else {
            $base64Image = base64_encode(file_get_contents($filePath));
            $imageType = pathinfo($filePath, PATHINFO_EXTENSION);
            $dompdf->loadHtml('<img src="data:image/' . $imageType . ';base64,' . $base64Image . '" style="width:100%; height:auto;" />');
        }

        $dompdf->render();
        $pdf = $dompdf->output();

        return Response::make($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="DealDocSign.pdf"'
        ]);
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
