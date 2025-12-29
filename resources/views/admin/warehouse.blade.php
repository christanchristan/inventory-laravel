@extends("admin.master")
@section("content")
<div class="card">
        <div class="card-header">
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
     </div>
     </div>
            <div class="card-body">
                
              <table class="table table-bordered">
                <thead class="bg-primary">
                  <tr>
                    <th style="width: 10px">#</th>
                    <th>የመጋዘን ኮድ</th>
                    <th>የመጋዘን ስም</th>
                    <th>የመጋዘን መገኛ</th>
                    <th>ስለ መጋዘን</th>
                    <th>ሁኔታ</th>
                  </tr>
                </thead>
                <tbody>
                    @php($i=1)
                    @foreach($warehouses as $warehouse)
                  <tr>
                    <td>{{$i++}}</td>
                    <td>{{$warehouse->warehousecode}}</td>
                    <td>{{$warehouse->warehousename}}</td>
                    <td>
                    <p>{{$warehouse->location}}</p>
                    </td>
                    <td>{{$warehouse->description}}</td>
                    <td>@if($warehouse->status=="active")
                    <a href="{{url('/inactive/warehouse/'.$warehouse->id)}}" class="btn btn-info">{{$warehouse->status}}</a>
                    @else
                    <a href="{{url('/active/warehouse/'.$warehouse->id)}}" class="btn btn-secondary" >{{$warehouse->status}}</a>
                    @endif
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
 @endsection