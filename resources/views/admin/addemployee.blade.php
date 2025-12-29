@extends("admin.master")
@section("content")
<hr>
<div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header bg-primary">
            </div>
            <h4 class="text-center"> አዲስ የንብረት ክፍል ዉስጥ ተቀጣሪዎች ያክሉ</h4>
            @if(session('success'))
            <div class="col-md-6">
        <div class="alert alert-info alert-dismissable">
          <a class="panel-close close" data-dismiss="alert">×</a> 
          <i class="fa fa-coffee"></i>
        <strong>.ተሳክቷል</strong>. {{session('success')}}.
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
     <form id="myform" action="{{url('/add/employee')}}" method="post">
        @csrf
        <br>
        <div class="form-group">
        <div class="row">
        <div class="col">
          <input type="text" class="form-control" required id="firstname" pattern="[a-zA-Z]+" title="only Characters allowed" placeholder="ስም" name="firstname" :value="old('firstname')"  autofocus autocomplete="firstname">
          @error("firstname")
          <span class="text text-danger">{{$message}}</span>
          @enderror
        </div>
        <br>
        <div class="col">
        <input type="text" class="form-control" required id="lastname" pattern="[a-zA-Z]+" title="only Characters allowed" placeholder="የአባት ስም" name="lastname" :value="old('lastname')"  autofocus autocomplete="lastname">
        @error("lastname")
          <span class="text text-danger">{{$message}}</span>
          @enderror      </div>
    </div>
  </div>

        <div class="form-group">
        <div class="row">
        <div class="col">
          <input type="text" class="form-control" required id="midname" pattern="[a-zA-Z]+" title="only Characters allowed" placeholder="የአያት ስም" name="midname"   autofocus autocomplete="">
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
      <br>
  <select name="department" class="form-control" required>
    <option value="">-- ዲፓርትመንት ምረጥ --</option>
    @foreach($departments as $dep)
        <option value="{{ $dep->dep_name }}">{{ $dep->dep_name }}</option>
    @endforeach
</select>
<br>
  </div>
       <div class="form-group">
      <div class="row">
        <div class="col">
          <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">+251</span>
                    </div>
                    <input type="tel" class="form-control" pattern="[0-9]{10}" title="only 10 digit numbers are allowed" required  id="phonenumber" onkeyup="mult(this.value)" placeholder="ስልክ ቁጥር" name="phonenumber" :value="old('phonenumber')">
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
                    <input type="email" class="form-control" required id="email" name="email" :value="old('email')"  placeholder="ኢሜል">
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
                  <select class="form-control select2 col-5" required style="width: 100%;" id="role" name="role">
                  <option value="staff">staff</option>
                    <option value="clerk">Clerk</option>
                    <option value="keeper">Keeper</option>
                    <option value="admin">Admin</option>
                  </select>
                  @error("role")
                   <span class="text text-danger">{{$message}}</span>
                   @enderror
                  </div>
                </div>
                </div>
                <div class="form-group mt-2">
    <input type="password" class="form-control" 
           name="password" 
           placeholder="የይለፍ ቃል ያስገቡ" 
           required>
    @error('password')
        <span class="text text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="form-group mt-2">
    <input type="password" class="form-control" 
           name="password_confirmation" 
           placeholder="የይለፍ ቃል እንደገና ያስገቡ" 
           required>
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
@endsection