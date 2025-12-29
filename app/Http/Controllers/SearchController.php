<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Withdraw;
use App\Models\Item;
use App\Models\User;
use Auth;

class SearchController extends Controller
{
    public function withdrawSearch(Request $request){
         if(Auth::user()->role=="keeper"){
            $keep=Withdraw::where('reference_no','=',$request->search)->get();
            return view("keeper.recieverequest",compact('keep'));
        }
         else
        abort(403);
    }
    public function itemSearch(Request $request){
        if(Auth::user()->role=="admin"){
            if($request->isMethod('post')){
            $search=$request->get('table_search');
            $items=Item::where('itemname','like','%'.$search.'%')->orderBy('itemname','ASC')->get();
            }
            return view("admin.viewitem",compact("items"));
        }
        else
        abort(403);

    }
    public function headSearch(Request $request){
        if(Auth::user()->role=="head"){
            if($request->isMethod('post')){
            $search=$request->get('table_search');
            $items=Withdraw::where('withdraw_department','=',Auth::user()->department)->where('itemname','like','%'.$search.'%')->orderBy('itemname','ASC')->get();
            }
            return view("head.viewitem",compact("items"));
        }
        else
        abort(403);

    }
    public function userSearch(Request $request){
        if(Auth::user()->role=="admin"){
            if($request->isMethod('post')){
                $search=$request->get('user_search');
            $users=User::where('role','=','staff')->where('name', 'LIKE', '%'. $search .'%')->get();
            return view("admin.viewusers",compact("users"));
            }
        }
        else
        abort(403);

    }
    public function keeperSearch(Request $request){
        if(Auth::user()->role=="keeper"){
            if($request->isMethod('post')){
                $search=$request->get('item_search');
            $items=Item::where('status','=','active')
                        ->where('itemname', 'LIKE', '%'. $search .'%')->get();
            return view("keeper.viewitem",compact("items"));
            }
        }
        else
        abort(403);

    }
    public function clerkSearch(Request $request){
        if(Auth::user()->role=="clerk"){
            if($request->isMethod('post')){
                $search=$request->get('item_search');
            $items=Item::where('status','=','active')
                        ->where('itemname', 'LIKE', '%'. $search .'%')->get();
            return view("clerk.viewitem",compact("items"));
            }
        }
        else
        abort(403);

    }
    public function empSearch(Request $request){
        if(Auth::user()->role=="admin"){
            if($request->isMethod('post')){
                $search=$request->get('emp_search');
            $users=User::where('status','=','active')
                        ->where('role','!=','admin')
                        ->where('role','!=','head')
                        ->Where('role','!=','staff')
                        ->where('name', 'LIKE', '%'. $search .'%')->get();
            return view("admin.employee",compact("users"));
            }
        }
        else
        abort(403);

    }
}
