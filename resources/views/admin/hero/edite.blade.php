@extends('admin.adminmaster')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Hero</a></li>
                <li class="breadcrumb-item active">Edite</li>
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
                            <form action="{{url('hero/update', $herodata->id)}}" method="post" enctype="multipart/form-data">
                                @csrf 
                                <div class="form-group">
                                    <label for="">Pop</label>
                                    <input type="text" name="pop" id="" class="form-control" value="{{$herodata->pop}}">
                                </div>
                                <div class="form-group">
                                    <label for="">name:</label>
                                    <input type="text" name="name" id="" class="form-control" value="{{$herodata->name}}">
                                </div>
                                <div class="form-group">
                                    <label for="">title:</label>
                                    <input type="text" name="title" id="" class="form-control" value="{{$herodata->title}}">
                                </div>
                                <div class="form-group">
                                    <label for="">image:</label>
                                    <input type="file" name="file" id="" class="form-control">
                                    <input type="hidden" name="old_file" id="" class="form-control" value="{{$herodata->image}}">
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