@extends("admin.master")
@section("content")
<hr>
<div class="card">
<div class="card-header">
<a href="{{url('/register/employee')}}" class="btn btn-primary"><i class="fas fa-user-plus"></i> አዲስ ሰራተኞች</a>
<hr class="bg-primary">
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
</div>
       <form action="{{url('/admin/search/employee')}}" method="post">
        @csrf
        <div class="input-group input-group-sm" style="width: 200px;">
        <input type="text" name="emp_search" class="form-control float-right" placeholder="ፈልግ">

        <div class="input-group-append">
            <button type="submit" class="btn btn-primary">
            <i class="fas fa-search"></i>
            </button>
        </div>
        </div>
        </form>
  <div class="card-body table-responsive p-0">
    <table class="table table-hover text-nowrap">
        <thead>
        <tr>
            <th>ID</th>
            <th>ስም</th>
            <th>ያባት ስም</th>
            <th>ስልክ ቁጥር</th>
            <th>ኢሜል</th>
            <th>የተመዘገበበት ቀን</th>
            <th>የስራ ድርሻ</th>
            <th>ማስተካከያ</th>
        </tr>
        </thead>
        <tbody>
            @php($i=1)
            @foreach($users as $user)
        <tr>
            <td>{{$i++}}</td>
            <td>{{$user->name}}</td>
            <td>{{$user->lastname}}</td>
            <td>{{$user->phonenumber}}</td>
            <td>{{$user->email}}</td>
            <td>@if($user->created_at==null)
                <span class="text-danger">No Date Saves</span>
                @else
                {{$user->created_at->diffForHumans()}}
                @endif
            </td>
            <td>{{$user->role}}</td>
            <td> <a href="{{url('/update/employee/'.$user->id)}}"><i class="fas fa-pencil-alt"></i></a> <a href="{{url('/delete/users/'.$user->id)}}"> <i class="fas fa-trash-alt"></i></td></a>
        </tr>
        @endforeach
        </tbody>
    </table>
    </div>
</div>
@endsection