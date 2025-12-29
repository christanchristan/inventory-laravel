@extends("user.master")
@section("content")
<hr>
<h4 class="text-primary">የ እርስዎ ጥያቄዎች</h4>
@foreach($request as $req)
<hr>
<div class="card col-sm-8">
<div class="card-header bg-primary">
<a href="{{url('/delete/myrequest/'.$req->id)}}"><i class="fas fa-trash-alt" style="float:right;"></i></a>
</div>
<div class="card-body">
የእቃ አይነት {{$req->itemtype}}<br>
ብዛት {{$req->quantity}}<br>
ሞዴል {{$req->model}}
ብራንድ {{$req->brand}}<br>
የተላከበት ቀን 
@if($request==null)
<span class="text text-danger">No Date saved</span>
@else
{{$req->created_at->diffForHumans()}}
@endif
<div style="float:right;">
@if($req->admin=="approved")
<span class="text-info">በ {{$req->reference_no}} ኮድ ወጪ ስለተደረገ ስቶር ክፍል ማውጣት ይችላሉ</span>
@elseif($req->head=="approved")
<span class="text-info">በመታየት ላይ</span>
@else
  <span class="text-info">አልታየም</span>
@endif
</div>
</div></div>
@endforeach
@endsection