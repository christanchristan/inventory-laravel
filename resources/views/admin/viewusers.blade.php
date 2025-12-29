@extends("admin.master")
@section("content")
<hr>
<div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header bg-secondary">
              <form action="{{url('/admin/search/user')}}" method="post">
                 @csrf
                  <div class="input-group input-group-sm" style="width: 150px;">
                    <input type="text" name="user_search" class="form-control float-right" placeholder="ፈልግ">

                    <div class="input-group-append">
                      <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                      </button>
                    </div>
                  </div>
                  </form>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
              <h4 class="text-center"> <i class="fas fa-border-all"></i> አጠቃላይ ሁሉም ተጠቃሚዎች</h4>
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
                      <th>የስራ ድርሻ</th>
                      <th>ዲፓርትመንት</th>
                      <th>ድርጊት</th>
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
                      <td>{{$user->department}}</td>
                      <td> 
                      @if($user->status=="active")
                      <a href="{{url('/inactivate/users/'.$user->id)}}" class="btn btn-primary">{{$user->status}}</a>
                      @else
                       <a href="{{url('/activate/users/'.$user->id)}}" class="btn btn-secondary"> {{$user->status}}</td></a>
                       @endif
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>


        <!--deleting user information modal-->
       <div class="modal fade" id="modal-delete">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header bg-primary">
              <h4 class="modal-title"><i class="fas fa-exclamation-triangle text-warning"></i>ማስጠንቀቂያ</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <p>እርግጠኛ ነዎት ሰርዝን ከተጫኑ ይህ ተጠቃሚ በቋሚነት ይሰረዛል&hellip;</p>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">ዝጋ</button>
              <button type="button" class="btn btn-primary">ሰርዝ</button>
            </div>
          </div>
        </div>
@endsection