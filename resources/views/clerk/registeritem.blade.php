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
        <strong>. ተሳክቷል </strong>. {{session('success')}}.
        </div>
        @endif
        @if(session('fail'))
        <div class="alert alert-danger alert-dismissable">
          <a class="panel-close close" data-dismiss="alert">×</a> 
          <i class="fas fa-exclamation-circle"></i>
        <strong>.Oops.. </strong>. {{session('fail')}}.
        </div>
        @endif
    <form id="formup" action="{{url('/additem')}}" method="post" enctype="multipart/form-data">
      @csrf
    <h4>አዲስ ምርት ያክሉ</h4>
        <div class="form-group">
      <div class="row">
        <div class="col">
          <input type="text" class="form-control" name="itemcode" placeholder="የእቃ ኮድ">
          @error("itemcode")
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
        <div class="col">
        <input type="text" class="form-control" name="itemname" placeholder="የእቃ ስም" >
          @error("itemname")
          <span class="text-danger">{{$message}}</span>
          @enderror
      </div>
       <div class="col">
        <input type="number" class="form-control" name="quantity" placeholder="ብዛት">
          @error("quantity")
          <span class="text-danger">{{$message}}</span>
          @enderror
      </div>
       <div class="col">
        <input type="number" class="form-control" name="unit_price" placeholder="ነጠላ ዋጋ(ETB)" >
        @error("unit_price")
          <span class="text-danger">{{$message}}</span>
          @enderror
      </div>
      </div>          
        </div>   
         <div class="form-group">
      <div class="row">
        <div class="col">
          <input type="text" class="form-control" name="brand" placeholder="ብራንድ" >
          @error("brand")
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
        <div class="col">
          <input type="text" class="form-control" name="model" placeholder="ሞዴል">
          @error("model")
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
        <div class="col">
               <div class="col">
          <div class="form-group">
                  <select class="form-control select2" name="category" style="width: 100%;">
                    <option value="">ምድብ</option>
                    @foreach($cat_list as $cat)
                    <option>{{$cat->categoryname}}</option>
                    @endforeach
                  </select>
                  @error("category")
                 <span class="text-danger">{{$message}}</span>
                  @enderror
                </div>
              </div>
            </div>
          </div>          
        </div>    
        <div class="form-group">
          <div class="row col-md-8">

            <div class="col">
              <div id="actions" class="row">
                <input type="file" id="real-file" name="item_photo" hidden="hidden" />
                <button type="button" id="custom-button" name="photo" class="btn btn-secondary"><i class="fas fa-cloud-upload-alt"></i> ፎቶ ይስቀሉ</button>
                <span id="custom-text"></span>
               </div>
               @error("item_photo")
                 <span class="text-danger">{{$message}}</span>
                  @enderror
                </div>             
          </div>
          </div>          
            </div>            
    <div class="form-group offset-9">
     <button type="submit" id="submit_item" class="btn btn-primary">አስገባ</button>
        </div>
    </form>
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