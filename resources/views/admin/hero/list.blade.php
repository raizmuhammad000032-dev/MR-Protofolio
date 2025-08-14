@extends('admin.adminmaster')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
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
                        <h5 class="bg-dark p-3 text-center"><strong>Hero List</strong></h5>
                            <a href="{{url('hero/create')}}" class="btn btn-info btn-lg"> Add New</a>
                        </div>
                        <div class="card-body">
                            <table class="table table-responsive table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>POP:</th>
                                            <th>Name:</th>
                                            <th>title:</th>
                                            <th>image:</th>
                                            <th>Status:</th>
                                            <th>Action:</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($heros as $hero)
                                        @php
                                       $image="";
                                       if($hero->image !=""){
                                        $image='public/admin/heropic/'.$hero->image;
                                       }
                                       else{
                                         $image ='public/dummy.jpg';
                                       }
                                     @endphp
                                        <tr>
                                           <td>{{$hero->pop}}</td>
                                           <td>{{$hero->name}}</td>
                                           <td>{{$hero->title}}</td>
                                           <td>
                                               <img src="{{url($image)}}" alt="" class="img-fluid" width="50">
                                            </td>
                                            <td>
                                             @if($hero->status===0)
                                             <a href="{{url('hero/status/' .$hero->id .'?status=1')}}" class="btn btn-warning">enable</a>
                                             @else
                                             <a href="{{url('hero/status/' .$hero->id. '?status=0')}}" class="btn btn-danger">disable</a>
                                             @endif
                                            </td>
                                            <td>
                                                <a href="{{url('hero/edite', $hero->id)}}" class="btn btn-warning">edite</a>
                                                <a href="{{url('hero/delete', $hero->id)}}" class="btn btn-danger">X</a>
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