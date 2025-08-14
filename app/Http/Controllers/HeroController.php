<?php

namespace App\Http\Controllers;
use DB;
use Illuminate\Http\Request;

class HeroController extends Controller
{
    public function list(){
        // dd('hero list');
        $heros =DB::table('hero')->get();
        return view('admin.hero.list', compact('heros'));
    }

    public function create(){
        // dd('create hero');

        return view('admin.hero.create');
    }

    public function insert(Request $req){
        // dd($req->all());
        $image="";
        if($req->has('file')){
            $file=$req->file('file');
            $image = $file->getClientOriginalName();
            $file->move('public/admin/heropic/', $image);
        }
        $herodata= [
            'pop'=>$req->pop,
            'name'=>$req->name,
            'title'=>$req->title,
            'image'=>$image,
        ];
        DB::table('hero')->insert($herodata);
        // dd('inserted data');
        return redirect('hero/list');
    }

    public function edite($id){
        // dd('edite');
        $herodata=DB::table('hero')->where('id', $id)->first();
        return view('admin.hero.edite', compact('herodata'));


    }
    public function update(Request $req, $id){
        // dd($req->all());
        $image="";
        if($req->has('file')){
            $file=$req->file('file');
            $image= $file->getClientOriginalName();
            $file->move('public/admin/heropic/', $image);
        }else{
            $image=$req->old_file;
        }
        $herosdata=[
            'pop'=>$req->pop,
            'name'=>$req->name,
            'title'=>$req->title,
            'image'=>$image,
        ];
        DB::table('hero')->where('id', $id)->update($herosdata);
        return redirect('hero/list');

    }

    public function delete($id){
        // dd('delte');
        $herosdata=DB::table('hero')->where('id', $id)->first();
        $path =public_path(''). '/admin/heropic/'.$herosdata->image;
        if(file_exists($path) && is_file($path)){
            unlink($path);
        }
        DB::table('hero')->where('id', $id)->delete();
        return back();
    }
    public function status($id){
        $status= $_GET['status'] ?? 0;
        $check =DB::table('hero')->where('id', $id)->update(['status'=>$status]);
        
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
