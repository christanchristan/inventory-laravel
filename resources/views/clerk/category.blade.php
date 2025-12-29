@extends("clerk.master")
@section("content")
<hr>
      <div class="card">
        <div class="card-header bg-primary">
            </div>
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
            <!-- /.card-header -->
            <div class="card-body">
              <table class="table table-hover text-nowrap">
                <thead>
                  <tr>
                    <th style="width: 10px">#</th>
                    <th>መለያ ኮድ</th>
                    <th>የምድብ ስም</th>
                    <th>የተመዘገበበት ቀን</th>
                    <th>ስለ ምድቡ</th>
                    <th>ማስተካከያ</th>
                  </tr>
                </thead>
                <tbody>
                    @php($i=1)
                    @foreach($categories as $category)
                  <tr>
                    <td>{{$i++}}</td>
                    <td>{{$category->categorycode}}</td>
                    <td>{{$category->categoryname}}</td>
                    <td>
                    @if($category->created_at==null)
                    <span class="text text-danger">Date was not saved</span>
                    @else
                    {{$category->created_at->diffForHumans()}}
                    @endif
                    </td>
                    <td>{{$category->description}}</td>
                    <td><a href="{{url('/update/category/'.$category->id)}}"><i class="fas fa-pencil-alt"></i></a></td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
            </div>
 @endsection