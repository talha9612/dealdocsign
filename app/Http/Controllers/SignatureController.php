<?php

namespace App\Http\Controllers;

use App\Mail\SendDocumentJob;
use App\Models\CreateSign;
use App\Models\Document;
use App\Models\DrawnSign;
use App\Models\UploadSign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManagerStatic as Image;
use Str;
use GuzzleHttp\Client;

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
        $chosenFileImage = $request->input('chosen_file_image');
    
        if (Str::startsWith($chosenFileImage, 'data:image/')) {
            // Base64 encoded image
            $extension = explode('/', mime_content_type($chosenFileImage))[1];
            $filename = 'image_' . time() . '.' . $extension;
            $decodedImage = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $chosenFileImage));
            Storage::disk('public')->put('files/' . $filename, $decodedImage);
        } else {
            // URL image
            $filename = basename($chosenFileImage);
            $extension = pathinfo($filename, PATHINFO_EXTENSION);
            $imageData = file_get_contents($chosenFileImage);
            $fp = fopen($filename, 'w');
            fwrite($fp, $imageData);
            fclose($fp);
            Storage::disk('public')->put('files/' . $filename, file_get_contents($filename));
            unlink($filename); // remove the temporary file
        }
    

    $document = new Document();
    $document->user_id = auth()->user()->id;
    $document->primary_id = Str::random(10);
    $document->view = '1';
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
        $document->expires_at = now()->addHours(24); // set expires_at to 24 hours from now
    } else {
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
}

public function getsig(Request $request)
{
    // Validate incoming request data
    $validatedData = $request->validate([
        'signature_data_url' => 'required|string' // Adjust the validation rules if needed
    ]);

    $signatureDataUrl = $validatedData['signature_data_url'];
    $fileName = 'signature_' . uniqid() . '.png';
    $filePath = public_path('signatures/' . $fileName);
    file_put_contents($filePath, base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $signatureDataUrl)));

    DrawnSign::where('user_id', auth()->user()->id)->delete();

    $user = new DrawnSign();
    $user->user_id = auth()->user()->id;
    $user->drawn_sig = $fileName;
    $user->ip_address = request()->ip();

    $user->save();

    return response()->json(['success' => 200]);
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

        CreateSign::where('user_id', auth()->user()->id)->delete();


        // Optionally, you can save $imageName to the database
        $user = new CreateSign();
        $user->user_id = auth()->user()->id;
        $user->create_sig = $imageName;
        $user->ip_address = request()->ip();
    $user->save();


    return response()->json(['success' => 200]);
} catch (\Exception $e) {
    return response()->json(['error' => 500]);
}
}


public function deleteImage(Request $request)
{
    $image = $request->input('image');

    $filePath = public_path('signatures/'. $image);
    if (File::exists($filePath)) {
        File::delete($filePath);
    }
    DrawnSign::where('drawn_sig', $image)->delete();
    return response()->json(['success' => true]);
}



public function imageDelete(Request $request)
{
    $imageId = $request->input('image_id');
    $signature = CreateSign::where('create_sig', $imageId)->first();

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



public function edit(){
    return view('document.edit-template');
}

public function SignInput(){
    $data['drawSignatures'] = DrawnSign::where('user_id',auth()->user()->id)->orderBy('id','DESC')->take(1)->get();
    $data['createSignatures'] = CreateSign::where('user_id',auth()->user()->id)->orderBy('id','DESC')->take(1)->get();
    $data['myTemaplates'] = Document::where('user_id',auth()->user()->id)->get();
    $view = view('ajax.singature-input',$data);
    return response(['success' => true, 'data' => $view->render()]);
}


public function SignCanvas(){
    $data['drawSignatures'] = DrawnSign::where('user_id',auth()->user()->id)->orderBy('id','DESC')->take(1)->get();
    $data['createSignatures'] = CreateSign::where('user_id',auth()->user()->id)->orderBy('id','DESC')->take(1)->get();
    $data['myTemaplates'] = Document::where('user_id',auth()->user()->id)->get();
    $view = view('ajax.create-signature',$data);
    return response(['success' => true, 'data' => $view->render()]);
}

public function uploadSign(){
    $data['uploadSignatures'] = UploadSign::where('user_id',auth()->user()->id)->orderBy('id','DESC')->take(1)->get();
    $data['myTemaplates'] = Document::where('user_id',auth()->user()->id)->get();
    $view = view('ajax.upload-signature',$data);
    return response(['success' => true, 'data' => $view->render()]);
}


public function uploadSignature(Request $request)
{
    $file = $request->file('upload_sig');
    $filename = time() . '.' . $file->getClientOriginalExtension();

    // Delete existing signature image
    $existingSignature = UploadSign::where('user_id', auth()->user()->id)->first();
    if ($existingSignature) {
        Storage::disk('public')->delete('signatures/' . $existingSignature->upload_sig);
        $existingSignature->delete();
    }

    Storage::disk('public')->putFileAs('signatures', $file, $filename);

    $uploadSign = new UploadSign();
    $uploadSign->user_id = auth()->user()->id;
    $uploadSign->upload_sig = $filename;
    $uploadSign->ip_address = request()->ip();
    $uploadSign->save();

    return response()->json(['message' => 'Signature uploaded successfully']);
}
}


