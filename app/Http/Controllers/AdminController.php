<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use App\Models\TakeRequest;
use App\Models\Withdraw;
use App\Models\Warehouse;
use App\Models\Category;
use App\Models\Department;
use App\Models\Item;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Auth;
class AdminController extends Controller
{
    
    public function notification(Request $request){
        $count = Notification::where('status','=','unread')->count();
        if($count>0){
        return $count;
        }
         
    }
    public function requestNotice(Request $request){
        $count = TakeRequest::where('admin','=','pending')->
                              where('head','=','approved')->count();
         if($count > 0){
        return $count;
         }
         
    }
    public function withdraw(){
        $count = Withdraw::all()->count();
        return $count;
         
    }
    public function allNotification(){
     if(Auth::user()->role=="admin"){
        $notif=Notification::where('status','=','unread')->get();
        Notification::where("status",'=','unread')->update([
            'status'=>'read',
        ]);
        return view("admin.allnotification",compact("notif"));
     }
     else
     abort(403);
    }
    public function deleteNotice($id){
        $notic=Notification::find($id)->delete();
        return redirect()->back();
    }
    public function warehouse(){
        $ware=TakeRequest::where('status','=','active')->
        where('head','approved')->
        where('admin','pending')->count();
        return $ware;
    }
    public function category(){
        $cate=Category::where('status','=','active')->count();
        return $cate;
    }
    public function item(){
        $item=Item::where('status','=','active')->count();
        return $item;
    }
    public function department(){
        $department=Department::all()->count();
        return $department;
    }
    public function user(){
        $user=User::all()->count();
        return $user;
    }
    public function profile($id){
        $profiles=User::where('id','=',$id)->get();
        return view("profile.show",compact("profiles"));
    }
    public function update(Request $request,$id){
        $profile=User::where('id','=',$id)->update([
            'name'=>$request->name,
            'lastname'=>$request->lastname,
            'email'=>$request->email,
        ]);
       return redirect()->back()->with("success","ተቀይሯል");
    }
    // substr($location->description, 0,  20)
    public function password(Request $request){
        if(strlen($request->new) < 6){
            return redirect()->back()->with('fail','ይቅርታ የ ይለፍ ቃል ከ 6 ዲጂት በላይ መሆን አበት');
        }
        else if($request->new != $request->confirm){
            return redirect()->back()->with('fail','የ ይለፍ ቃል አልተመሳሰለም');

        }
            
        else{
                $current_user=Auth::user();
                if(Hash::check($request->old,$current_user->password)){
                    $current_user->update([
                        'password'=>Hash::make($request->new),
                    ]);
                    return redirect()->back()->with('success','የይለፍ ቃል ተቀይሯል');
                }
                else
                {
                    return redirect()->back()->with('fail','ያስገቡት የይለፍ ቃል የተሳሳተ ነው');
                }
            }
        }
    public function photo(Request $request,$id){
        $validate= $request->validate([
            'profile'=>'required|mimes:jpg,jpeg,png',
        ],
        [
            'profile.mimes'=>'በ jpg,jpeg,png ፎርማት መሆን አለበት',
        ]
    );
        $profile = $request->file('profile');
        $profile_name=hexdec(uniqid());
        $img_ext=strtolower($profile->getClientOriginalExtension());
        $img_name=$profile_name.'.'.$img_ext;
        $img_loc='profile/';
        $last_img=$img_loc.$img_name;
        $profile->move($img_loc,$img_name);
        $pro=User::where('id','=',$id)->update([
            'profile_photo_path'=>$last_img,
        ]);
        if($pro){
            return redirect()->back()->with('success','');
        }
        else
        return redirect()->back()->with('fail','');
    }
    public function head($id){
            if(Auth::user()->role=="admin"){
                $users=User::where('id','=',$id)
                           ->where('role','=','head')
                           ->where('status','=','active')->get();
                return view("admin.addhead",compact('users'));
            }
            else{
                abort(403);
            }
    }
}
