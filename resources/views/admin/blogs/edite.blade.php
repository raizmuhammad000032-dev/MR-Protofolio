@extends('admin.adminmaster')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Blogs</a></li>
                <li class="breadcrumb-item active">Create</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->
    <section class="section dashboard">
        <div class="row">
            <!-- Left side columns -->
            <div class="col-lg-12">
                <div class="row">

                    <div class="card">
                        <div class="card-body">
                            <form action="{{url('blogs/update', $blogs->id)}}" method="post" enctype="multipart/form-data">
                                @csrf

                                
                                <div class="form-group">
                                    <label for="">Title:</label>
                                    <input type="text" name="title" class="form-control" value="{{$blogs->title}}">
                                </div>
                                <div class="form-group">
                                    <label for="">description:</label>
                                    <textarea type="text" name="description" class="form-control"
                                     value="{{$blogs->description}}">{{$blogs->description}}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="">longdescription:</label>
                                    <textarea type="text" name="longdes" class="form-control"
                                     value="{{$blogs->longdes}}">{{$blogs->longdes}}</textarea>
                                </div>
                                
                                
                                
                                <div class="form-group">
                                    <label for="">Image</label>
                                    <input type="file" name="file" id="" class="form-control">
                                    <input type="hidden" name="old_file" id="" class="form-control" value="{{$blogs->image}}">
                                </div>
                                <div class="form-group mt-4">
                                    <button type="sumbit" class="form-control btn btn-warning">submit</button>
                                </div>






                            </form>
                        </div>
                    </div>

                </div>
            </div>
            <!-- End Left side columns -->
        </div>
    </section>
</main><!-- End #main -->
@endsection