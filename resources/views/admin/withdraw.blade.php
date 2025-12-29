@extends("admin.master")
@section("content")
<section class="content">
      @if(session('success'))
        <div class="alert alert-info alert-dismissable">
          <a class="panel-close close" data-dismiss="alert">×</a> 
          <i class="fa fa-coffee"></i>
        <strong>.Well done</strong>. {{session('success')}}.
        </div>
        @endif
        @if(session('fail'))
        <div class="alert alert-danger alert-dismissable">
          <a class="panel-close close" data-dismiss="alert">×</a> 
          <i class="fas fa-exclamation-circle"></i>
        <strong>.Oops.. </strong>. {{session('fail')}}.
        </div>
        @endif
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
                  <h6 align="center">የ እቃ ወጪ ፎርም</h6>
                </div>
              </div>
              <div class="row invoice-info">
                <div class="col-sm-4 invoice-col">
                  ከ
                  <address>
                    <strong>{{Auth::user()->name}} {{Auth::user()->lastname}}</strong><br>
                    ስልክ: {{Auth::user()->phonenumber}}<br>
                    ኢሜል: {{Auth::user()->email}}
                  </address>
                </div>
                <div class="col-sm-4 invoice-col">
                  ለ
                  <address>
                    <strong>እቃ ግምጃቤት ቢሮ</strong><br>
                  </address>
                </div>
                <!-- /.col -->
                <div class="col-sm-4 invoice-col">
                  <b>ቀን:</b> {{ date('d/m/Y') }}<br> 
                </div>
              </div>
              <div class="row">
                  እኔ ከዚህ በታች የፈረምኩት {{Auth::user()->name}} ከታች ለተጠቀሰው ዲፓርትመንት ክፍል አገልግሎት ከዚህ ቀጥሎ በዝርዝር የተመለከቱትን እቃዎች  ወጪ ሆኖ እንዲሰጥ：
                  <div class="form-group">
              <br><br><br>
                @foreach($withdraw as $w)
              <form action="{{url('/admin/print/request/'.$w->id)}}" method="post">
                @csrf
                <div class="row">
                <div class="col">
                <label for="itemcode">መለያ ኮድ</label>
                <input type="text" class="form-control" value="{{$w->itemcode}}" name="itemcode"id=" itemcode">
                </div>
                <div class="col">
                <label for="itemname">የእቃ አይነት</label>
                <input type="text" class="form-control" value="{{$w->itemname}}" name="itemname"id=" itemname">
                </div>
                <input type="hidden" id="hidden" value="{{$w->quantity}}">
                <div class="col">
                <label for="quantity">ብዛት</label>
                <input type="number" class="form-control" onkeyup="mult(this.value)" name="quantity" id="quantity" min="1" max="{{$w->quantity}}" required>
            </div>
            <div class="col">
                <label for="model">ሞዴል</label>
                <input type="text" class="form-control" value="{{$w->brand}}" name="model" id="model">
            </div>
            <div class="col">
                <label for="unit_price">የአንዱ ዋጋ (ETB)</label>
                <input type="text" class="form-control" value="{{$w->unit_price}}"  name="unit_price" id="unit_price">
            </div>
            <div class="col">
                <label for="total_price">ጠቅላላ ዋጋ (ETB)</label>
                <input type="text" class="form-control" value=0 name="total_price" id="total_price" disabled required>
            </div>
            <div class="col">
                <label for="brand">ዲፓርትመንት ክፍል</label>
                <input type="text" class="form-control"  name="department" id="department" required oninvalid="this.setCustomValidity('እባክዎ እቃዉን የሚያወጣውን ተወካይ ዲፓርትመንት ይሙሉ')"
         oninput="this.setCustomValidity('')"/>
            </div>
            </div>
           </div>
            </div>
                    @endforeach
                <div class="float-right">
                <span class="text text-danger" id="fillout"></span>
                  <button type="submit" id="send_request" class="btn btn-primary" id="save_btn"><i class="far fa-envelope"></i> አስቀምጥ</button>
                  <button type="button" class="btn btn-secondary" id="viewdemo"><i class="fas fa-print"></i> Print</button>
                </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
</section>
<script>
function mult(value){
var price=document.getElementById('unit_price').value;

var total=value*price;
document.getElementById('total_price').value=total;
}
</script>
<script>
$(document).ready(function(){
    $("#viewdemo").click(function(){
  var qua= $("#quantity").val();
  var dep= $("#department").val();
  var head= $("#head").val();
  var tot=$("#hidden").val();
  var q=parseInt(qua);
  var t=parseInt(tot);
  if(qua=="" || dep=="" || head==""){
    $("#fillout").html("Some fields are empity. Please fill out all fields before you print the page ! ");
  }
  else if(t < q){
   $("#fillout").html("No such value is found in this item");
   return false;
  }
  else{
        $("#viewdemo").hide();
        $("#fillout").html("");
        window.addEventListener("load", window.print());
  }
    });
});
</script>
@endsection