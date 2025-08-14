@extends('admin.adminmaster')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">services</a></li>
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
                        <h5 class="bg-dark p-3 text-center"><strong>Services List</strong></h5>

                            <a href="{{url('services/create')}}" class="btn btn-info btn-lg"> Add New</a>
                        </div>
                        <div class="card-body">
                            <table class="table table-responsive table-bordered mt-4">
                                <thead>
                                    <tr>
                                        <th>Id:</th>
                                        <th>Services Name</th>
                                        <th>Icon</th>
                                        <th>status:</th>
                                        <th>Action:</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($services as $ser)
                                  <tr>
                                        <td>{{$ser->id}}</td>
                                        <td>{{$ser->services}}</td>
                                        <td>{{$ser->icon}}</td>
                                        <td>
                                            @if($ser->status===0)
                                            <a href="{{url('services/status/' .$ser->id .'?status=1')}}" class="btn btn-warning">enable</a>
                                            @else
                                            <a href="{{url('services/status/' .$ser->id. '?status=0')}}" class="btn btn-danger">disable</a>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{url('services/edite', $ser->id)}}" class="btn btn-warning btn-sm">E</a>
                                            <a href="{{url('services/delete', $ser->id)}}" class="btn btn-danger btn-sm mt-2">X</a>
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