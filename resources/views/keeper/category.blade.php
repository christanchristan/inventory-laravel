@extends("keeper.master")
@section("content")
      <div class="card">
        <div class="card-header">
        @if(session('success'))
        <div class="alert alert-info alert-dismissable">
          <a class="panel-close close" data-dismiss="alert">×</a> 
          <i class="fa fa-coffee"></i>
          </div>
        <strong>.ተሳክቷል </strong>. {{session('success')}}.
        </div>
        @endif
        @if(session('fail'))
        <div class="alert alert-danger alert-dismissable">
          <a class="panel-close close" data-dismiss="alert">×</a> 
          <i class="fas fa-exclamation-circle"></i>
        <strong>.Oops.. </strong>. {{session('fail')}}.
        </div>
        @endif
            <div class="card-body">
                
              <table class="table table-hover text-nowrap">
                <thead class="bg-info">
                  <tr>
                    <th style="width: 10px">#</th>
                    <th>የ ምድቡ መለያ ኮድ</th>
                    <th>የምድቡ ስም</th>
                    <th>የተቀመጠበት መጋዘን</th>
                    <th>ስለ ምድቡ</th>
                  </tr>
                </thead>
                <tbody>
                    @php($i=1)
                    @foreach($categories as $category)
                  <tr>
                    <td>{{$i++}}</td>
                    <td>{{$category->categorycode}}</td>
                    <td>{{$category->categoryname}}</td>
                    <td>{{$category->warehouse}} </td>
                    <td>{{$category->description}}</td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
 @endsection