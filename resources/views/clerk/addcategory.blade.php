@extends('clerk.master')
@section('content')
<hr>
<div class="card col-sm-9 offset-1">
<div class="card-header bg-primary">
አዲስ ምድብ ይጨምሩ
</div>
<div class="card-body">
       @if(session('success'))
        <div class="alert alert-info alert-dismissable">
          <a class="panel-close close" data-dismiss="alert">×</a> 
          <i class="fa fa-coffee"></i>
        <strong>.ተሳክቷል</strong>. {{session('success')}}.
        </div>
        @endif
        @if(session('fail'))
        <div class="alert alert-danger alert-dismissable">
          <a class="panel-close close" data-dismiss="alert">×</a> 
          <i class="fas fa-exclamation-circle"></i>
        <strong>.Oops.. </strong>. {{session('fail')}}.
        </div>
        @endif
            <form action="{{url('/addcategory')}}" method="post" class="row g-3">
                @csrf
            <div class="col-auto">
                <input type="text" class="form-control" name="categorycode" placeholder="የምድቡ መለያ ኮድ">
                @error("categorycode")
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
            <div class="col-auto">
                <input type="text" class="form-control" name="categoryname" placeholder="የአዲስ ምድቡ ስም">
                @error("categoryname")
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
                    <div class="form-group">
                    <textarea cols="40" rows="3" class="form-control" name="description" placeholder="ስለምድቡ ገለፃ"></textarea>
                    </div>
                    </div>
                    @error("description")
                <span class="text-danger">{{$message}}</span>
                    @enderror
                 <div class="card-footer justify-content-between">
            <button type="submit" style="float:right;" id="btn_category" class="btn btn-primary"><i class="fas fa-save"></i> አስቀምጥ</button>
            </form>
    </div>
    </div>
@endsection