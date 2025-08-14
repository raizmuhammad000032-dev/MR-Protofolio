<?php

namespace App\Http\Controllers;
use DB;
use Illuminate\Http\Request;

class BlogsController extends Controller
{
    public function create(){
        // dd('blogs create');
        return view('admin.blogs.create');
    }

    public function list(){
        // dd('list');
        $blogs =DB::table('blogs')->get();
        return view('admin.blogs.list', compact('blogs'));
    }

    public function insert(Request $req){
        // dd($req->all());
        $image="";
        if($req->has('file'))
        {
            $file=$req->file('file');
            $image= $file->getClientOriginalName();
            $file->move('public/admin/blogpic/', $image);
        }
        $blog =[
            
            'title'=>$req->title,
            'description'=>$req->description,
            'longdes'=>$req->longdes,
            'image'=>$image,
        ];

        DB::table('blogs')->insert($blog);
        
        // dd('inserted data');
        return redirect('blogs/list');

    }

    public function delete($id){
        // dd('del');
        $project =DB::table('blogs')->where('id', $id)->first();
        $path = public_path('') . '/admin/blogpic/'. $project->image;

        if(file_exists($path) && is_file($path)){
            unlink($path);
        }
        DB::table('blogs')->where('id', $id)->delete();
        return back();
    }

    public function edite($id){
        $blogs= DB::table('blogs')->where('id', $id)->first();

        return view('admin.blogs.edite', compact('blogs'));
    }

    public function update(Request $req, $id){
            // dd($req->all());
            $img="";
            if($req->has('file')){
                $file=$req->file('file');
                $img= $file->getClientOriginalName();
                $file->move('public/admin/blogpic/', $img);
            }
            else{
                $img=$req->old_file;
            }
            $data= [
                'title'=>$req->title,
                'description'=>$req->description,
                'longdes'=>$req->longdes,
                'image'=>$img,
            ];
            // dd($data);
            DB::table('blogs')->where('id', $id)->update($data);
            return redirect('blogs/list');
    }

    public function status($id){
        $status= $_GET['status'] ?? 0;
        $check =DB::table('blogs')->where('id', $id)->update(['status'=>$status]);
        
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
