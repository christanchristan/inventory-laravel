@extends("keeper.master")
@section("content")
          <div class="col-md-12">
            <div class="card">
              <div class="card-header p-2">
              </div>
              <div class="card-body">
                <div class="tab-content">
                  <div class="active tab-pane" id="activity">

          <div class="col-md-12">
          <div class="card card-primary card-outline">
            <div class="card-header">
              <h3 class="card-title">የ ወጪ ዝርዝር</h3>
                <form action="{{url('/search/withdraw')}}" method="post">
                @csrf
              <div class="card-tools">
                <div class="input-group input-group-sm">
                  <input type="text" name="search" class="form-control col-3" placeholder="ፈልግ">
                  <div class="input-group-append">
                    <div class="btn btn-primary">
                      <i class="fas fa-search"></i>
                    </div>
                  </div>
                </div>
              </div>
              </form>
              <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body p-0">
              <div class="mailbox-controls">
                <!-- Check all button -->
                <button type="button" class="btn btn-default btn-sm">
                  <i class="fas fa-sync-alt"></i>
                </button>
                </div>
              </div>
              <div class="table-responsive mailbox-messages">
                <table class="table table-hover table-striped">
                  <tbody>
                    @php($i=1)
                    @foreach($keep as $k)
                  <tr>
                    @if($k->status=="checked")
                    <td class="mailbox-name text"><a href="{{url('/withdraw/detail/'.$k->id)}}">የወጪ መለያ {{$k->reference_no}}</td></a>
                    @else
                   <td class="mailbox-name text-info"><a href="{{url('/withdraw/detail/'.$k->id)}}">የወጪ መለያ {{$k->reference_no}}</a></td>
                    @endif
                    <td><td class="mailbox-star"><b>{{$k->quantity}}</b> -{{$k->itemname}}</td>
                    <td class="mailbox-subject"> ለ {{$k->withdraw_department}} ዲፓርትመንት</td>
                    <td class="mailbox-date">
                      @if($k->created_at==null)
                      <span class="No Date Saved"></span>
                      @else
                      {{$k->created_at->diffForHumans()}}
                      @endif
                    </td>
                    @if($k->status=="checked")
                    <td><span class="text">ወጪ ተደርጓል</span></td>
                    @else
                    <td> <a href="{{url('/item/taken/'.$k->id)}}"> <button class="btn btn-info btn-sm">ያልወጣ</button></a></td>
                    @endif
                  </tr>
                  @endforeach
                  </tbody>
                </table>
                <!-- /.table -->
              </div>
              <!-- /.mail-box-messages -->
            </div>
            <!-- /.card-body -->
            <div class="card-footer p-0">
              <div class="mailbox-controls">
              </div>
            </div>
          </div>
          <!-- -->
@endsection