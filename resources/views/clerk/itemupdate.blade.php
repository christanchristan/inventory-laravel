@extends("clerk.master")
@section("content")
<hr>
<div class="col-12">
          <div class="card">
            <div class="card-header bg-primary">
              <h3 class="card-title">ምርቶችን ያክሉ</h3>         
            </div>
            <!-- /.card-header -->
                <div class="col-md-8 offset-2">
                   <br>
                   <br>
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
          @foreach($item as $it)
    <form id="formup" action="{{url('/edit/items/'.$it->id)}}" method="post" enctype="multipart/form-data">
      @csrf
    <h4>አዲስ ምርት ያክሉ</h4>
        <div class="form-group">
      <div class="row">
        <div class="col">
        <label for="itemcode">የንብረት መለያ ኮድ</label>
          <input type="text" class="form-control" name="itemcode" id="itemcode" value="{{$it->itemcode}}" placeholder="የእቃ ኮድ" required="required">
        </div>
        <div class="col">
        <label for="itemname">የንብረቱ ስም </label>
        <input type="text" class="form-control" name="itemname" id="itemname" value="{{$it->itemname}}" placeholder="የእቃ ስም" required="required">
      </div>
       <div class="col">
       <label for="quantity">ብዛት</label>
        <input type="text" class="form-control" name="quantity" id="quantity" value="{{$it->quantity}}" placeholder="ብዛት" required="required">
      </div>
       <div class="col">
       <label for="unit_price">ነጠላ ዋጋ</label>
        <input type="text" class="form-control" name="unit_price" id="unit_price" value="{{$it->unit_price}}" placeholder="ነጠላ ዋጋ(ETB)" required="required">
      </div>
      </div>          
        </div>   
         <div class="form-group">
      <div class="row">
        <div class="col">
        <label for="brand">ብራንድ</label>
          <input type="text" class="form-control" name="brand" id="brand" value="{{$it->brand}}" placeholder="ብራንድ" required="required">
        </div>
        <div class="col">
        <label for="model">ሞዴል</label>
          <input type="text" class="form-control" name="model" id="model" value="{{$it->model}}" placeholder="ብራንድ" required="required">
        </div>
        <div class="col">
               <div class="col">
          <div class="form-group">
          <label for="category">ምድብ</label>
                  <select class="form-control select2" name="category" id="category" style="width: 100%;">
                    <option value="">ምድብ</option>
                    <option value="{{$it->category}}" selected>{{$it->category}}</option>
                  </select>
                </div>
              </div>
             </div>
            </div>          
            </div> 
            <div class="col">
          <img src="{{asset($it->item_photo_path)}}" width="70px" height="70px" alt="img">
        </div>   
        <div class="form-group">           
    <div class="form-group offset-9">
     <button type="submit" id="submit_item" class="btn btn-secondary">አስገባ</button>
        </div>
    </form>
    @endforeach
          <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
      </div>
      <script>
const realFileBtn = document.getElementById("real-file");
const customBtn = document.getElementById("custom-button");
const customTxt = document.getElementById("custom-text");

customBtn.addEventListener("click", function() {
  realFileBtn.click();
});

realFileBtn.addEventListener("change", function() {
  if (realFileBtn.value) {
    customTxt.innerHTML = realFileBtn.value.match(
      /[\/\\]([\w\d\s\.\-\(\)]+)$/
    )[1];
  } else {
    customTxt.innerHTML = "ፎቶ አልተመረጠም";
  }
});
</script>
@endsection