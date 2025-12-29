@extends("admin.master")
@section("content")
<hr>
  <div class="card">
  <div class="card-header bg-secondary">
 <h5 class="text"> የቅርብ ጊዜ እንቅስቃሴዎች</h5>
  </div>
  @if($notif->count()==0)
  <p class="text text-center"> ምንም የቅርብ ጊዜ እንቅስቃሴ አልተገኘም</p>
  @endif
  <div class="card-body">
  <div class="table-responsive mailbox-messages col-sm-9">
  <table class="table table-hover table-striped">
    <tbody>
      @foreach($notif as $not)
    <tr>
      <td class="mailbox-star">
      @if($not->status=="read")
      <span class="text-secondary"> {{$not->status}}</span>
      @else
      <span class="text-info">{{$not->status}}</span>
      @endif
      </td>
      <td><td class="mailbox-star">By {{$not->user_id}}</td>
      <td><td class="mailbox-star">{{$not->message}}</td>
      <td class="mailbox-date">
        @if($not->created_at==null)
        <span class="text-danger">No Date Saved</span>
        @else
        {{$not->created_at->diffForHumans()}}
        @endif
      </td>
      <td> <a href="{{url('/delete/notification/'.$not->id)}}"> <i class="fas fa-trash-alt"></i></td></a>
    </tr>
    @endforeach
    </tbody>
  </table>
  <!-- /.table -->
  </div>
 </div>
</div>
@endsection