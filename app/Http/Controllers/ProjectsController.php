<?php

namespace App\Http\Controllers;
use DB;
use Illuminate\Http\Request;

class ProjectsController extends Controller
{
    public function create(){
        // dd('projects create');
        return view('admin.projects.create');
    }

    public function list(){
        // dd('list');
        $projects =DB::table('projects')->get();
        return view('admin.projects.list', compact('projects'));
    }

    public function insert(Request $req){
        // dd($req->all());
        $image="";
        if($req->has('file'))
        {
            $file=$req->file('file');
            $image= $file->getClientOriginalName();
            $file->move('public/admin/projectpic/', $image);
        }
        $about=[
            
            'project'=>$req->project,
            'image'=>$image,
        ];

        DB::table('projects')->insert($about);
        // dd('inserted data');
        return redirect('projects/list');

    }

    public function delete($id){
        // dd('del');
        $project =DB::table('projects')->where('id', $id)->first();
        $path = public_path('') . '/admin/projectpic/'. $project->image;

        if(file_exists($path) && is_file($path)){
            unlink($path);
        }
        DB::table('projects')->where('id', $id)->delete();
        return back();
    }

    public function edite($id){
        $projects= DB::table('projects')->where('id', $id)->first();

        return view('admin.projects.edite', compact('projects'));
    }

    public function update(Request $req, $id){


        $image="";
        if($req->has('file'))
        {
            $file=$req->file('file');
            $image= $file->getClientOriginalName();
            $file->move('public/admin/projectpic/', $image);
        }
        else{
            $image=$req->old_file;
        }
        $pro=[
            
            'project'=>$req->project,
            'image'=>$image,
        ];

        DB::table('projects')->where('id',$id)->update($pro);
        // dd('inserted data');
        return redirect('projects/list');
    }

    public function status($id){
        $status= $_GET['status'] ?? 0;
        $check =DB::table('projects')->where('id', $id)->update(['status'=>$status]);
        
        // $details=[];
        // if($status == 0){
        //     $details = [

        //         'name' => $user->name,
    
        //         'email' => 'your account has been activited on this =:' . $user->email
    
        //     ];
        // }else{
        //     $details = [

        //         'name' => $user->name,
    
        //         'email' => 'your account has been de-activated  =:' . $user->email
    
        //     ];
        // }
        // \Mail::to($user->email)->send(new \App\Mail\MyTestMail($details));
        return back();
    
    }
}
