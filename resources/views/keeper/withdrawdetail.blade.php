@extends("keeper.master")
@section("content")
<section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="invoice p-3 mb-3">
              <div class="row">
                <div class="col-12">
                  <h4>
                    <img style="height: 75px; width: 75px;" src="{{asset('dist/img/inventoryUoG.png')}}" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8"> የጎንደር ዩኒቨርሲቲ ንብረት ክፍል አስተዳደር.
                    <small class="float-right">ሞዴል: 20</small>
                  </h4>
                </div>
              </div>
              <div class="row invoice-info">
                <div class="col-sm-4 invoice-col">
                  @php ($i=1)
                @foreach($detail as $d)
                  ከ <br>
                  <address>
                    <strong>ንብረት ክፍል አስተዳደር ቢሮ</strong><br>
                  </address>
                </div>
                <div class="col-sm-4 invoice-col">
                  ለ
                  <address>
                    <strong>ንብረት ክፍል</strong><br>
                  </address>
                </div>
                <!-- /.col -->
                <div class="col-sm-4 invoice-col">
                  <b>ቀን :</b> 
                  @if($d->created_at==null)
                  <span class="text-danger">Unknown Date</span>
                  @else
                  {{$d->created_at->diffForHumans()}}
                  @endif
                  <br> 
                </div>
              </div>
              <div class="row">
<br><br>
                <div class="col-12 table-responsive">
                  <table class="table table-striped">
                    <thead>
                    <tr>
                      <th>#</th>
                      <th>የ ንብረት ስም</th>
                      <th>ብዛት</th>
                      <th>ሞዴል </th>
                      <th>ብራንድ</th>
                      <th>የ አንዱ ዋጋ (ETB)</th>
                      <th>ጠቅላላ ዋጋ (ETB)</th>
                      <th>የ ወጪ ኮድ （referenec no）</th>
                      <th>ዲፓርትመንት</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                      <td>{{$i++}}</td>
                      <td>{{$d->itemname}}</td>
                      <td>{{$d->quantity}}</td>
                      <td>{{$d->model}}</td>
                      <td>{{$d->brand}}</td>
                      <td>{{$d->unit_price}}</td>
                      <td>{{$d->quantity * $d->unit_price}}</td>
                      <td>{{$d->reference_no}}</td>
                      <td>{{$d->withdraw_department}}</td>
                    </tr>
                    </tbody>
                  </table>
                </div>
                <div style="float:left;">
                <b><p>በ ንብረት ክፍል አስተዳደር ተረጋግጧል</p></b>
                <b><p>It is approved by Proprty Administrator Team Leader <br></b>
                <b>{{$d->withdraw_user}}</b></p>
                </div>
                @endforeach
              </div>
            </div>
            <button class="btn btn-info" onclick="print();">Print</button>
          </div>
        </div>
      </div>
</section>
@endsection