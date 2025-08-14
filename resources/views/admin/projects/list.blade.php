@extends('admin.adminmaster')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Projects</a></li>
                <li class="breadcrumb-item active">list</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->
    <section class="section dashboard">
        <div class="row">
            <!-- Left side columns -->
            <div class="col-lg-12">
                <div class="row">

                    <div class="card ">
                        <div class="card-header">
                        <h5 class="bg-dark p-3 text-center"><strong>Project List</strong></h5>

                            <a href="{{url('projects/create')}}" class="btn btn-info btn-lg"> Add New</a>
                        </div>
                        <div class="card-body">
                            <table class="table table-responsive table-bordered mt-4">
                                <thead>
                                    <tr>
                                        <th>Id:</th>
                                        <th>Projects Name:</th>
                                        <th>Image:</th>
                                        <th>Date:</th>
                                        <th>status:</th>
                                        <th>Action:</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($projects as $project)

                                    @php 
                                    $image="";
                                       if($project->image !=""){
                                        $image='public/admin/projectpic/'.$project->image;
                                       }
                                       else{
                                         $image ='public/dummy.jpg';
                                       }

                                    @endphp
                                  <tr>
                                        <td>{{$project->id}}</td>
                                        <td>{{$project->project}}</td>
                                        <td>{{$project->created_at}}</td>
                                        <td>
                                            <img src="{{url($image)}}" alt="" class="img-fluid" width="50">
                                        </td>
                                        <td>
                                            @if($project->status===0)
                                            <a href="{{url('projects/status/' .$project->id .'?status=1')}}" class="btn btn-warning">enable</a>
                                            @else
                                            <a href="{{url('projects/status/' .$project->id. '?status=0')}}" class="btn btn-danger">disable</a>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{url('projects/edite', $project->id)}}" class="btn btn-warning btn-sm">E</a>
                                            <a href="{{url('projects/delete', $project->id)}}" class="btn btn-danger btn-sm mt-2">X</a>
                                        </td>

                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
            <!-- End Left side columns -->
        </div>
    </section>
</main><!-- End #main -->
@endsection