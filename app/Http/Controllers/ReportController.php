<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Withdraw;
use Auth;
class ReportController extends Controller
{
    public function entryReport()
    {
        if(Auth::user()->role=="clerk"){
        $reports=DB::table('items')->get('*')->toArray();
        foreach($reports as $report)
        {
            $data[]=array
            (
                'label'=>$report->itemname,
                'y'=>$report->quantity * $report->unit_price,
            );
        }
        return view("clerk.entryreport",['data'=>$data]);
    }
    else
    abort(403);
    }
    public function withdrawreport(){
        if(Auth::user()->role=="keeper"){
            // $reports=DB::table('withdraws')->get('*')->toArray();
            // foreach($reports as $report)
            // {
            //     $data[]=array
            //     (
            //         'label'=>$report->itemname,
            //         'y'=>$report->quantity * $report->unit_price,
            //     );
            // }
            $items = Withdraw::select('*')
            ->whereMonth('created_at', Carbon::now()->month)
            ->get();
            return view("keeper.withdrawreport",compact('items'));
        }
        else
        abort(403);
    }
}