<?php

namespace App\Http\Controllers;

use App\Mail\SendDocumentJob;
use App\Models\Document;
use App\Models\Signature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManagerStatic as Image;


class SignatureController extends Controller
{
    // public function store(Request $request)
    // {
    //     $image = $request->input('image');

    //     $image = str_replace('data:image/png;base64,', '', $image);
    //     $image = str_replace(' ', '+', $image);
    //     $imageName = uniqid() . '.png';
    //     Storage::disk('public')->put($imageName, base64_decode($image));

    //     // // Save the image name in the database
    //     // $signature = new Signature();
    //     // $signature->image = $imageName;
    //     // $signature->save();

    //     return response()->json(['success' => 'Signature saved successfully!']);
    // }

    public function handleRequest(Request $request)
    {
        $data = $request->all();
        $base64Image = $request->input('chosen_file_image');
    
        $extension = explode('/', mime_content_type($base64Image))[1];
        $filename = 'image_' . time() . '.' . $extension;
        $decodedImage = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Image));
    
        Storage::disk('public')->put('files/' . $filename, $decodedImage);
    
        $document = new Document();
        $document->user_id = auth()->user()->id;
        $document->document_name = $request->input('document_name');
        $document->resep_email = json_encode($request->input('resep_email'));
        $document->resep_name = json_encode($request->input('resep_name'));
        $document->chosen_file_image = $filename;
        $document->message = $request->input('message');
    
        if ($request->input('signature')) {
            $document->signature = json_encode($request->input('signature'));
        }
    
        if ($request->input('draggable_inputs')) {
            $document->draggable_inputs = json_encode($request->input('draggable_inputs'));
        }
    
        if ($request->input('signatures')) {
            $document->signatures = json_encode($request->input('signatures'));
        }
    
        if ($request->input('resep_email')) {
            $document->status = 'pending';            
        }else{
            $document->status = 'completed';
        }
        $document->save();
    
        $documentId = $document->id;
        if ($request->input('resep_email')) {
            $resepEmails = $request->input('resep_email');
            $resepNames = $request->input('resep_name');
    
            foreach ($resepEmails as $key => $email) {
                SendDocumentJob::dispatch($email, $resepNames[$key], $document);
            }
        }
    
        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => 'Data received successfully'
        ]);
    }

    public function getsig(request $request){
          // Validate incoming request data
        $validatedData = $request->validate([
            'signature_data_url' => 'required|string' // You may need to adjust the validation rules
        ]);
        $signatureDataUrl = $validatedData['signature_data_url'];
        $fileName = 'signature_' . uniqid() . '.png';
        $filePath = public_path('signatures/' . $fileName);
        file_put_contents($filePath, base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $signatureDataUrl)));
        $user = new Signature();
       $user->user_id = auth()->user()->id;
       $user->drawn_sig = $fileName;
       $user->save();
        return redirect()->back()->with('success_message', 'Signature saved successfully!');
    }


public function savetyped(Request $request)
{
    // Validate incoming request data
    $validatedData = $request->validate([
        'user_name' => 'required|string',
        'text_color' => 'required|string',
        'font_style' => 'required|string',
        'font_size' => 'required|integer|min:1|max:100',
        'slope' => 'required|integer|min:-20|max:20',
        'imageBase64' => 'required|string', // Ensure imageBase64 is provided
    ]);

    $imageData = $request->input('imageBase64');
    $imageData = str_replace('data:image/png;base64,', '', $imageData);
    $imageData = str_replace(' ', '+', $imageData);
    $decodedImage = base64_decode($imageData);

    $imageName = 'image_' . time() . '.png';
    $directoryPath = public_path('signatures');

    // Ensure the directory exists
    if (!file_exists($directoryPath)) {
        mkdir($directoryPath, 0777, true);
    }

    $filePath = $directoryPath . '/' . $imageName;

    try {
        // Create image resource from decoded data
        $image = imagecreatefromstring($decodedImage);

        if (!$image) {
            throw new \Exception('Failed to create image from string.');
        }

        // Allocate a color for transparency
        $transparencyIndex = imagecolorallocatealpha($image, 0, 0, 0, 127);

        // Set the transparency color as transparent
        imagecolortransparent($image, $transparencyIndex);

        // Save the image with transparency
        imagesavealpha($image, true);

        // Save the modified image to the target path
        imagepng($image, $filePath);

        // Free up memory
        imagedestroy($image);

        // Optionally, you can save $imageName to the database
        $user = new Signature();
        $user->user_id = auth()->user()->id;
    $user->create_sig = $imageName;
    $user->save();
        return redirect()->back()->with('success', 'Image saved successfully without background!');
    } catch (\Exception $e) {
        // Handle any exceptions or errors
        return redirect()->back()->with('error', 'Failed to save image.');
    }
}

public function deleteImage(Request $request)
{
    $image = $request->input('image');

    $filePath = public_path('signatures/'. $image);
    if (File::exists($filePath)) {
        File::delete($filePath);
    }
    Signature::where('drawn_sig', $image)->delete();
    return response()->json(['success' => true]);
}



public function imageDelete(Request $request)
{
    $imageId = $request->input('image_id');
    $signature = Signature::where('create_sig', $imageId)->first();

    if ($signature) {
        $filePath = public_path('signatures/' . $imageId);
        if (File::exists($filePath)) {
            File::delete($filePath);
        }
        $signature->delete();
        return response()->json(['success' => true]);
    } else {
        return response()->json(['success' => false, 'message' => 'Image not found']);
    }
}


}



