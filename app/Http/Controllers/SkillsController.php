<?php

namespace App\Http\Controllers;
use DB;
use Illuminate\Http\Request;

class SkillsController extends Controller
{
    public function list(){
        // dd('list');
        $skills =DB::table('skills')->get();

        return view('admin.skills.list', compact('skills'));
    }
    
    public function create(){
        return view('admin.skills.create');
    }
    public function insert(Request $req){
        // dd($req->all());
        $ser=[
            'skill'=>$req->skill,
            'percent'=>$req->percent,
        ];
        DB::table('skills')->insert($ser);
        // dd('inserted');
        return redirect('skills/list');
    }

    public function delete($id){
        DB::table('skills')->where('id', $id)->delete();
        return back();
    }
    public function edite($id){
        $skills=DB::table('skills')->where('id',$id)->first();
 
         return view('admin.skills.edite', compact('skills'));
     }      // 
 

     public function update(Request $req, $id){
        // dd($req->all());
        $ser=[
            'skill'=>$req->skill,
            'percent'=>$req->percent,
        ];
        DB::table('skills')->where('id', $id)->update($ser);
        // dd('inserted');
        return redirect('skills/list');
    }

    public function status($id){
        $status= $_GET['status'] ?? 0;
        $check =DB::table('skills')->where('id', $id)->update(['status'=>$status]);
        
        return back();
    }
}
