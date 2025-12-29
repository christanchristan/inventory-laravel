@extends("head.master")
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
              <div class="card-tools">
              <form action="{{url('/head/search/item')}}" method="post">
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
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
              <table class="table table-hover text-nowrap">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>የእቃ ኮድ</th>
                    <th>የእቃ ስም</th>
                    <th>ብዛት</th>
                    <th>ብራንድ</th>
                    <th>የአንዱ ዋጋ (ETB)</th>
                    <th>ጠቅላላ ዋጋ (ETB)</th>
                  </tr>
                </thead>
                <tbody>
                   @php($i=1)
                    @foreach($items as $item)
                  <tr>
                    <td>{{$i++}}</td>
                    <td>{{$item->itemcode}}</td>
                    <td>{{$item->itemname}}</td>
                    <td>{{$item->quantity}}</td>
                    <td>{{$item->brand}}</td>
                    <td>{{$item->unit_price}}</td>
                    <td>{{$item->unit_price * $item->quantity}}</td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
@endsection