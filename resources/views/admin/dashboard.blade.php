@extends("admin.master")
@section("content")
<hr>
<div class="row">
      <div class="col-8 col-sm-6 col-md-3">
        <div class="info-box">
          <span class="info-box-icon bg-info elevation-1"><i class="far fa-question-circle"></i></span>

          <div class="info-box-content">
            <span class="info-box-text">ጥያቄዎች</span>
            <span class="info-box-number" id="warehouse">
            </span>
          </div>
          <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
      </div>
              <script>
              $(document).ready(function(){
                setInterval(function(){
                  var xhttp = new XMLHttpRequest();
                xhttp.onreadystatechange = function() {
                  if (this.readyState == 4 && this.status == 200) {
                document.getElementById("warehouse").innerHTML = this.responseText;
                  }
                };
                xhttp.open("GET", "{{url('/count/warehouse')}}", true);
                xhttp.send();
                }, 5000);
              })
              </script>

      <!-- fix for small devices only -->
      <div class="clearfix hidden-md-up"></div>

      <div class="col-8 col-sm-6 col-md-3">
        <div class="info-box mb-3">
          <span class="info-box-icon bg-success elevation-1"><i class="fas fa-boxes"></i></span>

          <div class="info-box-content">
            <span class="info-box-text">አጠቃላይ ክምችት</span>
            <span class="info-box-number" id="items"></span>
          </div>
        </div>
      </div>

         <script>
              $(document).ready(function(){
                setInterval(function(){
                  var xhttp = new XMLHttpRequest();
                xhttp.onreadystatechange = function() {
                  if (this.readyState == 4 && this.status == 200) {
                document.getElementById("items").innerHTML = this.responseText;
                  }
                };
                xhttp.open("GET", "{{url('/count/item')}}", true);
                xhttp.send();
                }, 5000);
              })
              </script>

          <div class="clearfix hidden-md-up"></div>
          <div class="col-8 col-sm-4 col-md-3">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-building"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">ዲፓርትመንት</span>
                <span class="info-box-number" id="department"></span>
              </div>
            </div>
          </div>

          <script>
              $(document).ready(function(){
                setInterval(function(){
                  var xhttp = new XMLHttpRequest();
                xhttp.onreadystatechange = function() {
                  if (this.readyState == 4 && this.status == 200) {
                document.getElementById("department").innerHTML = this.responseText;
                  }
                };
                xhttp.open("GET", "{{url('/count/department')}}", true);
                xhttp.send();
                }, 5000);
              })
              </script>

      <div class="col-8 col-sm-3 col-md-3">
        <div class="info-box mb-3">
          <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-user-friends"></i></span>

          <div class="info-box-content">
            <span class="info-box-text">አጠቃላይ ተጠቃሚዎች</span>
            <span class="info-box-number" id="users"></span>
          </div>
          <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
      </div>     
      
       <script>
              $(document).ready(function(){
                setInterval(function(){
                  var xhttp = new XMLHttpRequest();
                xhttp.onreadystatechange = function() {
                  if (this.readyState == 4 && this.status == 200) {
                document.getElementById("users").innerHTML = this.responseText;
                  }
                };
                xhttp.open("GET", "{{url('/count/user')}}", true);
                xhttp.send();
                }, 5000);
              })
              </script>

    </div>
    <br>
    <div class="card col-sm-11 offset">
      <div class="card-header bg-info">
        <h3 class="card-title"><i class="fas fa-folder-plus"></i> በቅርብ ጊዜ ውስጥ በእቃ ዝርዝር ውስጥ የታከሉ አዳዲስ ዕቃዎች</h3>
      </div>
      <!-- /.card-header -->
      <div class="card-body">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th style="width: 10px">#</th>
              <th>የእቃ ዝርዝር</th>
              <th>ብዛት</th>
              <th style="width: 200px">ጠቅላላ ዋጋ （ETB）</th>
            </tr>
          </thead>
          <tbody>
          @php($i=1)
          @foreach($items as $item)
            <tr>
              <td>{{$i++}}</td>
              <td>{{$item->itemname}}</td>
              <td>{{$item->quantity}}
              </td>
              <td>{{$item->quantity * $item->unit_price}}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
 </div>      <!-- /.card-body -->
      <div class="card-footer clearfix">
        <ul class="pagination pagination-sm m-0 float-right">
          <li class="page-item"><a class="page-link" href="#">&laquo;</a></li>
          <li class="page-item"><a class="page-link" href="#">1</a></li>
          <li class="page-item"><a class="page-link" href="#">2</a></li>
          <li class="page-item"><a class="page-link" href="#">3</a></li>
          <li class="page-item"><a class="page-link" href="#">&raquo;</a></li>
        </ul>
      </div>
    </div>
    @endsection