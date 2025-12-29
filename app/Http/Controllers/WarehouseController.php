<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Warehouse;
use App\Models\Notification;
use Auth;

class WarehouseController extends Controller
{
    public function readWarehouse(){
        if(Auth::user()->role=="admin"){
            $warehouses=Warehouse::all();
        return view("admin.warehouse",compact("warehouses"));
        }
        else
        abort(403);
    }
    public function addWarehouse(Request $request){
        if(Auth::user()->role=="clerk"){
        $warehouse=new Warehouse;
            $warehouse->warehousecode=$request->warehousecode;
            $warehouse->warehousename=$request->warehousename;
            $warehouse->location=$request->location;
            $warehouse->description=$request->description;
            $warehouse->created_by=Auth::user()->name;
            $warehouse->status="active"; 
            $warehouse->save();
        $not=new Notification;
            $not->user_id=Auth::users()->id;
            $not->title="title";
            $not->message="New Warehouse is registered";
            $not->status="1";
            $not->save();
        return redirect()->back()->with("success","New Warehouse created");   
        }
        else
        abort(403);
    }
    public function inActive($id){
        if(Auth::user()->role=="admin"){
            $ware=Warehouse::where('id','=',$id)->update([
                'status'=>'inactive',
            ]);
            return redirect()->back();
        }
        else
        abort(403);
    }
    public function active($id){
        if(Auth::user()->role=="admin"){
            $ware=Warehouse::where('id','=',$id)->update([
                'status'=>'active',
            ]);
            return redirect()->back();
        }
        else
        abort(403);
    }
    public function clerkWare(){
        if(Auth::user()->role=="clerk"){
            $warehouses=Warehouse::where('status','=','active')->get();
            return view('clerk.warehouse',compact('warehouses'));
        }
        else
        abort(403);
    }
    public function update(Request $request, $id){
        if(Auth::user()->role=="clerk"){
            $warehouses=Warehouse::find($id)->update([
                'warehousecode'=>$request->warehousecode,
                'warehousename'=>$request->warehousename,
                'location'=>$request->location,
                'description'=>$request->description,
            ]);
            return redirect()->back()->with('success','Warehouse updated');
        }
        else
        abort(403);
    }
    public function keepWarehouse(){
     if(Auth::user()->role=="keeper"){
        $warehouses=Warehouse::where('status','=','active')->orderBy('warehousename','ASC')->get();
        return view("keeper.warehouse",compact('warehouses'));
     }   
     else
     abort(403);
    }
}
