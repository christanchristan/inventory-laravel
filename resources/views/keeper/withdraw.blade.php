@extends("keeper.master")
@section("content")
<hr>
<div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header bg-secondary">
              <h3 class="card-title"> በክምችቱ ውስጥ ያሉ ዕቃዎች ዝርዝር</h3>
              <div class="card-tools">
                <div class="input-group input-group-sm" style="width: 150px;">
                  <input type="text" name="table_search" class="form-control float-right" placeholder="Search">
                  <div class="input-group-append">
                    <button type="submit" class="btn btn-default">
                      <i class="fas fa-search"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
              <table class="table table-hover text-nowrap">
                <thead>
                  <tr>
                    <th>ቁጥር</th>
                    <th>የእቃ ኮድ</th>
                    <th>የእቃ ስም</th>
                    <th>ብዛት</th>
                    <th>የአንዱ ዋጋ (ETB)</th>
                    <th> ጠቅላላ ዋጋ (ETB)</th>
                    <th>ብራንድ</th>
                    <th>ምድብ</th>
                    <th>መጋዘን</th>
                    <th>ሁኔታ</th>
                    <th>withdraw</th>
                  </tr>
                </thead>
                <tbody>
                   @php($i=1)
                    @foreach($withdraw as $item)
                  <tr>
                    <td>{{$i++}}</td>
                    <td>{{$item->itemcode}}</td>
                    <td>{{$item->itemname}}</td>
                    <td>{{$item->quantity}}</td>
                    <td>{{$item->unit_price}}</td>
                    <td>{{($item->quantity)*($item->unit_price)}}</td>
                    <td>{{$item->brand}}</td>
                    <td>{{$item->category}}</td>
                    <td>{{$item->warehouse}}</td>
                    <td>Active</td>
                    <td><button class="btn btn-secondary" data-toggle="modal" data-target="#modal-withdraw">withdraw</button></td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
@endsection