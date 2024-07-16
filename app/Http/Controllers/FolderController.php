<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Folder;
use Illuminate\Http\Request;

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
        ]);

        if(!empty($store->id)){
            return redirect()->route('folders.index')->with('success' , 'Folder Created Successfully!');
        }else{
            return redirect()->route('folders.index')->with('error' , 'Something went wrong');
        }
    }

    public function edit($id){
        $data['folder'] = Folder::where('id',$id)->firstorfail();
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

    public function destroy($id){
        $folder = Folder::where('id',$id)->delete();
        if($folder > 0){
            return redirect()->route('folders.index')->with('success' , 'Folder Deleted Successfully!');
        }else{
            return redirect()->route('folders.index')->with('error' , 'Something went wrong');
        }
    }

    public function show($id){
        $data['folder'] = Folder::where('id',$id)->firstorfail();
        $data['documents'] = Document::where('folder_id' , $data['folder']->id)->get();
        return view('folders.view' ,$data);
    }



    public function folderUpdate(Request $request, $id)
    {
        $document = Document::find($id);
        if ($document) {
            $document->folder_id = null;
            $document->save();
            return response()->json(['message' => 'Folder ID updated to null']);
        } else {
            return response()->json(['error' => 'Document not found'], 404);
        }
    }
}
