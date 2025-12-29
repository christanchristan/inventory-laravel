<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Withdraw;
use Illuminate\Support\Facades\DB;
use Auth;

class WithdrawController extends Controller
{
    public function withdrawItem($id){
        if(Auth::user()->role=="admin"){
            $withdraw=Item::where('id','=',$id)->get();
            return view('admin.withdraw',compact('withdraw'));
        }
        else
        abort(403);
    }
    public function adminPrint(Request $request, $id){
        if(Auth::user()->role=="admin"){
        DB::table('items')->where('id','=',$id)->decrement('quantity',$request->quantity );
         $reference_no = hexdec(uniqid());
          $withdraw=new Withdraw;
          $withdraw->itemcode=$request->itemcode;
          $withdraw->itemname=$request->itemname;
          $withdraw->quantity=$request->quantity;
          $withdraw->model=$request->model;
          $withdraw->brand=$request->model;
          $withdraw->unit_price=$request->unit_price;
          $withdraw->withdraw_user=Auth::user()->name;
          $withdraw->status="unchecked";
          $withdraw->withdraw_department=$request->department;
          $withdraw->reference_no=$reference_no;
          $withdraw->save();
          $items=Item::all();
          return redirect()->back()->with("success","መለያ ኮድ ".$reference_no);
            }
            else
            abort(403);
    }
    public function withdrawDetail($id){
        if(Auth::user()->role=="keeper"){
       $detail=Withdraw::where('id','=',$id)->get();
       return view("keeper.withdrawdetail",compact('detail'));
        }
        else
        abort(403);
    }
    public function readWithdraw(){
        if(Auth::user()->role=="admin"){
           $withdraw=Withdraw::where('reference_no','!=','')->orderBy('id','DESC')->get();
           return view("admin.allwithdraw",compact('withdraw'));
        }   
        else
        abort(403);
       }

}
