@extends("head.master")
@section("content")
          <div class="col-md-12">
            <div class="card">
              <div class="card-header p-2">
                <ul class="nav nav-pills">
                  <li class="nav-item"><a class="nav-link active" href="#activity" data-toggle="tab"><i class="fas fa-envelope"></i> ጥያቄ</a></li>
                  </ul>
              </div>
              <div class="card-body">
            <div class="tab-content">
          <div class="active tab-pane" id="activity">

          <div class="col-md-12">
          <div class="card card-primary card-outline">
            <div class="card-header">
              <h3 class="card-title">ሁሉም ጥያቄዎች</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body p-0">
              <div class="mailbox-controls">
                <!-- Check all button -->
                <button type="button" class="btn btn-default btn-sm">
                  <i class="fas fa-sync-alt"></i>
                </button>
                <div class="float-right">
                  <span class="badge badge-info"> {{$requests->count()}}</span> 
                  ጥያቄ
                </div>
              </div>
              <div class="table-responsive mailbox-messages">
                <table class="table table-hover table-striped">
                  <tbody>
                    @php($i=1)
                    @foreach($requests as $request)
                  <tr>
                   <td class="mailbox-name"><a href="#">አዲስ ጥያቄ</a></td>
                    <td class="mailbox-star">
                    @if($request->status=="read")
                    <span class="text-secondary"> ተነቧል</span>
                    @else
                    <span class="text-info">ያልተነበበ</span>
                    @endif
                    </td>
                    <td><td class="mailbox-star">By {{$request->sender}}</td>
                    <td class="mailbox-subject"><b>{{$request->itemtype}}</b> - {{$request->model}} {{$request->brand}}</td>                 </td>
                    <td class="mailbox-date">
                      @if($request->created_at==null)
                      <span class="No Date Saved"></span>
                      @else
                      {{$request->created_at->diffForHumans()}}
                      @endif
                    </td>
                    <td> 
                    @if($request->head=="pending")
                    <a href="{{url('/head/approve/'.$request->id)}}"><span class="btn btn-info">Approve</span></a>
                    @else
                    <a href="{{url('/head/disapprove/'.$request->id)}}"><span class="btn btn-danger">Disapprove</span></a>
                    @endif
                    </td>
                  </tr>
                  @endforeach
                  </tbody>
                </table>
                <!-- /.table -->
              </div>
              <!-- /.mail-box-messages -->
            </div>
            <!-- /.card-body -->
            <div class="card-footer p-0">
              <div class="mailbox-controls">
              </div>
            </div>
          </div>
          <!-- /.card -->
        </div>

    
                  </div>
                  <div class="tab-pane" id="timeline">

                      <!-- Accepted messages goes here -->
                  </div>

                  <div class="tab-pane" id="settings">

                    <!-- Rejected Contents goes here -->
                  </div>
                </div>
              </div>
            </div>
          </div>
@endsection