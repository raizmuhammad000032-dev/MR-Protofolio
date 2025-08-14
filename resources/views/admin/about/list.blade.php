@extends('admin.adminmaster')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">About</a></li>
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
                        <h5 class="bg-dark p-3 text-center"><strong>About List</strong></h5>

                            <a href="{{url('about/create')}}" class="btn btn-info btn-lg"> Add New</a>
                        </div>
                        <div class="card-body">
                            <table class="table table-responsive table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            
                                            <th>title:</th>
                                            <th>Name:</th>
                                            <th>email:</th>
                                            <th>phone:</th>
                                            <th>address:</th>
                                            <th>DOB:</th>
                                            <th>project:</th>
                                            <th>Status:</th>
                                            <th>image:</th>
                                            <th>Action:</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($abouts as $about)
                                        @php
                                       $image="";
                                       if($about->image !=""){
                                        $image='public/admin/aboutpic/'.$about->image;
                                       }
                                       else{
                                         $image ='public/dummy.jpg';
                                       }
                                     @endphp

                                        <tr>
                                           <td>{{$about->title}}</td>
                                           <td>{{$about->name}}</td>
                                           <td>{{$about->email}}</td>
                                           <td>{{$about->phone}}</td>
                                           <td>{{$about->address}}</td>
                                           <td>{{$about->dob}}</td>
                                           <td>{{$about->projects}}</td>
                                          
                                           <td>
                                            @if($about->status===0)
                                            <a href="{{url('about/status/' .$about->id .'?status=1')}}" class="btn btn-warning">enable</a>
                                            @else
                                            <a href="{{url('about/status/' .$about->id. '?status=0')}}" class="btn btn-danger">disable</a>
                                            @endif
                                           </td>
                                           <td>
                                               <img src="{{url($image)}}" alt="" class="img-fluid" width="50">
                                            </td>
                                            <td>
                                                <a href="{{url('about/edite', $about->id)}}" class="btn btn-warning btn-sm">E</a>
                                                <a href="{{url('about/delete', $about->id)}}" class="btn btn-danger btn-sm mt-2">X</a>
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