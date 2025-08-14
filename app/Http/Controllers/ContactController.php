<?php

namespace App\Http\Controllers;
use DB;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function list(){
        // dd('create');
        $contacts= DB::table('contact')->get();
        return view('admin.contact.list', compact('contacts'));
    }
    public function create(){
        // dd('create');
        return view('admin.contact.create');
    }

    public function insert(Request $req){
        // dd($req->all());
        $img="";
        if($req->has('file')){
            $file=$req->file('file');
            $img= $file->getClientOriginalName();
            $file->move('public/admin/contactpic/', $img);
        }

        $contact= [
            'email'=>$req->email,
            'phone'=>$req->phone,
            'address'=>$req->address,
            'image'=>$img,
            'site'=>$req->site,
        ];
        DB::table('contact')->insert($contact);
        // dd('inserted dat');
        return redirect('contact/list');
    }

    public function delete($id){
        // dd('del');
        $project =DB::table('contact')->where('id', $id)->first();
        $path = public_path('') . '/admin/contactpic/'. $project->image;

        if(file_exists($path) && is_file($path)){
            unlink($path);
        }
        DB::table('contact')->where('id', $id)->delete();
        return back();
    }

    public function edite($id){
        $contacts= DB::table('contact')->where('id', $id)->first();

        return view('admin.contact.edite', compact('contacts'));
    }

    public function update(Request $req, $id){
        // dd($req->all());
        $img="";
        if($req->has('file')){
            $file=$req->file('file');
            $img= $file->getClientOriginalName();
            $file->move('public/admin/contactpic/', $img);
        }
        else{
            $img=$req->old_file;
        }

        $contact= [
            'email'=>$req->email,
            'phone'=>$req->phone,
            'address'=>$req->address,
            'image'=>$img,
            'site'=>$req->site,
        ];
        // dd($data);
        DB::table('contact')->where('id', $id)->update($contact);
        return redirect('contact/list');
}
}
