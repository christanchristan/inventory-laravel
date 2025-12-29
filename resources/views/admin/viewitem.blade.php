@extends("admin.master")
@section("content")
<hr>
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header bg-primary">
                        
                  @if(session('success'))
              <div class="alert alert-info alert-dismissable">
                <a class="panel-close close" data-dismiss="alert">×</a> 
                <i class="fa fa-coffee"></i>
              <strong>.Well done</strong>. {{session('success')}}.
              </div>
              @endif
              @if(session('fail'))
              <div class="alert alert-danger alert-dismissable">
                <a class="panel-close close" data-dismiss="alert">×</a> 
                <i class="fas fa-exclamation-circle"></i>
              <strong>.Oops.. </strong>. {{session('fail')}}.
              </div>
              @endif
                    <h3 class="card-title"> በክምችቱ ውስጥ ያሉ ዕቃዎች 
              <span class="badge badge-danger"> {{count($items)}}</span>
              </h3>
              <div class="card-tools">
              <form action="{{url('/admin/search/item')}}" method="post">
              @csrf
                <div class="input-group input-group-sm" style="width: 150px;">
                  <input type="search" name="table_search" class="form-control float-right" placeholder="ፈልግ">
                  <div class="input-group-append">
                    <button type="submit" class="btn btn-default">
                      <i class="fas fa-search"></i>
                    </button>
                  </div>
                </div>
                </form>
              </div>
            </div>
            <div class="card-body table-responsive p-0 ">
              <table class="table table-hover text-nowrap">
                <thead>
                  <tr>
                    <th>ምስል</th>
                    <th>የእቃ ኮድ</th>
                    <th>የእቃ ስም</th>
                    <th>የተመዘገበበት ቀን</th>
                    <th>ብዛት</th>
                    <th>የአንዱ ዋጋ (ETB)</th>
                    <th> ጠቅላላ ዋጋ (ETB)</th>
                    <th>ብራንድ</th>
                    <th>ምድብ</th>
                    <th>ወጪ ይፃፉ</th>
                    <th>ሁኔታ</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                  <tr>
                    <td><img src="{{asset($item->item_photo_path)}}" alt="img" widht="30px" height="40px"></td>
                    <td>{{$item->itemcode}}</td>
                    <td>{{$item->itemname}}</td>
                    <td>@if($item->created_at==null)
                    <span class="text text-danger">Date is not Saved</span>
                      @else
                      {{$item->created_at->diffForHumans()}}
                      @endif
                    </td>
                    <td>
                      @if($item->quantity < 5)
                      {{$item->quantity}}
                      <i class="fas fa-exclamation-triangle text-danger"></i>
                      @else
                      {{$item->quantity}}
                      @endif</td>
                    <td>{{$item->unit_price}}</td>
                    <td>{{($item->quantity)*($item->unit_price)}}</td>
                    <td>{{$item->brand}}</td>
                    <td>{{$item->category}}</td>
                    <td><a href="{{url('/withdraw/'.$item->id)}}"> <i class="fas fa-reply-all"></i></a></td>
                    <td>@if($item->status=="active")
                    <a href="{{url('/inactive/item/'.$item->id)}}" class="btn btn-primary">{{$item->status}}</a>
                    @else
                    <a href="{{url('/active/item/'.$item->id)}}" class="btn btn-default" >{{$item->status}}</a>
                    @endif
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
@endsection