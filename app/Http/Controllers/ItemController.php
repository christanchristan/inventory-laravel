<?php

namespace App\Http\Controllers;
use App\Models\Item;
use App\Models\Category;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Models\Withdraw;

use Auth;

class ItemController extends Controller
{
    public function addItem(Request $request){
        if(Auth::user()->role=="clerk"){
        $validateData=$request->validate([
            'itemcode' => 'required|unique:items|max:255',
            'itemname' => 'required|max:255',
            'quantity'=>'required|integer',
            'unit_price'=>'required|integer',
            'brand'=>'required',
            'model'=>'required',
            'category'=>'required',
            'item_photo'=>'required|mimes:jpg,jpeg,png',
        ],
        [                
            'itemcode.required' => 'የኮድ መስክ ባዶ ነው እባክዎን ይሙሉ',
            'itemcode.unique'=>'ይህ ኮድ ተወስዷል እባክዎ ሌላ ይሞክሩ',
            'itemname.required' => 'የእቃ ስም ባዶ ነው እባክዎን ይሙሉ',
            'quantity.required'=>'ብዛት አልተጠቀሰም እባክዎ ይሙሉ',
            'unit_price.required'=>'ዋጋ አልተጠቀሰም እባክዎ ይሙሉ',
            'brand.required'=>'ብራንድ አልተመረጠም',
            'model.required'=>'ሞዴል አልተመረጠም',
            'category.required'=>'መደብ አልተመረጠም',
            'item_photo.required'=>"ፎቶ አልተመረጠም",
            'item_photo.mimes'=>"ያልተፈቀደ ፎርማት"
            ]
            );
            $profile = $request->file('item_photo');
            $profile_name=hexdec(uniqid());
            $img_ext=strtolower($profile->getClientOriginalExtension());
            $img_name=$profile_name.'.'.$img_ext;
            $img_loc='pictures/';
            $last_img=$img_loc.$img_name;
            $profile->move($img_loc,$img_name);
          $item=new Item;
           $item->itemcode=$request->itemcode;
           $item->itemname=$request->itemname;
           $item->quantity=$request->quantity;
           $item->unit_price=$request->unit_price;
           $item->brand=$request->brand;
           $item->model=$request->model;
           $item->category=$request->category;
           $item->status="active";
           $item->item_photo_path=$last_img;
      $item->save();
            $not=new Notification;
            $not->user_id=Auth::user()->name;
            $not->title="item";
            $not->message=" አዲስ እቃ ተመዝግቧል";
            $not->status="1";
      $not->save();
      return redirect()->back()->with('success','1');
    }
    else
    abort(403);

    }
    public function registerItem(){
        if(Auth::user()->role=="clerk"){
        $items=Item::where('status','=','active')->orderBy('id', 'DESC')->get();
          return view("clerk.viewitem",compact("items"));
        }
        else
        abort(403);
    }
    public function readItem(){
        if(Auth::user()->role=="admin"){
        $items=Item::all();
        return view("admin.viewitem",compact("items"));
        }
        else if(Auth::user()->role=="head"){
            $items=Withdraw::where('withdraw_department','=',Auth::user()->department)->get();
            return view("head.viewitem",compact("items"));
        }
        else
        abort(403);

    }
    public function categoryList(){
        if(Auth::user()->role=="clerk"){
        $cat_list=Category::where('status','=','active')->orderBy('id','DESC')->get();
        return view("clerk.registeritem",compact("cat_list"));
        }
        else
        abort(403);
    }
    public function update($id){
        if(Auth::user()->role=="clerk"){
        $item=Item::where('id','=',$id)->get();
        $cat_list=Category::orderBy('id','DESC')->get();
        return view("clerk.itemupdate",compact("item"));
        }
        else
        abort(403);
    }
    public function edit(Request $request,$id){
        if(Auth::user()->role=="clerk"){
            $validateData=$request->validate([
                'itemcode' => 'required|max:255',
                'itemname' => 'required|max:255',
                'quantity'=>'required|integer',
                'unit_price'=>'required|integer',
                'brand'=>'required',
                'model'=>'required',
                'category'=>'required',
            ],
            [                
                'itemcode.required' => 'የኮድ መስክ ባዶ ነው እባክዎን ይሙሉ',
                'itemname.required' => 'የእቃ ስም ባዶ ነው እባክዎን ይሙሉ',
                'quantity.required'=>'ብዛት አልተጠቀሰም እባክዎ ይሙሉ',
                'unit_price.required'=>'ዋጋ አልተጠቀሰም እባክዎ ይሙሉ',
                'brand.required'=>'ብራንድ አልተመረጠም',
                'model.required'=>'ሞዴል አልተመረጠም',
                'category.required'=>'መደብ አልተመረጠም',
                'item_photo.required'=>"ፎቶ አልተመረጠም",
                ]
                );
        $item=Item::where('id','=',$id)->update([
            'itemcode'=>$request->itemcode,
            'itemname'=>$request->itemname,
            'quantity'=>$request->quantity,
            'unit_price'=>$request->unit_price,
            'brand'=>$request->brand,
            'model'=>$request->model,
            'category'=>$request->category,
        ]);
    $items=Item::where('status','=','active')->orderBy('id', 'DESC')->get();
      return view('clerk.viewitem',compact('items'))->with("success","Item  updated");
    }
    else
    abort(403);
    }
    public function withdraw(){
        if(Auth::user()->role=="admin"){
        $withdraw=Item::orderBy('id','DESC')->get();
        return view('keeper.withdraw',compact('withdraw'));
        }
        else
        abort(403);
    }
    public function inActive($id){
        if(Auth::user()->role=="admin"){
        $inactive=Item::where('id','=',$id)->update([
            'status'=>"inactive",
        ]);
        return redirect()->back();
    }
    else
    abort(403);
    }
    public function active($id){
        if(Auth::user()->role=="admin"){
        $inactive=Item::where('id','=',$id)->update([
            'status'=>"active",
        ]);
        return redirect()->back();
    }
    else
    abort(403);
    }
    public function keepItem(){
        if(Auth::user()->role=="keeper"){
            $items=Item::where('status','=','active')->orderBy('id','DESC')->get();
            return view("keeper.viewitem",compact("items"));
        }
        else
        abort(403);
    }
    
}
