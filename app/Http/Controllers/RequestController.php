<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TakeRequest;
use App\Models\Withdraw;
use Auth;
class RequestController extends Controller
{
    public function sendRequest(Request $request){
        if(Auth::user()->role=="staff"){
        $req= new TakeRequest;
        $req->itemtype=$request->item_type;
        $req->quantity=$request->quantity;
        $req->model=$request->model;
        $req->brand=$request->brand;
        $req->sender=Auth::user()->name;
        $req->sender_email=Auth::user()->email;
        $req->reciever="head of ".Auth::user()->department;
        $req->department=Auth::user()->department;
        $req->status="unread";
        $req->head="pending";
        $req->admin="pending";
        $req->reference_no="null";
        $req->taken="no";
        $req->save();
        return redirect()->back()->with("success","Request sent");
        }
        else
        abort(403);
    }
    public function request()
    {
        if(Auth::user()->role=="staff"){
        return view("user.request");
        }
        else
        abort(403);
    }
    public function approveRequest(){
        if(Auth::user()->role=="admin"){
        return view("user.approverequest");
        }
        else
        abort(403);
    }
    public function printApproval(){
        return view("user.printitem");
    }
    public function printRequest(){
        return view("user.printrequest");
    }

    public function allRequest(){
        if(Auth::user()->role=="admin"){
        $requests=TakeRequest::where('head','=','approved')->orderBy('id','DESC')->get();
        return view("admin.allrequests",compact("requests"));
        }
        else if(Auth::user()->role=="head"){
            $requests=TakeRequest::where('admin','=','pending')
                                    ->where('department','=',Auth::user()->department)
                                    ->orderBy('id','DESC')->get();
            return view("head.allrequests",compact("requests"));
            }
        else
        abort(403);
    }
    public function deleteRequest($id){
        if(Auth::user()->role=="admin"){
            $requests=TakeRequest::find($id)->delete();
            return redirect()->back()->with("success","Deleted");
            }
            else
            abort(403);
    }
    public function viewDetail($id){
        if(Auth::user()->role=="admin"){
            TakeRequest::where('id','=',$id)->update([
                'status'=>"read",
            ]);
            $requests=Takerequest::where('id','=',$id)->get();
            return view("admin.requestdetail",compact("requests"));
            }
            else
            abort(403);
    }
    public function keepRequest(){
        if(Auth::user()->role=="keeper"){
         $keep=Withdraw::orderBy('id','DESC')->get();
         return view("keeper.recieverequest",compact('keep'));
        }
        else
        abort(403);
    }
    public function headApprove($id){
        if(Auth::user()->role=="head"){
            $requests=TakeRequest::where('id','=',$id)->update([
                'head'=>"approved",
            ]);
            return redirect()->back()->with('success',"");
        }
        else
        abort(403);
    }
    public function headDisApprove($id){
        if(Auth::user()->role=="head"){
            $requests=TakeRequest::where('id','=',$id)->update([
                'head'=>"pending",
            ]);
            return redirect()->back()->with('success',"");
        }
        else
        abort(403);
    }
    public function myRequest(){
        if(Auth::user()->role=="staff"){
            $request=TakeRequest::where('sender_email','=',Auth::user()->email)
            ->orderBy('id','DESC')->get();
            return view('user.myrequest',compact('request'));
        }
        else
        abort(403);
    }
    public function deleteMyRequest($id){
        if(Auth::user()->role=="staff"){
            TakeRequest::where('id','=',$id)->delete();
            $request=TakeRequest::where('sender_email','=',Auth::user()->email)->get();
            return view('user.myrequest',compact('request'));
        }
        else
        abort(403); 
    }
    public function reference(Request $request, $id){
        if(Auth::user()->role=="admin"){
            if (Withdraw::where('reference_no', $request->reference_no)->exists()) {
                if (TakeRequest::where('reference_no', $request->reference_no)->exists()){
                    return redirect()->back()->with('fail','Reference number already taken');
                 }
                 else{
            $req=TakeRequest::where('id','=',$id)->update([
                'admin'=>'approved',
                'reference_no'=>$request->reference_no,
                'taken'=>'yes'
            ]);
            if($req){
            $requests=TakeRequest::where('head','=','approved')->orderBy('id','DESC')->get();
            return view("admin.allrequests",compact("requests"))->with('success','.'); 
            }
        }
               }
               else{
                   return redirect()->back()->with('fail','UnKnown withdrawal Reference number');
               }
               }
        else
        abort(403);
    }
    public function itemTaken($id){
        if(Auth::user()->role=="keeper"){
            Withdraw::where('id','=',$id)->update([
                'status'=>"checked",
            ]);
            $keep=Withdraw::orderBy('id','DESC')->get();
            return view("keeper.recieverequest",compact('keep'));
        }
        else
        abort(403);
    }
}
