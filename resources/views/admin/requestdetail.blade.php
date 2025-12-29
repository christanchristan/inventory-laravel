@extends("admin.master")
@section("content")
<hr>
@if(session('success'))
        <div class="alert alert-info alert-dismissable">
          <a class="panel-close close" data-dismiss="alert">×</a> 
          <i class="fa fa-coffee"></i>
        <strong>. ተሳክቷል</strong>. {{session('success')}}.
        </div>
        @endif
        @if(session('fail'))
        <div class="alert alert-danger alert-dismissable">
          <a class="panel-close close" data-dismiss="alert">×</a> 
          <i class="fas fa-exclamation-circle"></i>
        <strong>.Oops.. </strong>. {{session('fail')}}.
        </div>
        @endif
<div class="card col-sm-6 offset-3">
<div class="card-header bg-primary">
<h4>መለያ ኮድ ያስገቡ</h4>
</div>
@foreach($requests as $req)
<div class="card-body">
<img src="" alt="item profile">
<p><b>{{$req->itemtype}}</b> {{$req->model}} {{$req->brand}}</p><br>
<p>ለ {{$req->department}} ዲፓርትመንት</p>
<form action="{{url('/submit/reference/'.$req->id)}}" method="post">
@csrf
<input type="text" class="form-control" name="reference_no" required="እባክዎ የመለያ ኮዱን ያስገቡ "><br>
<input type="submit" value="መለያ ኮድ ላክ" class="btn btn-primary">
</form>
</div>
@endforeach
</div>
@endsection