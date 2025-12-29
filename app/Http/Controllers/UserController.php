<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Department;
use App\Models\Item;
use App\Models\TakeRequest;
use Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function index(){
        if(Auth::user()->role=="admin"){
            $items=Item::orderBy('id','DESC')->get();            
        return view("admin.dashboard",compact("items"));
        }
        if(Auth::user()->role=="clerk"){
            $item=Item::count();
            $categories=Item::distinct('category')->count();
        return view('clerk.dashboard', compact('item', 'categories'));
        } 


        if(Auth::user()->role=="keeper"){
            $item=Item::count();
            return view("keeper.dashboard",compact("item"));
            }
        if(Auth::user()->role=="head"){
            $requests=TakeRequest::where('admin','=','pending')
            ->where('department','=',Auth::user()->department)
            ->orderBy('id','DESC')->get();
            return view("head.allrequests",compact("requests"));
                }
        if(Auth::user()->role=="staff"){
            if(Auth::user()->status=="inactive"){
                abort(403);
            }
            else{
                return view("user.request");
            }
            }
    }
    public function userRegister(){
        if(Auth::user()->role=="admin"){
            $dep=Department::orderBy('dep_name','ASC')->get();
        return view('admin.userregister',compact('dep'));
        }
        else if(Auth::user()->role=="head"){
        return view('head.registeruser');
        }
        else
        abort(403);
    }
    public function registerHead(Request $request){
        if(Auth::user()->role=="admin"){
            $validateData=$request->validate([
                'firstname' => 'required|max:255',
                'lastname' => 'required|max:255',
                'phonenumber'=>'required|unique:users|min:10',
                'email'=>'required|unique:users|max:100',
                'department'=>'required',
                'password'=>'required|min:2|confirmed', 
            ],
            [
                'firstname.required' => 'የስሙ መስክ ባዶ ነው እባክዎን ይሙሉ',
                'lastname.required' => 'የአባት ስም መስክ ባዶ ነው እባክዎን ይሙሉ',
                'phonenumber.required'=>'የስልክ ቁጥሩ ባዶ ነው እባክዎ ይሙሉ',
                'email.required'=>'ኢሜሉ ባዶ ነው እባክዎ ይሙሉ',
                'department.required'=>'ዲፓርትመንት አልተመረጠም',
                'phonenumber.min'=>'የስልክ ቁጥር በጣም ትንሽ ነው እባክዎን ትክክለኛውን ያስገቡ',
                'phonenumber.unique'=>'ይህ ስልክ ቁጥር ተወስዷል እባክዎ ሌላ ይሞክሩ',
                'email.unique'=>'ኢሜሉ ተወስዷል እባክዎ ሌላ ይሞክሩ',
                
                'password.required'=>'የፓስዎርድ መስክ ባዶ ነው',
                'password.min'=>'ፓስዎርድ ቢያንስ 6 ቁጥር መሆን አለበት',
                'password.confirmed'=>'ፓስዎርድ እና ማረጋገጫ ፓስዎርድ የማይስማማ',
            ]
            );
            Department::where('dep_name','=',$request->department)->update([
                'head'=>$request->firstname,
                   ]);
            $user=new User;
            $user->name=$request->firstname;
            $user->lastname=$request->lastname;
            $user->phonenumber=$request->phonenumber;
            $user->email=$request->email;
            $user->role="head";
            $user->department=$request->department;
            if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
            } else {
    // Optional: throw validation error or assign a default password
          return redirect()->back()->with('fail', 'Password is required.');
               }
            $user->status="active";
       $user->save();
       if($user){
       return redirect()->back()->with('success','በትክክል ተመዝግቧል ');
       }
       else{
           return redirect()->back()->with('fail','አልተሳካም የሆነ ነገር ተሳስቷል');
       }
        }
        else
        abort(403);
    }



    public function register(Request $request){
        if(Auth::user()->role=="admin"){
        $validateData=$request->validate([
            'firstname' => 'required|max:255',
            'lastname' => 'required|max:255',
            'phonenumber'=>'required|unique:users|min:9',
            'email'=>'required|unique:users|max:100',
            'role'=>'required',
            'department'=>'required'
        ],
        [
            'firstname.required' => 'የስሙ መስክ ባዶ ነው እባክዎን ይሙሉ',
            'lastname.required' => 'የአባት ስም መስክ ባዶ ነው እባክዎን ይሙሉ',
            'phonenumber.required'=>'የስልክ ቁጥሩ ባዶ ነው እባክዎ ይሙሉ',
            'email.required'=>'ኢሜሉ ባዶ ነው እባክዎ ይሙሉ',
            'role.required'=>'ሚና አልተመረጠም',
            'department.required'=>'ዲፓርትመንት አልተመረጠም',
            'phonenumber.min'=>'የስልክ ቁጥር በጣም ትንሽ ነው እባክዎን ትክክለኛውን ያስገቡ',
            'phonenumber.unique'=>'ይህ ስልክ ቁጥር ተወስዷል እባክዎ ሌላ ይሞክሩ',
            'email.unique'=>'ኢሜሉ ተወስዷል እባክዎ ሌላ ይሞክሩ',
        ]
        );
       $user=new User;
           $user->name=$request->firstname;
           $user->lastname=$request->lastname;
           $user->phonenumber=$request->phonenumber;
           $user->email=$request->email;
           $user->role=$request->role;
           $user->department=$request->department;
           $user->password=Hash::make("password");
           $user->status="active";
      $user->save();
      if($user){
      return redirect()->back()->with('success','በትክክል ተመዝግቧል ');
      }
      else{
          return redirect()->back()->with('fail','አልተሳካም የሆነ ነገር ተሳስቷል');
      }
    }
    else if(Auth::user()->role=="head"){
        $validateData=$request->validate([
            'firstname' => 'required|max:255',
            'lastname' => 'required|max:255',
            'phonenumber'=>'required|unique:users|min:10|max:10',
            'email'=>'required|unique:users|max:100',
        ],
        [
            'firstname.required' => 'የስሙ መስክ ባዶ ነው እባክዎን ይሙሉ',
            'lastname.required' => 'የአባት ስም መስክ ባዶ ነው እባክዎን ይሙሉ',
            'phonenumber.required'=>'የስልክ ቁጥሩ ባዶ ነው እባክዎ ይሙሉ',
            'email.required'=>'ኢሜሉ ባዶ ነው እባክዎ ይሙሉ',
            'phonenumber.min'=>'የስልክ ቁጥር በጣም ትንሽ ነው እባክዎን ትክክለኛውን ያስገቡ',
            'phonenumber.unique'=>'ይህ ስልክ ቁጥር ተወስዷል እባክዎ ሌላ ይሞክሩ',
            'email.unique'=>'ኢሜሉ ተወስዷል እባክዎ ሌላ ይሞክሩ',
        ]
        );
       $user=new User;
           $user->name=$request->firstname;
           $user->lastname=$request->lastname;
           $user->phonenumber=$request->phonenumber;
           $user->email=$request->email;
           $user->role="staff";
           $user->department=Auth::user()->department;
           $user->password=Hash::make("password");
           $user->status="active";
      $user->save();
      if($user){
      return redirect()->back()->with('success','በትክክል ተመዝግቧል ');
      }
      else{
          return redirect()->back()->with('fail','አልተሳካም የሆነ ነገር ተሳስቷል');
      }   
    }
    else
    abort(403);
    }

    public function allUsers(){
        if(Auth::user()->role=="admin"){

        $users=User::where('role','=','staff')->
                 orderBy('id', 'DESC')->paginate(6);
        return view("admin.viewusers", compact("users"));
        }
        else if(Auth::user()->role=="head"){
        $users=User::where('department','=',Auth::user()->department)->orderBy('id', 'DESC')->get();
        return view("head.viewuser", compact("users"));
        }
        else
        abort(403);
    } 

    public function update($id){
        if(Auth::user()->role=="admin"){
        $users=User::find($id);
        return view("admin.userupdate",compact("users"));
        }
        else if(Auth::user()->role=="head"){
            $users=User::find($id);
            return view("head.updateuser",compact("users"));
            }
        else
        abort(403);
    }
    public function edit(Request $request,$id){
        if(Auth::user()->role=="admin"){
            $validateData=$request->validate([
                'firstname' => 'required|max:255',
                'lastname' => 'required|max:255',
                'phonenumber'=>'required|min:10|max:10',
                'email'=>'required|max:100',
                'role'=>'required',
                'department'=>'required',
                'password' => 'nullable|min:2|confirmed'
            ],
            [
                'firstname.required' => 'የስሙ መስክ ባዶ ነው እባክዎን ይሙሉ',
                'lastname.required' => 'የአባት ስም መስክ ባዶ ነው እባክዎን ይሙሉ',
                'phonenumber.required'=>'የስልክ ቁጥሩ ባዶ ነው እባክዎ ይሙሉ',
                'email.required'=>'ኢሜሉ ባዶ ነው እባክዎ ይሙሉ',
                'role.required'=>'ሚና አልተመረጠም',
                'department.required'=>'ዲፓርትመንት አልተመረጠም',
                'phonenumber.min'=>'የስልክ ቁጥር በጣም ትንሽ ነው እባክዎን ትክክለኛውን ያስገቡ',
                'password.min' => 'ፓስዎርድ ቢያንስ 6 ቁጥር መሆን አለበት',
                'password.confirmed' => 'ፓስዎርድ እና ማረጋገጫ ፓስዎርድ የማይስማማ',
          
                ]
            );
        $users=User::find($id)->update([
            'name'=>$request->firstname,
            'lastname'=>$request->lastname,
            'phonenumber'=>$request->phonenumber,
            'email'=>$request->email,
            'role'=>$request->role,
            'department'=>$request->department,
            'password'=>$request->password,
        ]);



        return Redirect()->route('all-users')->with('success','');
    }


   else if(Auth::user()->role=="head"){
    $validateData=$request->validate([
        'firstname' => 'required|max:255',
        'lastname' => 'required|max:255',
        'phonenumber'=>'required|min:10|max:10',
        'email'=>'required|max:100',
    ],
    [
        'firstname.required' => 'የስሙ መስክ ባዶ ነው እባክዎን ይሙሉ',
        'lastname.required' => 'የአባት ስም መስክ ባዶ ነው እባክዎን ይሙሉ',
        'phonenumber.required'=>'የስልክ ቁጥሩ ባዶ ነው እባክዎ ይሙሉ',
        'email.required'=>'ኢሜሉ ባዶ ነው እባክዎ ይሙሉ',
        'phonenumber.min'=>'የስልክ ቁጥር በጣም ትንሽ ነው እባክዎን ትክክለኛውን ያስገቡ',
    ]
    );
        $users=User::find($id)->update([
            'name'=>$request->firstname,
            'lastname'=>$request->lastname,
            'phonenumber'=>$request->phonenumber,
            'email'=>$request->email,
        ]);
        return Redirect()->route('all-users')->with('success','');
    }
    else
    abort(403);
    }
    public function delete($id){
        if(Auth::user()->role=="admin"){
        User::find($id)->delete();
        $users=User::where('role','=','clerk')
                    ->orWhere('role','=','keeper')->get();
             return view('admin.employee',compact('users'))->with("success","User Deleted");        }
        else if(Auth::user()->role=="head"){
            User::find($id)->delete();
            $users=User::where('role','staff')
                       ->where('department','=',Auth::user()->department)->get();
        return view('head.viewuser',compact('users'))->with("success","User Deleted");
        }
        else
        abort(403);
    }
    public function deleteHead($id){
        if(Auth::user()->role=="admin"|| Auth::user()->role=="head"){
        User::find($id)->delete();
        $heads=User::where('role','=','head')->get();
        return view('admin.head',compact('heads'))->with("success","User Deleted");
        }
        else
        abort(403);
    }
    public function updateHead(Request $request,$id){
        if(Auth::user()->role=="admin"){
            $users=User::where('id','=',$id)->get();
            return view('admin.updatehead',compact('users'));
        }
        else
        abort(403);
    }
    public function editHead(Request $request,$id){
         if(Auth::user()->role=="admin"){
        $validateData=$request->validate([
            'firstname' => 'required|max:255',
            'lastname' => 'required|max:255',
            'phonenumber'=>'required|min:10|max:10',
            'email'=>'required|max:100',
            'password' => 'nullable|min:2|confirmed',
            
        ],
        [
            'firstname.required' => 'የስሙ መስክ ባዶ ነው እባክዎን ይሙሉ',
            'lastname.required' => 'የአባት ስም መስክ ባዶ ነው እባክዎን ይሙሉ',
            'phonenumber.required'=>'የስልክ ቁጥሩ ባዶ ነው እባክዎ ይሙሉ',
            'email.required'=>'ኢሜሉ ባዶ ነው እባክዎ ይሙሉ',
            'phonenumber.min'=>'የስልክ ቁጥር በጣም ትንሽ ነው እባክዎን ትክክለኛውን ያስገቡ',
        ]
        );
           Department::where('dep_name','=',$request->department)->update([
            'head'=>$request->firstname,
               ]);
            $users=User::find($id)->update([
                'name'=>$request->firstname,
                'lastname'=>$request->lastname,
                'phonenumber'=>$request->phonenumber,
                'email'=>$request->email,
            ]);
            $heads=User::where('role','=','head')->get();
            return view("admin.head",compact('heads'))->with('success','!');
        }
        else
        abort(403);
        }
    public function head(){
        if(Auth::user()->role=="admin"){
            $heads=User::where('role','=','head')->get();
            return view("admin.head",compact("heads"));
        }
        else
        abort(403);
    }
    public function addHead(){
        if(Auth::user()->role=="admin"){
            $head=Department::all();
            return view("admin.departmenthead",compact("head"));
        }
        else
        abort(403);
    }
    public function employee(){
        if(Auth::user()->role=="admin"){
         $users=User::where('role','=','keeper')->
                      orWhere('role','=','clerk')->get();
          return view("admin.employee",compact('users'));
        }
        else
        abort(403);
    }

  public function registerEmployee(){
    if(Auth::user()->role=="admin"){

        $departments = Department::orderBy('dep_name','ASC')->get();

        return view("admin.addemployee", compact('departments'));
    }
    else
    abort(403);
}



    public function addEmployee(Request $request){
        if(Auth::user()->role=="admin"){
            
            $validateData=$request->validate([
                'firstname' => 'required|max:255',
                'lastname' => 'required|max:255',
                'phonenumber'=>'required|unique:users|min:9',
                'email'=>'required|unique:users|max:100',
                'role'=>'required',
                'password' => 'required|min:6|confirmed',
            ],
            [
                'firstname.required' => 'የስሙ መስክ ባዶ ነው እባክዎን ይሙሉ',
                'lastname.required' => 'የአባት ስም መስክ ባዶ ነው እባክዎን ይሙሉ',
                'phonenumber.required'=>'የስልክ ቁጥሩ ባዶ ነው እባክዎ ይሙሉ',
                'email.required'=>'ኢሜሉ ባዶ ነው እባክዎ ይሙሉ',
                'role.required'=>'ሚና አልተመረጠም',
                'phonenumber.min'=>'የስልክ ቁጥር በጣም ትንሽ ነው እባክዎን ትክክለኛውን ያስገቡ',
                'phonenumber.unique'=>'ይህ ስልክ ቁጥር ተወስዷል እባክዎ ሌላ ይሞክሩ',
                'email.unique'=>'ኢሜሉ ተወስዷል እባክዎ ሌላ ይሞክሩ',
            ]
            );
           $user=new User;
               $user->name=$request->firstname;
               $user->lastname=$request->lastname;
               $user->phonenumber=$request->phonenumber;
               $user->email=$request->email;
               $user->role=$request->role;
               $user->department = $request->department; 
               $user->password = Hash::make($request->password);
               $user->status="active";
          $user->save();
          if($user){
          return redirect()->back()->with('success','በትክክል ተመዝግቧል ');
          }
          else{
              return redirect()->back()->with('fail','አልተሳካም የሆነ ነገር ተሳስቷል');        
            }
        }
        else
        abort(403);
    }
    public function updateEmployee(Request $request,$id){
        if(Auth::user()->role=="admin"){
            $users=User::where('id','=',$id)->get();
            return view('admin.updateemployee',compact('users'));
        }
        else
        abort(403);
    }
    public function editEmployee(Request $request,$id){
         if(Auth::user()->role=="admin"){
        $validateData=$request->validate([
            'firstname' => 'required|max:255',
            'lastname' => 'required|max:255',
            'phonenumber'=>'required|min:10|max:10',
            'email'=>'required|max:100',
        ],
        [
            'firstname.required' => 'የስሙ መስክ ባዶ ነው እባክዎን ይሙሉ',
            'lastname.required' => 'የአባት ስም መስክ ባዶ ነው እባክዎን ይሙሉ',
            'phonenumber.required'=>'የስልክ ቁጥሩ ባዶ ነው እባክዎ ይሙሉ',
            'email.required'=>'ኢሜሉ ባዶ ነው እባክዎ ይሙሉ',
            'phonenumber.min'=>'የስልክ ቁጥር በጣም ትንሽ ነው እባክዎን ትክክለኛውን ያስገቡ',
        ]
        );
            $users=User::find($id)->update([
                'name'=>$request->firstname,
                'lastname'=>$request->lastname,
                'phonenumber'=>$request->phonenumber,
                'email'=>$request->email,
            ]);
            $users=User::where('role','=','keeper')->
                        orWhere('role','=','clerk')->
                        orWhere('role','=','admin')->get();
            return view("admin.employee",compact('users'))->with('success','!');
        }
        else
        abort(403);
        }
    public function activateUser($id){
        if(Auth::user()->role=="admin"){
            $user=User::where('id','=',$id)->update([
                'status'=>'active',
            ]);
            $users=User::where('role','=','staff')->get();
            return view("admin.viewusers",compact('users'));        }
        else
        abort(403);
    }
    public function inActivateUser($id){
        if(Auth::user()->role=="admin"){
            $user=User::where('id','=',$id)->update([
                'status'=>'inactive',
            ]);
            $users=User::where('role','=','staff')->get();
            return view("admin.viewusers",compact('users'));
        }
        else
        abort(403);
    } 
}
