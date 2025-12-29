@extends("keeper.master")
@section("content")
<h3 class="text-dark text-center">Welcome <small class="text-primary">{{Auth::user()->name}}</small></h3>
<hr class="text-dark">
<h3> University of Gondar Inventory Management System</h3>
<div class="col-8 col-sm-6 col-md-6">
        <div class="info-box mb-6">
          <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-pallet"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">አጠቃላይ እቃዎች <br> Total Items In the Inventory</span>
            <span class="info-box-number" id="users">{{$item}}</span>
          </div>
          <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
      </div>  
@endsection