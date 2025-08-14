@extends('admin.adminmaster')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">message</a></li>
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
                           <h5 class="bg-dark p-3 text-center"><strong>Client Messages</strong></h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-responsive table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            
                                           
                                            <th>id:</th>
                                            <th>Name:</th>
                                            <th>email:</th>
                                            <th>subject:</th>
                                            <th>messages:</th>
                                        
                                            <th>Action:</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($messages as $message)
                                      
                                        <tr>
                                           
                                           <td>{{$message->id}}</td>
                                           <td>{{$message->name}}</td>
                                           <td>{{$message->email}}</td>
                                           <td>{{$message->subject}}</td>
                                           
                                           
                                            <td>{{$message->message}}</td>
                                            <td>
                                               
                                                <a href="{{url('message/delete', $message->id)}}" class="btn btn-danger btn-sm mt-2">X</a>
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