<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use Auth;

class DepartmentController extends Controller
{
   public function department(){
    if(Auth::user()->role == "admin"){

      $dep = Department::orderBy('dep_name','ASC')->get();
      return view("admin.department", compact("dep"));  // <-- change here

    }
    abort(403);
}

    public function addDepartment(Request $request){
        if(Auth::user()->role=="admin"){
        $dep=new Department;
        $dep->dep_name=$request->dep_name;
        $dep->head="no";
        $dep->save();
        return redirect()->back()->with("success","New department Added");
    }
    else
    abort(403);
    }
    public function delete($id){
        if(Auth::user()->role=="admin"){
           $dep=Department::find($id)->delete();
           return redirect()->back();
        }
        else
        abort(403);
    }
}
