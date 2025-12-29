@extends("user.master")
@section("content")
      <div class="container-fluid">
        <div class="row">
          <!-- /.col -->
          <div class="col-md-12">
            <div class="card card-primary card-outline">
              <div class="card-header">
              <h4 align="center" class="text">የ ወጪ መጠየቂያ ፎርም</h4><br>
                <h3 class="card-title text-center">ለ：{{Auth::user()->department}} ተወካይ</h3>
              </div>
              <div class="card-body">
              @if(session('success'))
              <div class="alert alert-info alert-dismissable">
                <a class="panel-close close" data-dismiss="alert">×</a> 
                <i class="fa fa-coffee"></i>
              <strong>. ተሳክቷል</strong>. {{session('success')}}.
              </div>
              @endif
              @if(session('fail'))
              <div class="alert alert-danger alert-dismissable">
                <a class="panel-close close" data-dismiss="alert">×</a> 
                <i class="fas fa-exclamation-circle"></i>
              <strong>.Oops.. </strong>. {{session('fail')}}.
              </div>
              @endif
              <div class="form-group">
              <form action="{{url('/send/request')}}" method="post">
              @csrf
                <div class="row">
                <div class="col">
                <label for="itentype">የ እቃ አይነት</label>
                <input type="text" class="form-control col-7" name="item_type" id="item_type" placeholder="Item Type" id="itemtype">
                </div>
                <div class="col">
                <label for="quantity">ብዛት</label>
                <input type="number" class="form-control col-5" name="quantity" id="quantity" required placeholder="Quantity" id="quantity">
            </div>
            <div class="col">
                <label for="model">ሞደል</label>
                <input type="text" class="form-control col-7" name="model" id="model" required placeholder="Model" id="model">
            </div>
            <div class="col">
                <label for="brand">ብራንድ</label>
                <input type="text" class="form-control col-7" name="brand" id="brand" required placeholder="Brand" id="brand">
            </div>
            </div>
           </div>
            </div>
              <div class="card-footer">
                <div class="float-right">
                  <button type="button" class="btn btn-secondary" id="view_demo"  data-toggle="modal" data-target="#modal-lg"> View</button>
                  <button type="submit" id="send_request" class="btn btn-primary"><i class="far fa-envelope"></i> ላክ</button>
                </div>
              </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      <!--view request demo-->
      <div class="modal fade" id="modal-lg">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="invoice p-3 mb-3">
              <div class="row">
                <div class="col-12">
                  <h4>
                    <img style="height: 65px; width: 65px;" src="{{asset('dist/img/inventoryUoG.png')}}" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8"> የጎንደር ዩኒቨርሲቲ ንብረት ክፍል አስተዳደር.
                    <small class="float-right">ሞደል: 20</small>
                  </h4>
                  <h6 class="text-center">የ ወጪ መጠየቂያ ፎርም</h6>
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
                    <strong>{{Auth::user()->department}} ንብረት ክፍል ተወካይ</strong><br>
                  </address>
                </div>
                <!-- /.col -->
                <div class="col-sm-4 invoice-col">
                  <b>ቀን:</b> {{date('d/m/Y')}}<br> 
                  <b>ዲፓርትመንት:</b> {{Auth::user()->department}}<br> 
                </div>
              </div>
              <div class="row">
                እኔ {{Auth::user()->name}} {{Auth::user()->lastname}} የተባልሁ ከ {{Auth::user()->department}} ዲፓርትመንት ክፍል ከ ታች የተጠቀሰው እቃ እንዲሰጠኘ ስል በትትህና እጠይቃለሁ
                <div class="col-12 table-responsive">
                  <table class="table table-striped">
                    <thead>
                    <tr>
                      <th>የ እቃ አይነት</th>
                      <th>ብዛት</th>
                      <th>ሞደል </th>
                      <th>ብራንድ</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                      <td id="first_entry"></td>
                      <td id="second_entry"></td>
                      <td id="third_entry"></td>
                      <td id="fourth_entry"></td>
                    </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
            </div>
            <div class="modal-footer justify-content-between">
            <!-- <a href="{{url('/print/request')}}" rel="noopener" target="_blank" class="btn btn-secondary"><i class="fas fa-print"></i> Print</a> -->
            </div>
          </div>
        </div>
      </div>
      </section>
      <script>
      $("#view_demo").click(function(){
        var item_type=$("#item_type").val();
        var quantity=$("#quantity").val();
        var model=$("#model").val();
        var brand=$("#brand").val();
        document.getElementById("first_entry").innerHTML=item_type;
        document.getElementById("second_entry").innerHTML=quantity;
        document.getElementById("third_entry").innerHTML=model;
        document.getElementById("fourth_entry").innerHTML=brand;
      });
      </script>
@endsection