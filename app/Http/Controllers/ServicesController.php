<?php

namespace App\Http\Controllers;
use DB;
use Illuminate\Http\Request;

class ServicesController extends Controller
{
    public function list(){
        // dd('services create');
        $services=DB::table('services')->get();
        return view('admin.services.list', compact('services'));
    }
    public function create(){
        // dd('services create');
        return view('admin.services.create');
    }

    public function insert(Request $req){
        // dd($req->all());
        $ser=[
            'services'=>$req->services,
            'icon'=>$req->icon,
        ];
        DB::table('services')->insert($ser);
        // dd('inserted');
        return redirect('services/list');
    }
    public function delete($id){
        DB::table('services')->where('id', $id)->delete();
        return back();
    }

    public function status($id){
        $status= $_GET['status'] ?? 0;
        $check =DB::table('services')->where('id', $id)->update(['status'=>$status]);
        
        return back();
    }

    public function edite($id){
        // dd('edite');
        $services=DB::table('services')->where('id', $id)->first();

        return view('admin.services.edite', compact('services'));
    }

    public function update(Request $req, $id){
        // dd($req->all());
        $ser=[
            'services'=>$req->services,
            'icon'=>$req->icon,
        ];
        DB::table('services')->where('id', $id)->update($ser);
        // dd('inserted');
        return redirect('services/list');
    }
}
