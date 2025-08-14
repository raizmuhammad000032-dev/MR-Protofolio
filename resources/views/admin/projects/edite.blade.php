@extends('admin.adminmaster')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Projects</a></li>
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
                            <form action="{{url('projects/update', $projects->id)}}" method="post" enctype="multipart/form-data">
                                @csrf

                                <div class="form-group">
                                    <label for="">Image</label>
                                    <input type="file" name="file" id="" class="form-control">
                                    <input type="hidden" name="old_file" id="" class="form-control" value="{{$projects->image}}">
                                </div>

                                <div class="form-group">
                                    <label for="">Name:</label>
                                    <input type="text" name="project" class="form-control" value="{{$projects->project}}">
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