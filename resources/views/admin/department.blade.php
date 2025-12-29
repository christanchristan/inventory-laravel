@extends("admin.master")
@section("content")
      <div class="card">
        <div class="card-header">
          <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-add">
          <i class="fas fa-plus-square"></i> አዲስ ዲፓርትመንት አክል
          </button>
          <b style="float:right;"> Total Departments
          <span class="badge badge-secondary">{{count($dep)}}</span></b>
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
        <div class="modal fade" id="modal-add" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-default">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">አዲስ ዲፓርትመንት አክል</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
              </button>
            </div>
            <div class="modal-body">
            <form name="myForm" action="{{url('/add/department')}}" method="post"  onsubmit="return validateForm()" class="row g-3">
                        @csrf
                    <div class="col-auto">
                      <input type="text" class="form-control" pattern="[a-zA-Z]+" oninvalid="setCustomValidity('Please enter on alphabets only. ')" name="dep_name" id="numloc"  placeholder="New department">
                    </div>
                    <div class="form-group">
               <button type="submit" id="btn_category" class="btn btn-primary"><i class="fas fa-save"></i> አስቀምጥ</button>
                </div>
            </form>
          </div>
        </div>
      </div>
     </div>
     </div>
     <script>
function validateForm() {
  var num=document.forms["myForm"]["dep_name"].num.value;
  let x = document.forms["myForm"]["dep_name"].value;
  if (x == "") {
    alert("Name must be filled out");
    return false;
  }
  else if(x.length<3){  
  alert("Department name must be at least 3 characters long.");  
  return false;  
  } 
  if (isNaN(num)){  
  document.getElementById("numloc").innerHTML="Enter Numeric value only";  
  return false;  
} 


}
</script>
            <div class="card-body">
                
              <table class="table table-hover text-nowrap">
                <thead>
                  <tr>
                    <th style="width: 10px">#</th>
                    <th>ዲፓርትመንት</th>
                    <th>የዲፓርመንት ኃላፊ</th>
                    <th>የተመዘገበበት ቀን</th>
                    <th>ድርጊት</th>
                  </tr>
                </thead>
                <tbody>
                    @php($i=1)
                    @foreach($dep as $de)
                  <tr>
                    <td>{{$i++}}</td>
                    <td>{{$de->dep_name}}</td>
                    <td>
                      @if($de->head=="no")
                      <span class="text-blue">Not Assigned</span>
                      @else
                      {{$de->head}}
                    @endif
                  </td>
                    <td>
                    @if($de->created_at==null)
                    <span class="text text-danger">Date was not saved</span>
                    @else
                    {{$de->created_at->diffForHumans()}}
                    @endif
                    </td>
                   <td><a href="{{url('/delete/department/'.$de->id)}}"><i class="fas fa-trash-alt"></i></a></td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>

 @endsection