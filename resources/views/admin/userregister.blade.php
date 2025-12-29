@extends("admin.master")
@section("content")
<hr>
<hr>
<div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header bg-secondary">
            <h4> አዲስ ተጠቃሚ ያክሉ</h4>
            </div>
            @if(session('success'))
            <div class="col-md-6">
        <div class="alert alert-info alert-dismissable">
          <a class="panel-close close" data-dismiss="alert">×</a> 
          <i class="fa fa-coffee"></i>
        <strong>.Well done</strong>. {{session('success')}}.
        </div>
        </div>
        @endif
        @if(session('fail'))
        <div class="alert alert-danger alert-dismissable">
          <a class="panel-close close" data-dismiss="alert">×</a> 
          <i class="fas fa-exclamation-circle"></i>
        <strong>.Oops.. </strong>. {{session('fail')}}.
        </div>
        @endif
                <div class="col-md-8 offset-2">
     <form id="myform" action="{{url('/registeruser')}}" method="post">
        @csrf
        <br>
        <div class="form-group">
        <div class="row">
        <div class="col">
          <input type="text" class="form-control" id="firstname" pattern="[a-zA-Z]+" oninvalid="setCustomValidity('Please enter on alphabets only. ')" placeholder="ስም" name="firstname" :value="old('firstname')"  autofocus autocomplete="firstname">
          @error("firstname")
          <span class="text text-danger">{{$message}}</span>
          @enderror
        </div>
        <div class="col">
        <input type="text" class="form-control" id="lastname" placeholder="የአባት ስም" pattern="[a-zA-Z]+" oninvalid="setCustomValidity('Please enter on alphabets only. ')" name="lastname" :value="old('lastname')"  autofocus autocomplete="lastname">
        @error("lastname")
          <span class="text text-danger">{{$message}}</span>
          @enderror      </div>
    </div>
  </div>
  <br>
        <div class="form-group">
        <div class="row">
        <div class="col">
          <input type="text" class="form-control" pattern="[a-zA-Z]+" oninvalid="setCustomValidity('Please enter on alphabets only. ')" required id="midname" placeholder="የአያት ስም" name="midname"   autofocus autocomplete="">
        </div>
        <br>
        <div class="col">
        <input type="number" min="18" max="70" class="form-control" required id="age" placeholder="እድሜ" name="age" :value=""  autofocus autocomplete="">
      </div>
    </div>
    <br>
    <div class="col">
    <input type="radio"  class="" required id="gender"  name="Gender" :value="male"  autofocus autocomplete=""> ወንድ 
    <input type="radio"  class="" required id="gender"  name="Gender" :value="female"  autofocus autocomplete=""> ሴት
    </div>
  </div>
       <div class="form-group">
      <div class="row">
        <div class="col">
          <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">+251 9</span>
                    </div>
                    <input type="number" class="form-control" id="phonenumber" pattern="[0-9]{10}" title="only Numbers are allowed" required  onkeyup="mult(this.value)" placeholder="ስልክ ቁጥር" name="phonenumber" :value="old('phonenumber')">
                    </div>
                    <span id="no_phone"></span>
                    @error("phonenumber")
                    <span class="text text-danger">{{$message}}</span>
                    @enderror 
                    </div>
                     <div class="col">
                     <div class="input-group">
                      <div class="input-group-prepend">
                      <span class="input-group-text"><i class="far fa-envelope"></i></i></span>
                    </div>
                    <input type="email" class="form-control" id="email" name="email" :value="old('email')"  placeholder="ኢሜል">
                     </div>
                     @error("email")
                    <span class="text text-danger">{{$message}}</span>
                      @enderror
                    </div>
                  </div>
                </div>


       <div class="form-group">
      <div class="row">
        <div class="col">
           <div class="form-group">
                  <select class="form-control select2" style="width: 100%;" id="role" name="role">
                    <option value="">ሚና</option>
                    <option value="admin">Admin</option>
                    <option value="clerk">Clerk</option>
                    <option value="keeper">Keeper</option>
                    <option value="staff">Department Head</option>
                  </select>
                  @error("role")
                  <span class="text text-danger">{{$message}}</span>
                   @enderror                </div>
                  </div>
                   <div class="col">
                   <div class="form-group">
                  <select class="form-control select2" style="width: 100%;" id="department" name="department">
                    <option value="">ዲፓርትመንት</option>
                    @foreach($dep as $d)
                    <option>{{$d->dep_name}}</option>
                    @endforeach
                  </select>
                  @error("department")
                   <span class="text text-danger">{{$message}}</span>
                   @enderror
                  </div>
                </div>
                </div>
                <div class="form-group">
                <div class="col">
                  <div id="actions" class="row">
                 <div class="form-group offset-9">
                 <button type="submit" id="btn_user" class="btn btn-primary btn-lg">አስገባ</button>
                 </div>
              </div>
            </div>
          </div>
        </form>
          </div>
        </div>
      </div>
   </div>    
   <script>
function mult(value){
if(value < 9){
  document.getElementById('no_phone').value="okok";
}
if(

)
}
</script>
@endsection