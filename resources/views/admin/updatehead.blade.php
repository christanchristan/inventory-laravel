@extends("admin.master")
@section("content")
<hr>
<hr>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">                
            </div>
            <div class="col-md-8 offset-2">
                @foreach($users as $users)
                <form id="fupForm" action="{{url('/edit/head/'.$users->id)}}" method="post">
                    @csrf
                    <h4> የሰዎችን መረጃ በማዘመን ላይ</h4>

                    <!-- Name Fields -->
                    <div class="form-group">
                        <div class="row">
                            <div class="col">
                                <label for="firstname">ስም</label>
                                <input type="text" class="form-control" pattern="[a-zA-Z]+" title="only Characters allowed" value="{{$users->name}}" placeholder="ስም" name="firstname" :value="old('firstname')" autofocus autocomplete="firstname">
                                @error('firstname')
                                <span class="text text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col">
                                <label for="lastname">የአባት ስም</label>
                                <input type="text" class="form-control" pattern="[a-zA-Z]+" title="only Characters allowed" value="{{$users->lastname}}" placeholder="የአባት ስም" name="lastname" :value="old('lastname')" autofocus autocomplete="lastname">
                                @error('lastname')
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
                                <input type="text" class="form-control" pattern="[a-zA-Z]+" title="only Characters allowed" required id="midname" placeholder="የአያት ስም" name="midname" value="Abera" autofocus autocomplete="">
                            </div>
                            <br>
                            <div class="col">
                                <input type="number" min="18" max="70" class="form-control" required id="age" placeholder="እድሜ" name="age" value="24" autofocus autocomplete="">
                            </div>
                        </div>
                        <br>

                        <!-- Gender -->
                        <div class="col">
                            <input type="radio" class="" required id="gender" checked name="Gender" :value="male" autofocus autocomplete=""> ወንድ 
                            <input type="radio" class="" required id="gender" name="Gender" :value="female" autofocus autocomplete=""> ሴት
                        </div>
                    </div>

                    <!-- Phone and Email -->
                    <div class="form-group">
                        <div class="row">
                            <div class="col">
                                <label for="phonenumber">ስልክ ቁጥር</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                    </div>
                                    <input type="text" class="form-control" value="{{$users->phonenumber}}" pattern="[0-9]{10}" title="only 10 digit numbers allowed" placeholder="ስልክ ቁጥር" name="phonenumber" :value="old('phonenumber')">
                                </div>
                                @error('phonenumber')
                                <span class="text text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col">
                                <label for="email">ኢሜል</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-envelope"></i></span>
                                    </div>
                                    <input type="email" class="form-control" name="email" :value="old('email')" value="{{$users->email}}" placeholder="ኢሜል">
                                </div>
                                @error('email')
                                <span class="text text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Password Fields -->
                    <div class="form-group">
                        <label for="password">አዲስ የይለፍ ቃል (New Password)</label>
                        <input type="password" class="form-control" name="password" placeholder="Enter new password">
                        @error('password')
                        <span class="text text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">የይለፍ ቃል ማረጋገጫ (Confirm Password)</label>
                        <input type="password" class="form-control" name="password_confirmation" placeholder="Confirm new password">
                    </div>

                    <!-- Submit Button -->
                    <div class="form-group">
                        <div class="col">
                            <div id="actions" class="row">
                                <div class="form-group offset-9">
                                    <button type="submit" id="btn_user" class="btn btn-primary">አስገባ</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                @endforeach
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>
</div>

<script>
$('#btn').click(function(){
    // Get All Text Box Id's
    firstname = $('#firstname').val();
    lastname = $('#lastname').val();
    phonenumber = $('#phonenumber').val();
    email = $('#email').val();
    role = $('#role').val();
    department = $('#department').val();

    $.ajax({
        url: "{{url('/edit/users/'.$users->id)}}", //Define Post URL
        method:"POST",
        data:{
            "_token": "{{ csrf_token() }}",
            firstname:firstname,
            lastname:lastname,
            phonenumber:phonenumber,
            email:email,
            role:role,
            department:department,
        },
        //Display Response Success Message
        success: function(response){
        },
    });
});
</script>
@endsection
