@extends('admin.adminmaster')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">About</a></li>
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
                            <form action="{{url('about/update', $about->id)}}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-sm-10">
                                        <div class="form-group">
                                            <label for="">name</label>
                                            <input type="text" name="name" id="" class="form-control"  value="{{$about->name}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="">DOB</label>
                                            <input type="date" name="dob" id="" class="form-control"  value="{{$about->dob}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="">email:</label>
                                            <input type="text" name="email" id="" class="form-control"  value="{{$about->email}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="">title:</label>
                                            <input type="text" name="title" id="" class="form-control"  value="{{$about->title}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="">phone:</label>
                                            <input type="text" name="phone" id="" class="form-control"  value="{{$about->phone}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="">Address:</label>
                                            <input type="text" name="address" id="" class="form-control"  value="{{$about->address}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="">zipcode</label>
                                            <input type="number" name="zip_code" id="" class="form-control"  value="{{$about->zip_code}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="">projects</label>
                                            <input type="number" name="projects" id="" class="form-control"  value="{{$about->projects}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="">image:</label>
                                            <input type="file" name="file" id="" class="form-control">
                                            <input type="hidden" name="old_file" id="" class="form-control" value="{{$about->image}}">
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="form-group mt-4">
                                            <button type="sumbit" class="form-control btn btn-warning">submit</button>
                                        </div>
                                    </div>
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