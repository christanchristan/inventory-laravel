@extends("clerk.master")
@section("content")
<div class="card">
        <div class="card-header">
          <button type="button" class="btn btn-info" data-toggle="modal" data-target="#modal-lg">
                  አዲስ መጋዘን ጨምር
          </button>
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
        <div class="modal fade" id="modal-lg" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">አዲስ መጋዘን ጨምር</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
              </button>
            </div>
            <div class="modal-body">
                    <form action="{{url('/addwarehouse')}}" method="post"  class="row g-3">
                        @csrf
                    <div class="col-auto">
                      <input type="text" class="form-control" name="warehousecode" placeholder="መለያ ኮድ" required="">
                      @error("warehousecode")
                      <span class="text-danger">{{$message}}</span>
                      @enderror
                    </div>
                     <div class="col-auto">
                      <input type="text" class="form-control" name="warehousename" placeholder="የመጋዘን ስም" required="">
                      @error("warehousename")
                      <span class="text-danger">{{$message}}</span>
                      @enderror
                    </div>
                    <div class="col-auto">
                    <input type="text" class="form-control" name="location" placeholder="የመጋዘኑ መገኛ" required=""><br>
                    @error("location")
                      <span class="text-danger">{{$message}}</span>
                      @enderror
                          </div>
                          <div class="form-group">
                            <textarea cols="40" rows="3" class="form-control" name="description" placeholder="ገለፃ"></textarea>
                          </div>
                          @error("description")
                         <span class="text-danger">{{$message}}</span>
                          @enderror
                  </div>
                  <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fas fa-times-circle"></i> ዝጋ</button>
               <button type="submit" id="btn_warehouse" class="btn btn-primary"><i class="fas fa-save"></i> አስቀምጥ</button>
               </form>
            </div>
          </div>
        </div>
      </div>
     </div>
     </div>
            <div class="card-body">
                
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th style="width: 10px">#</th>
                    <th>የመጋዘን መለያ ኮድ</th>
                    <th>የመጋዘን ስም</th>
                    <th>የመጋዘን መገኛ</th>
                    <th>ገለፃ</th>
                    <th>ማስተካከያ</th>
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
                    <td><i class="fas fa-pencil-alt" data-toggle="modal" data-target="#modal-edit"></i></td>
                  </tr>
                  <!--edit modal-->
                  <div class="modal fade" id="modal-edit" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">መጋዘን ያዘምኑ</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
              </button>
            </div>
            <div class="modal-body">
                    <form action="{{url('/update/warehouses/'.$warehouse->id)}}" method="post"  class="row g-3">
                        @csrf
                    <div class="col-auto">
                    <label for="Warehousecode">መለያ ኮድ</label>
                      <input type="text" id="Warehousecode" class="form-control col-6" value="{{$warehouse->warehousecode}}" name="warehousecode" placeholder="warehouse code" required="">
                    </div>
                     <div class="col-auto">
                     <label for="warehousename">የመጋዘን ስም</label>
                      <input type="text" id="warehousename" class="form-control col-6" value="{{$warehouse->warehousename}}" name="warehousename" placeholder="New warehouse" required="">
                    </div>
                    <div class="col-auto">
                    <label for="location">የመጋዘን መገኛ</label>
                    <input type="text" id="location" class="form-control col-6" value="{{$warehouse->location}}" name="location" placeholder="Warehouse Location" required=""><br>
                          </div>
                          <div class="form-group">
                          <label for="description">ገለፃ</label>
                            <textarea cols="40" rows="3" id="description" class="form-control" name="description" placeholder="Description">{{$warehouse->description}}</textarea>
                          </div>
                  </div>
                  <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fas fa-times-circle"></i> Close</button>
               <button type="submit" id="btn_warehouse" class="btn btn-default btn-primary"><i class="fas fa-save"></i> አስቀምጥ</button>
               </form>
            </div>
          </div>
        </div>



                  @endforeach
                </tbody>
              </table>
            </div>
 @endsection