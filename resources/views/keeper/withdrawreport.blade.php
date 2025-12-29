@extends("keeper.master")
@section("content")
<div class="card">
<div class="card-header">
<h5 class="text-center">በ ወር ዉስጥ ወጪ የተደረጉ</h5>
<div class="card-tools">
<button class=" btn btn-primary btn-sm" onclick="print();">Print</button>
</div>
</div>
<div class="card-body table-responsive p-0">
              <table class="table table-hover text-nowrap">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>የእቃ ስም</th>
                    <th>ብዛት</th>
					<th>ሞደል</th>
                    <th>የአንዱ ዋጋ (ETB)</th>
                    <th> ጠቅላላ ዋጋ (ETB)</th>
					<th>የወጣበት ቀን</th>
					<th> ዲፓርትመንት</th>
					<th>የወጪ ኮድ</th>
                  </tr>
                </thead>
                <tbody>
                   @php($i=1)
                    @foreach($items as $item)
                  <tr>
                    <td>{{$i++}}</td>
                    <td>{{$item->itemname}}</td>
                    <td>{{$item->quantity}}</td>
					<td>{{$item->model}}</td>
                    <td>{{$item->unit_price}}</td>
                    <td>{{($item->quantity)*($item->unit_price)}}</td>
					<td>@if($item->created_at==null)
                    <span class="text text-danger">Date is not Saved</span>
                      @else
                      {{$item->created_at->diffForHumans()}}
                      @endif
                    </td>
					<td>{{$item->withdraw_department}}</td>
					<td>{{$item->reference_no}}</td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
			</div>
@endsection