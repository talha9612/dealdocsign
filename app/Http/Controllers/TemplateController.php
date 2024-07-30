<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade as PDF;
use Str;
use Storage;

class TemplateController extends Controller
{

    public function template(){
        $data['templates'] = Template::where('user_id', auth()->user()->id)
                                    ->orWhereNull('user_id')
                                    ->get();
        return view('template.index', $data);
    }



    public function createTemplate(){
        return view('template.create');
    }

    public function storeTemplate(Request $request)
    {
        $content = $request->input('content');
        $name = $request->input('name');

        if (empty($name)) {
            return redirect()->back()->with('error', 'Name field is required!');
        }

        if (empty($content)) {
            return redirect()->back()->with('error', 'Content field is required!');
        }

        $template = new Template();
        $template->primary_id = Str::random(10);
        $template->user_id = auth()->id();
        $template->name = $name;
        $template->content = $content;
        $template->pdf = 'pdfs/' . $template->primary_id . '.pdf';
        $template->save();

        if (!Storage::exists('public/pdfs')) {
            Storage::makeDirectory('public/pdfs', 0755, true);
        }

        preg_match_all('/<img[^>]*src="([^"]+)"[^>]*>/', $content, $images);

        foreach ($images[1] as $image) {
            $fullPath = public_path($image);
            $content = str_replace($image, $fullPath, $content);
        }

        $pdf = \PDF::loadHTML($content);
        $pdfContent = $pdf->output();

        Storage::put('public/pdfs/' . $template->primary_id . '.pdf', $pdfContent);

        return redirect()->route('template')->with('success', 'Template saved successfully!');
    }

    public function viewTemplate($primary_id){
        $data['template'] = Template::where('primary_id' , $primary_id)->firstorfail();
        return view('template.view' , $data);
    }

    public function editTemplate($primary_id){
        $data['template'] = Template::where('primary_id' , $primary_id)->firstorfail();
        return view('template.edit' , $data);
    }

    public function updateTemplate(Request $request, $primary_id)
    {
        $name = $request->name;
        $content = $request->content;

        if (empty($name)) {
            return redirect()->back()->with('error', 'Name field is required!');
        }

        if (empty($content)) {
            return redirect()->back()->with('error', 'Content field is required!');
        }

        $update = Template::where('primary_id', $primary_id)->update([
            'name' => $name,
            'content' => $content,
        ]);

        // Update the PDF file
        $template = Template::where('primary_id', $primary_id)->firstorfail();
        $pdf = PDF::loadHTML($content);
        $pdf->save(public_path($template->pdf));

        if ($update > 0) {
            return redirect()->route('template')->with('success', 'Template updated successfully!');
        } else {
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }

    public function deleteTemplate(Request $request , $primary_id){
        $template = Template::where('primary_id' , $primary_id)->firstorfail();
        unlink(public_path($template->pdf)); // Delete the PDF file
        $template->delete();

        if(!empty($template)){
            return redirect()->route('template')->with('success', 'Template deleted successfully!');
        } else {
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }


    public function getTemplateContent(Request $request)
    {
        $templateId = $request->input('templateId');
        $template = Template::find($templateId);
        return $template->pdf;
    }

    public function downloadPDF($primary_id)
    {
        $template = Template::where('primary_id', $primary_id)->firstorfail();
        return response()->download(public_path($template->pdf));
    }
}
