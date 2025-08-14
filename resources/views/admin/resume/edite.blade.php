@extends('admin.adminmaster')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Resume</a></li>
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
                            <form action="{{url('resume/update', $resume->id)}}" method="post" enctype="multipart/form-data">
                                @csrf

                                <div class="form-group">
                                    <label for="">title</label>
                                    <input type="text" name="title" id="" class="form-control" value="{{$resume->title}}">
                                </div>

                                <div class="form-group">
                                    <label for="">education:</label>
                                    <input type="text" name="education" class="form-control" value="{{$resume->education}}">
                                </div>

                                <div class="form-group">
                                    <label for="">School:</label>
                                    <input type="text" name="school" class="form-control" value="{{$resume->school}}">
                                </div>
                                <div class="form-group">
                                    <label for="">description:</label>
                                    <textarea type="text" name="description" class="form-control" value="{{$resume->description}}">{{$resume->description}}</textarea>
                                </div>
                                
                                    <div class="form-group">
                                        <label for=""> date</label>
                                        <input type="text" class="form-control" name="date" placeholder="Enter role" value="{{$resume->date}}">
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