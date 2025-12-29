<?php

namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Warehouse;
use App\Models\Notification;
use Illuminate\Http\Request;
use Auth;

class CategoryController extends Controller
{
    public function adminCategory(){
        if(Auth::user()->role=="admin"){
        $categories=Category::orderBy('id', 'DESC')->get();
        return view("admin.category",compact("categories"));
        }
        else
        abort(403);
    }
    public function readCategory(){
        if(Auth::user()->role=="clerk"){
        $categories=Category::where('status','=','active')->orderBy('id','DESC')->get();
        return view("clerk.category",compact("categories"));
        }
        else
        abort(403);
    }
    public function addCategory(Request $request){
        if(Auth::user()->role=="clerk"){
        $validateData=$request->validate([
            'categorycode'=>'required|unique:categories|max:225',
            'categoryname'=>'required|max:225',
            'description'=>'required|max:700',
              ],[
                'categorycode.required'=>'ምድብ መለያ አልተሰጠም',
                'categorycode.unique'=>'ምድብ መለያ ተወስዷል',
                'categoryname.required'=>'ምድብ ስም አልተሰጠም',
                'description.required'=>'ገለፃ አልተሰጠም',
              ]);
        $category=new Category;
            $category->categorycode=$request->categorycode;
            $category->categoryname=$request->categoryname;
            $category->warehouse="Warehous-1";
            $category->description=$request->description;
            $category->created_by=Auth::user()->name;
            $category->status="active"; 
            $category->save();
        $not=new Notification;
            $not->user_id=Auth::user()->name;
            $not->title="title";
            $not->message="New Category is registered";
            $not->status="unread";
            $not->save();
    return redirect()->back()->with("success","New Category created");
            }
            else
            abort(403);
    }
    public function inActive($id){
        if(Auth::user()->role=="admin"){
            $inactive=Category::where('id','=',$id)->update([
                'status'=>'inactive',
            ]);
            return redirect()->back();
        }
        else
        abort(403);
    }
    public function active($id){
        if(Auth::user()->role=="admin"){
            $inactive=Category::where('id','=',$id)->update([
                'status'=>'active',
            ]);
            return redirect()->back();
        }
        else
        abort(403);
    }
    public function insert(){
        if(Auth::user()->role=="clerk"){
            $warehouses=Warehouse::where('status','=','active')->get();
            return view('clerk.addcategory',compact('warehouses'));
        }
        else
        abort(403);
    }
    public function update($id){
        if(Auth::user()->role=="clerk"){
            $category=Category::where('id','=',$id)->get();
            return view('clerk.updatecategory',compact('category'));
        }
        else
        abort(403);
    }
    public function edit(Request $request, $id){
        if(Auth::user()->role=="clerk"){
            $validateData=$request->validate([
                'categorycode'=>'required|max:225',
                'categoryname'=>'required|max:225',
                'description'=>'required|max:700',
                  ],[
                    'categorycode.required'=>'ምድብ መለያ አልተሰጠም',
                    'categoryname.required'=>'ምድብ ስም አልተሰጠም',
                    'description.required'=>'ገለፃ አልተሰጠም',
                  ]);
            $category=Category::where('id','=',$id)->update([
                'categorycode'=>$request->categorycode,
                'categoryname'=>$request->categoryname,
                'description'=>$request->description,
            ]);
            $categories=Category::where('status','=','active')->orderBy('id','DESC')->get();
            return view("clerk.category",compact("categories"))->with('success','Category Updated');
        }
        else
        abort(403);
    }
    public function keepCategory(){
        if(Auth::user()->role=="keeper"){
        $categories=Category::where('status','=','active')->orderBy('categoryname','ASC')->get();
            return view("keeper.category",compact("categories"));
    }
    else
    abort(403);
}
}
