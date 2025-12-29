@extends("layouts.layout")
@section("content")
<div class="container">
    <h3 class="text text-center">የ እርስዎን ሰርፅ ያዘምኑ</h3>
    <a href="{{url('/dashboard')}}" class="btn btn-secondary" style="float:right;">ወደኋላ ተመለስ</a>
	<div class="row">
      <!-- left column -->
      <div class="col-md-3">
        <div class="text-center">
        <form action="{{url('/upload/profile/'.Auth::user()->id)}}" method="post" enctype="multipart/form-data">
           @csrf
          @if(Auth::user()->profile_photo_path==null)
          <img src="//placehold.it/100" class="avatar img-circle" alt="avatar">
          @else
          <img src="{{asset(Auth::user()->profile_photo_path)}}" class="avatar img-circle" alt="avatar">
          @endif
          <br><br>
             <div class="col">
              <div id="actions" class="row" style="margin-left:28%;">
                <input type="file" id="real-file" class="form-control"  name="profile" />
                <span id="custom-text"></span>
               </div>
                </div>
           @error("profile")
          <span class="text text-danger">{{$message}}</span><br>
          @enderror
                <br>
                <br>
          <input type="submit" value="አስቀምጥ" class="btn btn-primary">
          </form>
        </div>
      </div>
      
      <!-- edit form column -->
      <div class="col-md-9 personal-info">
        @if(session('success'))
        <div class="alert alert-info alert-dismissable">
          <a class="panel-close close" data-dismiss="alert">×</a> 
          <i class="fa fa-coffee"></i>
        <strong>.ተሳክቷል</strong>. {{session('success')}}.
        </div>
        @endif
        @if(session('fail'))
        <div class="alert alert-danger alert-dismissable">
          <a class="panel-close close" data-dismiss="alert">×</a> 
          <i class="fas fa-exclamation-circle"></i>
        <strong>.Oops.. </strong>. {{session('fail')}}.
        </div>
        @endif
        <h3>የ እርስዎ መረጃ</h3>
        @foreach($profiles as $profile)
        <form class="form-horizontal" role="form" action="{{url('/update/profile/'.Auth::user()->id)}}" method="post">
        @csrf
          <div class="form-group">
            <label class="col-lg-3 control-label">ስም:</label>
            <div class="col-lg-8">
              <input class="form-control" name="name" type="text" value="{{$profile->name}}">
            </div>
          </div>
          <div class="form-group">
            <label class="col-lg-3 control-label">ያባት ስም:</label>
            <div class="col-lg-8">
              <input class="form-control" name="lastname" type="text" value="{{$profile->lastname}}">
            </div>
            <div class="form-group">
            <label class="col-lg-3 control-label">ኢሜል:</label>
            <div class="col-lg-8">
              <input class="form-control" name="email" type="text" value="{{$profile->email}}">
            </div>
          </div>
          </div>
          <label for="" >{{Auth::user()->name}} from Department of <b>{{Auth::user()->department}}</b></label>
          <div class="form-group">
            <label class="col-md-3 control-label"></label>
            <div class="col-md-8">
              <input type="submit" class="btn btn-primary" value="አስቀምጥ">
              <span></span>
            </div>
          </div>
          </form>
          @endforeach

          <h3>የ ይለፍ ቃል መረጃ</h3>
          <form class="form-horizontal" role="form" action="{{url('/update/password')}}" method="post">
          @csrf
          <div class="form-group">
          <div class="form-group">
            <label class="col-md-3 control-label">የ ይለፍ ቃል:</label>
            <div class="col-md-8">
              <input class="form-control" type="password" name="old">
            </div>
          </div>
          <div class="form-group">
            <label class="col-md-3 control-label">አዲስ የ ይለፍ ቃል:</label>
            <div class="col-md-8">
              <input class="form-control" type="password" name="new">
            </div>
          </div>
          <div class="form-group">
            <label class="col-md-3 control-label">የ ይለፍ ቃሉን አረጋግጥ:</label>
            <div class="col-md-8">
              <input class="form-control" type="password" name="confirm">
            </div>
          </div>
          <div class="form-group">
            <label class="col-md-3 control-label"></label>
            <div class="col-md-8">
              <input type="submit" class="btn btn-primary" value="አስቀምጥ">
              <span></span>
            </div>
          </div>
        </form>
      </div>
  </div>
</div>
<hr>
@endsection