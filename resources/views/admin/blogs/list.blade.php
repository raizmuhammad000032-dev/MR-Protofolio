@extends('admin.adminmaster')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">blogs</a></li>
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
                        <h5 class="bg-dark p-3 text-center"><strong>Blog List</strong></h5>

                            <a href="{{url('blogs/create')}}" class="btn btn-info btn-lg"> Add New</a>
                        </div>
                        <div class="card-body">
                            <table class="table table-responsive table-bordered mt-4">
                                <thead>
                                    <tr>
                                        <th>Id:</th>
                                        <th>title</th>
                                        <th>description:</th>
                                        <th>longsdescription:</th>
                                        <th>image:</th>
                                        <th>Date:</th>
                                        <th>status:</th>
                                        <th>Action:</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($blogs as $blog)

                                    @php 
                                    $image="";
                                       if($blog->image !=""){
                                        $image='public/admin/blogpic/'.$blog->image;
                                       }
                                       else{
                                         $image ='public/dummy.jpg';
                                       }

                                    @endphp
                                  <tr>
                                        <td>{{$blog->id}}</td>
                                        <td>{{$blog->title}}</td>
                                        <td>{{$blog->description}}</td>
                                        <td> <textarea id="">{{$blog->longdes}}</textarea></td>
                                        <td>{{$blog->created_at}}</td>
                                        <td>
                                            <img src="{{url($image)}}" alt="" class="img-fluid" width="50">
                                        </td>
                                        <td>
                                            @if($blog->status===0)
                                            <a href="{{url('blogs/status/' .$blog->id .'?status=1')}}" class="btn btn-warning">enable</a>
                                            @else
                                            <a href="{{url('blogs/status/' .$blog->id. '?status=0')}}" class="btn btn-danger">disable</a>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{url('blogs/edite', $blog->id)}}" class="btn btn-warning btn-sm">E</a>
                                            <a href="{{url('blogs/delete', $blog->id)}}" class="btn btn-danger btn-sm mt-2">X</a>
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