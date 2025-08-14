@extends('frontend.frontendmaster')
@section('body')
<section class="hero-wrap js-fullheight" style="background-image: url(../../public/frontassets/images/bg_1.jpg);" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-12 ftco-animate pb-5 mb-3 text-center">
        <h1 class="mb-3 bread">Blog Single Post</h1>
        <p class="breadcrumbs"><span class="mr-2"><a href="{{url('frontend/index')}}" class="btn btn-primary w-15">Home <i class="ion-ios-arrow-forward"></i></a></span> <span class="mr-2"><a href="{{url('frontend/index')}}" class="btn btn-primary w-25">Blog <i class="ion-ios-arrow-forward"></i></a></span></p>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section">
  <div class="container">
    <div class="row">
      <div class="col-lg-8 ftco-animate">
        <h2 class="mb-3">{{$blogs->title}}</h2>
        <p>
          <img src="{{url('public/admin/blogpic/',$blogs->image)}}" alt="" class="img-fluid">
        </p>
        <p> {{$blogs->longdes}}</p>



        <div class="pt-5 mt-5">
          <h3 class="mb-5">{{$comment_count}} Comments</h3>
          <ul class="comment-list">
            @foreach($comments as $comment)
            <li class="comment">
              <div class="vcard bio">
                <img src="{{url('public/admin/commentpic/',$comment->image)}}" alt="Image placeholder" class="img-fluid  rounded-circle">
              </div>
              <div class="comment-body">
                <h3>{{$comment->name}}</h3>
                <div class="meta">{{$comment->created_at}}</div>
                <p>{{$comment->comment}}</p>
                <!-- <p><a href="#" class="reply">Reply</a></p> -->
              </div>
            </li>
            @endforeach
          </ul>
          <!-- END comment-list -->

          <div class="comment-form-wrap pt-5">
            <h3 class="mb-5">Leave a comment</h3>
            <form action="{{url('comments_insert')}}" class="p-5 bg-dark" method="post" enctype="multipart/form-data">
              @csrf
              <div class="form-group">
                <label for="name">Name *</label>
                <input type="text" class="form-control" id="name" name="name">
                <input type="hidden" class="form-control" id="name" name="blog_id" value="{{$blogs->id}}">
              </div>
              <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" class="form-control" id="email" name="email">
              </div>
              <div class="form-group">
                <label for="website">Website</label>
                <input type="url" class="form-control" id="website" name="website">
              </div>
              <div class="form-group">
                <label for="website">Imade</label>
                <input type="file" class="form-control" id="website" name="file">
              </div>

              <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" cols="30" rows="10" class="form-control" name="comment"></textarea>
              </div>
              <div class="form-group">
                <button type="submit" value="Post Comment" class="btn py-3 px-4 btn-primary form-control bg-primary"> Send Post</button>
              </div>

            </form>
          </div>
        </div>

      </div> <!-- .col-md-8 -->
      <div class="col-lg-4 sidebar ftco-animate">


        <div class="sidebar-box ftco-animate">
          <h3 class="heading-sidebar">Recent Blog</h3>

          @foreach($bloges as $bl)
          <div class="block-21 mb-4 d-flex">
            <a class="blog-img mr-4" style="">
              <img src="{{url('public/admin/blogpic/',$bl->image)}}" alt="" class="img-fluid">
            </a>
            <div class="text">
              <h3 class="heading"><a href="{{url('frontend/single',$bl->id)}}">{{$bl->title}}</a></h3>
              <div class="meta">
                <div><a href="#"><span class="icon-calendar"></span> {{$bl->created_at}}</a></div>
                <div><a href="#"><span class="icon-person"></span> Admin</a></div>
                <div><a href="#"><span class="icon-chat"></span> 19</a></div>
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>

    </div>
  </div>
</section> <!-- .section -->
@endsection