@extends("keeper.master")
@section("content")
<div class="card">
        <div class="card-header">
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
            <div class="card-body">
              <table class="table table-bordered">
                <thead class="bg-info">
                  <tr>
                    <th style="width: 10px">#</th>
                    <th>የመጋዘን መለያ ኮድ</th>
                    <th>የመጋዘን ስም</th>
                    <th>የመጋዘኑ መገኛ</th>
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
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
 @endsection