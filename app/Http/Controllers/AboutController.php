<?php

namespace App\Http\Controllers;
use DB;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function list(){
        // dd('about list');
        $abouts =DB::table('about')->get();
        return view('admin.about.list', compact('abouts'));
    }

    public function create(){
        // dd('create');
        return view('admin.about.create');
    }

    public function insert(Request $req){
        // dd($req->all());
        $image="";
        if($req->has('file'))
        {
            $file=$req->file('file');
            $image= $file->getClientOriginalName();
            $file->move('public/admin/aboutpic/', $image);
        }
        $about=[
            'title'=>$req->title,
            'name'=>$req->name,
            'dob'=>$req->dob,
            'email'=>$req->email,
            'phone'=>$req->phone,
            'address'=>$req->address,
            'zip_code'=>$req->zip_code,
            'image'=>$image,
            'projects'=>$req->projects,
        ];

        DB::table('about')->insert($about);
        // dd('inserted data');
        return redirect('about/list');

    }
    public function delete($id){
        $herosdata=DB::table('about')->where('id', $id)->first();
        $path =public_path(''). '/admin/aboutpic/'.$herosdata->image;
        if(file_exists($path) && is_file($path)){
            unlink($path);
        }
        DB::table('about')->where('id', $id)->delete();
        return back();
    }

    public function edite($id){
    //    dd('edite');
        $about =DB::table('about')->where('id', $id)->first();
        return view('admin.about.edite', compact('about'));
    }

    public function update(Request $req, $id){
        // dd($req->all());
        $image="";
        if($req->has('file')){
            $file=$req->file('file');
            $image= $file->getClientOriginalName();
            $file->move('public/admin/aboutpic/', $image);
        }else{
            $image=$req->old_file;
        }
        $about=[
            'title'=>$req->title,
            'name'=>$req->name,
            'dob'=>$req->dob,
            'email'=>$req->email,
            'phone'=>$req->phone,
            'address'=>$req->address,
            'zip_code'=>$req->zip_code,
            'image'=>$image,
            'projects'=>$req->projects,
        ];
        DB::table('about')->where('id', $id)->update($about);
        return redirect('about/list');
    }
    public function status($id){
        $status= $_GET['status'] ?? 0;
        $check =DB::table('about')->where('id', $id)->update(['status'=>$status]);
        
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
