@extends("layouts.print")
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
                    <small class="float-right">ሞደል: 20</small>
                  </h4>
                  <h6>የ ወጪ መጠየቂያ ፎርም</h6>
                </div>
              </div>
              <div class="row invoice-info">
                <div class="col-sm-4 invoice-col">
                  ከ
                  <address>
                    <strong>{{Auth::user()->name}} {{Auth::user()->lastname}}</strong><br>
                    ስልክ:{{Auth::user()->phonenumber}}<br>
                    ኢሜል:{{Auth::user()->email}}
                  </address>
                </div>
                <div class="col-sm-4 invoice-col">
                  ለ
                  <address>
                    <strong>ንብረት ክፍል አስተዳድር ቢሮ</strong><br>
                  </address>
                </div>
                <!-- /.col -->
                <div class="col-sm-4 invoice-col">
                  <b>ቀን:</b> {{date('d/m/Y')}}<br> 
                </div>
              </div>
              <div class="row">
                  This is from W/ro Auth from library department to request that this itm to our employees 
                  Lorem ipsum dolor sit amet consectetur adipisicing elit. Culpa incidunt dicta excepturi blanditiis
                   animi nostrum natus nam autem provident. 
                  Ratione iure sequi ex consequatur sit sed nihil itaque inventore asperiores.
                <div class="col-12 table-responsive">
                  <table class="table table-striped">
                    <thead>
                    <tr>
                      <th>Item Type</th>
                      <th>Qty</th>
                      <th>Model #</th>
                      <th>Brand</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                      <td>1</td>
                      <td>Call of Duty</td>
                      <td>455-981-221</td>
                      <td>El snort testosterone trophy driving gloves handsome</td>
                    </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
</section>
<script>
  window.addEventListener("load", window.print());
</script>
@endsection
