@extends("admin.master")
@section("content")
           <div class="card-body table-responsive p-0">
           <hr>
           <a href="{{url('/add/department/head')}}" class="btn btn-primary"><i class="fas fa-user-plus"></i> የዲፓርትመንት ተወካይ አክል</a>
              <h5 align="center" class="text"> የዲፓርትመንት ተወካዮች</h5>
              <hr class="bg-primary">
                <table class="table table-hover text-nowrap">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>ስም</th>
                      <th>ያባት ስም</th>
                      <th>ስልክ ቁጥር</th>
                      <th>ኢሜል</th>
                      <th>የተመዘገበበት ቀን</th>
                      <th>ዲፓርትመንት</th>
                      <th>ድርጊት</th>
                    </tr>
                  </thead>
                  <tbody>
                      @php($i=1)
                      @foreach($heads as $head)
                    <tr>
                      <td>{{$i++}}</td>
                      <td>{{$head->name}}</td>
                      <td>{{$head->lastname}}</td>
                      <td>{{$head->phonenumber}}</td>
                      <td>{{$head->email}}</td>
                      <td>@if($head->created_at==null)
                          <span class="text-danger">No Date Saves</span>
                          @else
                          {{$head->created_at->diffForHumans()}}
                          @endif
                        </td>
                      <td>{{$head->department}}</td>
                      <td> <a href="{{url('/update/head/'.$head->id)}}"><i class="fas fa-pencil-alt"></i></a> <a href="{{url('/delete/head/'.$head->id)}}"> <i class="fas fa-trash-alt"></i></td></a>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
@endsection