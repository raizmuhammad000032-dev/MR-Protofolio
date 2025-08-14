@extends('admin.adminmaster')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Contact</a></li>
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
                        <h5 class="bg-dark p-3 text-center"><strong>Contact List</strong></h5>

                            <a href="{{url('contact/create')}}" class="btn btn-info btn-lg"> Add New</a>
                        </div>
                        <div class="card-body">
                            <table class="table table-responsive table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            
                                           
                                            <th>id:</th>
                                            <th>email:</th>
                                            <th>phone:</th>
                                            <th>address:</th>
                                            <th>image:</th>
                                            <th>site:</th>
                                            <th>Action:</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($contacts as $contact)
                                        @php
                                       $image="";
                                       if($contact->image !=""){
                                        $image='public/admin/contactpic/'.$contact->image;
                                       }
                                       else{
                                         $image ='public/dummy.jpg';
                                       }
                                     @endphp

                                        <tr>
                                           
                                           <td>{{$contact->id}}</td>
                                           <td>{{$contact->email}}</td>
                                           <td>{{$contact->phone}}</td>
                                           <td>{{$contact->address}}</td>
                                           
                                           <td>
                                               <img src="{{url($image)}}" alt="" class="img-fluid" width="50">
                                            </td>
                                            <td>{{$contact->site}}</td>
                                            <td>
                                                <a href="{{url('contact/edite', $contact->id)}}" class="btn btn-warning btn-sm">E</a>
                                                <a href="{{url('contact/delete', $contact->id)}}" class="btn btn-danger btn-sm mt-2">X</a>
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