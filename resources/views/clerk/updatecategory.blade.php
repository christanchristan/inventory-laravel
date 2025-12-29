@extends('clerk.master')
@section('content')
<hr>
<div class="card col-sm-9 offset-1" style="border:1px solid blue;">
<div class="card-header bg-primary">
ምድቦችን ያዘምኑ
</div>
<div class="card-body">
            @foreach($category as $cat)
            <form action="{{url('/edit/category/'.$cat->id)}}" method="post" class="row g-3">
                @csrf
            <div class="col-auto">
            <label for="categorycode">ምድብ ኮድ</label>
                <input type="text" id="categorycode" class="form-control" value="{{$cat->categorycode}}" name="categorycode" >
                @error("categorycode")
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
            <div class="col-auto">
            <label for="categoryname">ምድብ ስም</label>
                <input type="text" id="categoryname" class="form-control" value="{{$cat->categoryname}}" name="categoryname">
                @error("categoryname")
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
            <div class="col-auto">
            <label for="warehouse">መጋዘን</label>
                <select id="warehouse" class="form-control" value="{{$cat->warehouse}}" name="warehouse" aria-label="Default select example">   
                    <option value="">መጋዘን</option>
                    <option selected value="{{$cat->warehouse}}">{{$cat->warehouse}}</option>
                    </select><br>
                    </div>
                    @error("warehouse")
                   <span class="text-danger">{{$message}}</span>
                    @enderror
                    <div class="form-group">
                    <label for="description">ገለፃ</label>
                    <textarea cols="40" rows="3" class="form-control" name="description" placeholder="Description">{{$cat->description}}</textarea>
                    </div>
                    </div>
                    @error("description")
                   <span class="text-danger">{{$message}}</span>
                    @enderror
                 <div class="card-footer justify-content-between">
            <button type="submit" style="float:right;" id="btn_category" class="btn btn-primary"><i class="fas fa-save"></i> አስቀምጥ</button>
              @endforeach
            </form>
    </div>
    </div>
@endsection