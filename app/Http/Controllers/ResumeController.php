<?php

namespace App\Http\Controllers;
use DB;
use Illuminate\Http\Request;

class ResumeController extends Controller
{
    public function list(){
        // dd('resume');
        $resumes =DB::table('resume')->get();
        return view('admin.resume.list', compact('resumes'));
    }

    public function create(){
        // dd('resume create');
     

        return view('admin.resume.create');
    }

    public function insert(Request $req){
        
        // dd($req->all());
    
        $resume=[
            'title'=>$req->title,
            'education'=>$req->education,
            'school'=>$req->school,
            'description'=>$req->description,
            'date'=>$req->date,
            
        ];
        DB::table('resume')->insert($resume);
        // dd('inserted');
        return redirect('resume/list');
    }

    public function delete($id){
        // dd('delete');
        DB::table('resume')->where('id', $id)->delete();
        return back();
    }

    public function edite($id){
        // dd('edie');
        $resume=DB::table('resume')->where('id',$id)->first();
        return view('admin.resume.edite', compact('resume'));
    }

    public function update(Request $req, $id){
        // dd($req->all());

        $resume=[
            'title'=>$req->title,
            'education'=>$req->education,
            'school'=>$req->school,
            'description'=>$req->description,
            'date'=>$req->date,
            
        ];
        DB::table('resume')->where('id', $id)->update($resume);
        return redirect('resume/list');
    }
    public function status($id){
        $status= $_GET['status'] ?? 0;
        $check =DB::table('resume')->where('id', $id)->update(['status'=>$status]);
        
        return back();
    }
}
