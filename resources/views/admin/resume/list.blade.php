@extends('admin.adminmaster')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">resume</a></li>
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
                        <h5 class="bg-dark p-3 text-center"><strong>Resume List</strong></h5>

                            <a href="{{url('resume/create')}}" class="btn btn-info btn-lg"> Add New</a>
                        </div>
                        <div class="card-body">
                            <table class="table table-responsive table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            
                                            
                                            <th>title:</th>
                                            <th>education:</th>
                                            <th>School:</th>
                                            <th>date:</th>
                                            <th>Descr:</th>
                                            <th>status:</th>
                                        
                                           
                                        
                                            <th>Action:</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($resumes as $resume)
                                     

                                        <tr>
                                          
                                           <td>{{$resume->title}}</td>
                                           <td>{{$resume->education}}</td>
                                           <td>{{$resume->school}}</td>
                                           <td>{{$resume->date}}</td>
                                           <td>
                                           <textarea >{{$resume->description}}</textarea>
                                          </td>
                                          
                                           
                                           <td>
                                               @if($resume->status===0)
                                               <a href="{{url('resume/status/' .$resume->id .'?status=1')}}" class="btn btn-warning">enable</a>
                                               @else
                                               <a href="{{url('resume/status/' .$resume->id. '?status=0')}}" class="btn btn-danger">disable</a>
                                               @endif
                                            </td>
                                    
                                          
                                            <td>
                                                <a href="{{url('resume/edite', $resume->id)}}" class="btn btn-warning btn-sm">E</a>
                                                <a href="{{url('resume/delete', $resume->id)}}" class="btn btn-danger btn-sm mt-2">X</a>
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