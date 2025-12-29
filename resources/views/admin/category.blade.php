@extends("admin.master")
@section("content")
      <div class="card">
        <div class="card-header">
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
            <div class="card-body">
                
              <table class="table table-hover text-nowrap">
                <thead class="bg-primary">
                  <tr>
                    <th style="width: 10px">#</th>
                    <th>የምድብ መለያ ኮድ</th>
                    <th>የምድብ ስም</th>
                    <th>መጋዘን</th>
                    <th>የተመዘገበበት ቀን</th>
                    <th>ስለ ምድቡ</th>
                    <th>ሁኔታ</th>
                  </tr>
                </thead>
                <tbody>
                    @php($i=1)
                    @foreach($categories as $category)
                  <tr>
                    <td>{{$i++}}</td>
                    <td>{{$category->categorycode}}</td>
                    <td>{{$category->categoryname}}</td>
                    <td>{{$category->warehouse}} </td>
                    <td>
                    @if($category->created_at==null)
                    <span class="text text-danger">Date was not saved</span>
                    @else
                    {{$category->created_at->diffForHumans()}}
                    @endif
                    </td>
                    <td>{{$category->description}}</td>
                    <td>@if($category->status=="active")
                    <a href="{{url('/inactive/category/'.$category->id)}}" class="btn btn-info">{{$category->status}}</a>
                    @else
                    <a href="{{url('/active/category/'.$category->id)}}" class="btn btn-secondary" >{{$category->status}}</a>
                    @endif
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
    <script>
        $("#btn_category").click(function(){
            categorycode = $("#categorycode").val();
            categoryname = $("#categoryname").val();
            warehouse = $("#warehouse").val();
            description = $("#description").val();
            $.ajax({
                url:"{{url('/addcategory')}}",
                method:"POST",
                data:{
                    "_token": "{{ csrf_token() }}",
                    categorycode:categorycode,
                    categoryname:categoryname,
                    warehouse:warehouse,
                    description:description,
                },
				cache: false,
				success: function(dataResult){
					var dataResult = JSON.parse(dataResult);
					if(dataResult.statusCode==200){
						$("#btn_category").removeAttr("disabled");
						$('#fupForm').find('input:text').val('');
						$("#success").show();
						$('#success').html('Data added successfully !'); 						
					}
					else if(dataResult.statusCode==201){
					   alert("Error occured !");
					}
					
				}
            });
        });
    </script>
 @endsection