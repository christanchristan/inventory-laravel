@extends("admin.master")
@section("content")
          <div class="col-md-12">
            <div class="card">
              <div class="card-header p-2">
                <ul class="nav nav-pills">
                  <li class="nav-item"><a class="nav-link active" href="#activity" data-toggle="tab"><i class="fas fa-envelope"></i> የገቢ ጥያቄ ሳጥን</a></li>
                  <!-- <li class="nav-item"><a class="nav-link" href="#timeline" data-toggle="tab"><i class="fas fa-check-circle"></i>የተቀበለ መልእክት</a></li> -->
                  <!-- <li class="nav-item"><a class="nav-link" href="#settings" data-toggle="tab"><i class="far fa-times-circle"></i>ውድቅ የተደረገ</a></li> -->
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
                  @if($request->taken=='no')
                   <td class="mailbox-name"><a href="{{url('/view/detail/'.$request->id)}}">መልስ ስጥ</a></td>
                   @else
                   <td class="mailbox-star">በ መለያ ኮድ {{$request->reference_no}} ተሰጥቷል </td>
                   @endif
                    <td><td class="mailbox-star">በ {{$request->sender}}</td>
                    <td><td class="mailbox-star">ከ {{$request->department}} ዲፓርትመንት የተጠየቀ</td>
                    <td class="mailbox-subject"><b>{{$request->itemtype}}</b> - {{$request->model}} {{$request->brand}}</td>
                    <td><td class="mailbox-star">የተጠየቀ ብዛት  {{$request->quantity}}</td>
                    <td class="mailbox-date">
                      @if($request->created_at==null)
                      <span class="No Date Saved"></span>
                      @else
                      {{$request->created_at->diffForHumans()}}
                      @endif
                    </td>
                    <td> <a href="{{url('/delete/request/'.$request->id)}}"> <i class="fas fa-trash-alt"></i></td></a>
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