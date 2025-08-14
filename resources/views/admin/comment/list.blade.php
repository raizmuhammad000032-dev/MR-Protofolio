@extends('admin.adminmaster')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Comments</a></li>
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
                           <h5 class="bg-dark p-3 text-center"><strong>Comments comments</strong></h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-responsive table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            
                                           
                                            <th>id:</th>
                                            <th>Blog_id:</th>
                                            <th>Name:</th>
                                            <th>email:</th>
                                            <th>website:</th>
                                            <th>Comment:</th>
                                        
                                            <th>Action:</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($comments as $comment)
                                      
                                        <tr>
                                           
                                           <td>{{$comment->id}}</td>
                                           <td>{{$comment->blog_id}}</td>
                                           <td>{{$comment->name}}</td>
                                           <td>{{$comment->email}}</td>
                                           <td>{{$comment->website}}</td>
                                           
                                           
                                            <td>{{$comment->comment}}</td>
                                            <td>
                                               
                                                <a href="{{url('comment_delete', $comment->id)}}" class="btn btn-danger btn-sm mt-2">X</a>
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