<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentFolder;
use App\Models\Folder;
use DB;
use Illuminate\Http\Request;
use Str;

class FolderController extends Controller
{
    public function index(){
        $data['folders'] = Folder::where('user_id' , auth()->user()->id)->get();
        return view('folders.index' ,$data);
    }


    public function create(){
        return view('folders.create');
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required|max:191|unique:folders,name',
        ]);
        $store = Folder::create([
            'user_id' => auth()->user()->id,
            'name' => $request->name,
            'primary_id' => Str::random(10),
        ]);

        if(!empty($store->id)){
            return redirect()->route('folders.index')->with('success' , 'Folder Created Successfully!');
        }else{
            return redirect()->route('folders.index')->with('error' , 'Something went wrong');
        }
    }

    public function edit($primary_id){
        $data['folder'] = Folder::where('primary_id',$primary_id)->firstorfail();
        return view('folders.edit' ,$data);
    }

    public function update(Request $request ,$id){
        $request->validate([
            'name' => 'required|max:191|unique:folders,name,'.$id,
        ]);
        $update = Folder::where('id',$id)->update([
            'user_id' => auth()->user()->id,
            'name' => $request->name,
        ]);

        if($update > 0){
            return redirect()->route('folders.index')->with('success' , 'Folder Updated Successfully!');
        }else{
            return redirect()->route('folders.index')->with('error' , 'Something went wrong');
        }
    }

    public function destroy($primary_id){
        $folder = Folder::where('primary_id',$primary_id)->delete();
        if($folder > 0){
            return redirect()->route('folders.index')->with('success' , 'Folder Deleted Successfully!');
        }else{
            return redirect()->route('folders.index')->with('error' , 'Something went wrong');
        }
    }

    public function show($primary_id){
        $primary = $primary_id;
        $primary = Folder::where('primary_id' , $primary_id)->firstorfail();
        $folders = DocumentFolder::where(['user_id' => auth()->user()->id , 'folder_id' => $primary->id])->get();
        return view('folders.view' , compact('folders' , 'primary'));
    }



    public function folderDelete(Request $request, $id)
    {
        $document = DocumentFolder::where('id',$id)->delete();
        if ($document) {
            return response()->json(['message' => 'Folder ID updated to null']);
        } else {
            return response()->json(['error' => 'Document not found'], 404);
        }
    }

    public function saveFolder(Request $request)
    {
        $folderId = $request->input('folder_id');
        $documentId = $request->input('document_id');
        $userId = auth()->user()->id;
        if (DocumentFolder::where('folder_id', $request->folder_id)->where('document_id', $request->document_id)->exists()) {
            return response()->json(['status' => 'exists']);
        }
        DB::table('document_folders')->insert([
            'folder_id' => $folderId,
            'document_id' => $documentId,
            'user_id' => $userId,
        ]);

        return response()->json(['success' => true]);
    }
}
