@extends("clerk.master")
@section("content")
<hr>
<div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header bg-primary">
              <div class="card-tools">
              <form action="{{url('/clerk/search/items')}}" method="post">
              @csrf
                <div class="input-group input-group-sm" style="width: 150px;">
                  <input type="search" name="item_search" class="form-control float-right" placeholder="ፈልግ">
                  <div class="input-group-append">
                    <button type="submit" class="btn btn-default">
                      <i class="fas fa-search"></i>
                    </button>
                  </div>
                </div>
                </form>
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
              <table class="table table-hover text-nowrap">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>ምስል</th>
                    <th>የእቃ ኮድ</th>
                    <th>የእቃ ስም</th>
                    <th>የተመዘገበበት ቀን</th>
                    <th>ብዛት</th>
                    <th>የአንዱ ዋጋ (ETB)</th>
                    <th> ጠቅላላ ዋጋ (ETB)</th>
                    <th>ብራንድ</th>
                    <th>ምድብ</th>
                    <th>ማስተካከያ</th>
                  </tr>
                </thead>
                <tbody>
                   @php($i=1)
                    @foreach($items as $item)
                  <tr>
                    <td>{{$i++}}</td>
                    <td><img src="{{asset($item->item_photo_path)}}" widht="70px" height="70px" alt="img"></td>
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
                    <td>{{$item->warehouse}}</td>
                    <td><a href="{{url('/update/items/'.$item->id)}}"><i class="fas fa-pencil-alt"></i></a></td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
      </div>
@endsection