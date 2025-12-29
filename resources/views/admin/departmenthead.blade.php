@extends("admin.master")
@section("content")
<hr>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary">
            </div>

            <h4>አዲስ የዲፓርትመንት ተወካይ ያክሉ</h4>

            <!-- Success / Fail Messages -->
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
                <form id="myform" action="{{url('/register/head')}}" method="post">
                    @csrf
                    <br>

                    <!-- Name Fields -->
                    <div class="form-group">
                        <div class="row">
                            <div class="col">
                                <input type="text" class="form-control" pattern="[a-zA-Z]+" title="only Characters allowed" id="firstname" placeholder="ስም" name="firstname" :value="old('firstname')" autofocus autocomplete="firstname">
                                @error("firstname")
                                    <span class="text text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col">
                                <input type="text" class="form-control" id="lastname" pattern="[a-zA-Z]+" title="only Characters allowed" placeholder="የአባት ስም" name="lastname" :value="old('lastname')" autofocus autocomplete="lastname">
                                @error("lastname")
                                    <span class="text text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <br>

                    <!-- Middle Name and Age -->
                    <div class="form-group">
                        <div class="row">
                            <div class="col">
                                <input type="text" class="form-control" pattern="[a-zA-Z]+" title="only Characters allowed" required id="midname" placeholder="የአያት ስም" name="midname" autofocus autocomplete="">
                            </div>
                            <br>
                            <div class="col">
                                <input type="number" min="18" max="70" class="form-control" required id="age" placeholder="እድሜ" name="age" :value="" autofocus autocomplete="">
                            </div>
                        </div>
                        <br>

                        <!-- Gender -->
                        <div class="col">
                            <input type="radio" class="" required id="gender" name="Gender" :value="male" autofocus autocomplete=""> ወንድ 
                            <input type="radio" class="" required id="gender" name="Gender" :value="female" autofocus autocomplete=""> ሴት
                        </div>
                    </div>

                    <!-- Phone and Email -->
                    <div class="form-group">
                        <div class="row">
                            <div class="col">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">+251</span>
                                    </div>
                                    <input type="number" class="form-control" id="phonenumber" onkeyup="mult(this.value)" pattern="[0-9]{10}" title="only 10 digit numbers allowed" placeholder="ስልክ ቁጥር" name="phonenumber" :value="old('phonenumber')">
                                </div>
                                <span id="no_phone"></span>
                                @error("phonenumber")
                                    <span class="text text-danger">{{$message}}</span>
                                @enderror 
                            </div>
                            <div class="col">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-envelope"></i></span>
                                    </div>
                                    <input type="email" class="form-control" id="email" name="email" :value="old('email')" placeholder="ኢሜል">
                                </div>
                                @error("email")
                                    <span class="text text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Department -->
                    <div class="form-group">
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <select class="form-control select2" style="width: 100%;" id="department" name="department">
                                        <option value="">ዲፓርትመንት</option>
                                        @foreach($head as $d)
                                            <option>{{$d->dep_name}}</option>
                                        @endforeach
                                    </select>
                                    @error("department")
                                        <span class="text text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Password Fields -->
                    <div class="form-group">
                        <label for="password">የይለፍ ቃል (Password)</label>
                        <input type="password" class="form-control" name="password" placeholder="Enter password">
                        @error("password")
                            <span class="text text-danger">{{$message}}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">የይለፍ ቃል ማረጋገጫ (Confirm Password)</label>
                        <input type="password" class="form-control" name="password_confirmation" placeholder="Confirm password">
                    </div>

                    <!-- Submit Button -->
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
            </div> <!-- /.col-md-8 offset-2 -->
        </div> <!-- /.card -->
    </div> <!-- /.col-12 -->
</div> <!-- /.row -->

<script>
function mult(value){
    if(value < 9){
        document.getElementById('no_phone').innerHTML = "ስልክ ቁጥር ትንሽ ነው";
    } else {
        document.getElementById('no_phone').innerHTML = "";
    }
}
</script>
@endsection
