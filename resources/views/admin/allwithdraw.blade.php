@extends("admin.master")
@section("content")
               <table class="table table-hover text-nowrap">
                <thead>
                  <tr>
                    <th>የእቃ ኮድ</th>
                    <th>የእቃ ስም</th>
                    <th>ብዛት</th>
                    <th>የአንዱ ዋጋ (ETB)</th>
                    <th> ጠቅላላ ዋጋ (ETB)</th>
                    <th>Reference no</th>
                    <th>Department</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach($withdraw as $item)
                  <tr>
                    <td>{{$item->itemcode}}</td>
                    <td>{{$item->itemname}}</td>
                    <td>{{$item->quantity}}</td>
                    <td>{{$item->unit_price}}</td>
                    <td>{{($item->quantity)*($item->unit_price)}}</td>
                    <td>{{$item->reference_no}}</td>
                    <td>{{$item->withdraw_department}}</td>
                    <td>{{$item->status}}</td>                    
                  </tr>
                  @endforeach
                </tbody>
              </table>
@endsection