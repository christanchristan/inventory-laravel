<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\WithdrawController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\MailController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

 //admin routes
Route::middleware(['auth:sanctum', 'verified'])->get('/', [userController::class,'index']);
Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', [userController::class,'index'])->name('dashboard'); 
Route::middleware(['auth:sanctum', 'verified'])->get('/registeration',[UserController::class,'userRegister']);

Route::middleware(['auth:sanctum', 'verified'])->get('/read/notification',[AdminController::class,"allNotification"])->name("read-notification");
Route::middleware(['auth:sanctum', 'verified'])->get('/notification',[AdminController::class,"notification"])->name("notification");
Route::middleware(['auth:sanctum', 'verified'])->get('/request/notification',[AdminController::class,'requestNotice'])->name('request-notice');
Route::middleware(['auth:sanctum', 'verified'])->get('/delete/notification/{id}',[AdminController::class,'deleteNotice'])->name('delete-notice');

//user routes
Route::middleware(['auth:sanctum', 'verified'])->get('/department/head', [UserController::class,'head'])->name("department-head");
Route::middleware(['auth:sanctum', 'verified'])->get('/employees', [UserController::class,'employee'])->name("all-employee");
Route::middleware(['auth:sanctum', 'verified'])->get('/viewusers', [UserController::class,'allUsers'])->name("all-users");
Route::middleware(['auth:sanctum', 'verified'])->post('/registeruser', [UserController::class,'register'])->name("register-users");
Route::middleware(['auth:sanctum', 'verified'])->post('/register/head', [UserController::class,'registerHead'])->name("register-head");
Route::middleware(['auth:sanctum', 'verified'])->get('/update/users/{id}',[UserController::class,'update'])->name("update-users");
Route::middleware(['auth:sanctum', 'verified'])->get('/update/head/{id}',[UserController::class,'updateHead'])->name("update-head");
Route::middleware(['auth:sanctum', 'verified'])->post('/edit/head/{id}',[UserController::class,'editHead'])->name("edit-head");
Route::middleware(['auth:sanctum', 'verified'])->get('/update/employee/{id}',[UserController::class,'updateEmployee'])->name("update-employee");
Route::middleware(['auth:sanctum', 'verified'])->post('/edit/employee/{id}',[UserController::class,'editEmployee'])->name("edit-employee");
Route::middleware(['auth:sanctum', 'verified'])->post('/edit/users/{id}', [UserController::class,'edit'])->name("edit-users");
Route::middleware(['auth:sanctum', 'verified'])->get('/delete/users/{id}', [UserController::class,'delete'])->name("delete-users");
Route::middleware(['auth:sanctum', 'verified'])->get('/delete/head/{id}', [UserController::class,'deleteHead'])->name("delete-head");
Route::middleware(['auth:sanctum', 'verified'])->post('/add/employee', [UserController::class,'addEmployee'])->name("add-employee");
Route::middleware(['auth:sanctum', 'verified'])->get('/register/employee', [UserController::class,'registerEmployee'])->name("register-employee");
Route::middleware(['auth:sanctum', 'verified'])->get('/inactivate/users/{id}', [UserController::class,'inActivateUser'])->name("inactivate-user");
Route::middleware(['auth:sanctum', 'verified'])->get('/activate/users/{id}', [UserController::class,'activateUser'])->name("activate-user");
Route::middleware(['auth:sanctum', 'verified'])->get('/add/department/head', [UserController::class,'addHead'])->name("add-head");
//item entry routes
Route::middleware(['auth:sanctum', 'verified'])->get('/item', [ItemController::class,'categoryList'])->name("cate-list");
Route::middleware(['auth:sanctum', 'verified'])->post('/additem', [ItemController::class,'addItem'])->name("add-item");
Route::middleware(['auth:sanctum', 'verified'])->get('/allitems', [ItemController::class,'readItem'])->name("read-item");
Route::middleware(['auth:sanctum', 'verified'])->get('/keeper/allitems', [ItemController::class,'keepItem'])->name("kee-item");
Route::middleware(['auth:sanctum', 'verified'])->get('/register/items', [ItemController::class,'registerItem'])->name("register-item");
Route::middleware(['auth:sanctum', 'verified'])->get('/update/items/{id}',[ItemController::class,'update'])->name("update-items");
Route::middleware(['auth:sanctum', 'verified'])->post('/edit/items/{id}', [ItemController::class,'edit'])->name("edit-items");

//item withdrawal routes
Route::middleware(['auth:sanctum', 'verified'])->get('/item/withdraw',[ItemController::class,'withdraw'])->name('withdraw');
Route::middleware(['auth:sanctum', 'verified'])->get('/inactive/item/{id}',[ItemController::class,'inActive'])->name('inactive-item');
Route::middleware(['auth:sanctum', 'verified'])->get('/active/item/{id}',[ItemController::class,'active'])->name('active-item');
//report routes
Route::middleware(['auth:sanctum', 'verified'])->get('/entryreport',[ReportController::class,'entryreport'])->name("entry-report");
Route::middleware(['auth:sanctum', 'verified'])->get('/withdrawreport',[ReportController::class,'withdrawreport'])->name("withdraw-report");

//category routes
Route::middleware(['auth:sanctum', 'verified'])->get('/categories',[CategoryController::class,'readCategory'])->name("read-category");
Route::middleware(['auth:sanctum', 'verified'])->get('/keeper/categories',[CategoryController::class,'keepCategory'])->name("keep-category");
Route::middleware(['auth:sanctum', 'verified'])->get('/inactive/category/{id}',[CategoryController::class,'inActive'])->name("inactive-category");
Route::middleware(['auth:sanctum', 'verified'])->get('/active/category/{id}',[CategoryController::class,'active'])->name("active-category");
Route::middleware(['auth:sanctum', 'verified'])->get('/admin/categories',[CategoryController::class,'adminCategory'])->name("admin-category");
Route::middleware(['auth:sanctum', 'verified'])->post('/addcategory', [CategoryController::class,'addCategory'])->name("add-category");
Route::middleware(['auth:sanctum', 'verified'])->get('/add/category', [CategoryController::class,'insert'])->name("new-category");
Route::middleware(['auth:sanctum', 'verified'])->get('/update/category/{id}', [CategoryController::class,'update'])->name("update-category");
Route::middleware(['auth:sanctum', 'verified'])->post('/edit/category/{id}', [CategoryController::class,'edit'])->name("edit-category");
//warehouse routes
Route::middleware(['auth:sanctum', 'verified'])->get('/keeper/warehouses',[WarehouseController::class,'keepWarehouse'])->name("keep-warehouse");
Route::middleware(['auth:sanctum', 'verified'])->get('/warehouses',[WarehouseController::class,'readWarehouse'])->name("read-warehouse");
Route::middleware(['auth:sanctum', 'verified'])->post('/addwarehouse', [WarehouseController::class,'addWarehouse'])->name("add-warehouse");
Route::middleware(['auth:sanctum', 'verified'])->get('/inactive/warehouse/{id}',[WarehouseController::class,'inActive'])->name("inactive-warehouse");
Route::middleware(['auth:sanctum', 'verified'])->get('/active/warehouse/{id}', [WarehouseController::class,'active'])->name("active-warehouse");
Route::middleware(['auth:sanctum', 'verified'])->get('/clerk/warehouses', [WarehouseController::class,'clerkWare'])->name("clerk-warehouse");
Route::middleware(['auth:sanctum', 'verified'])->post('/update/warehouses/{id}', [WarehouseController::class,'update'])->name("clerk-warehouse");
//request controller routes
Route::middleware(['auth:sanctum', 'verified'])->get('/item/taken/{id}',[RequestController::class,'itemTaken'])->name("item-taken");
Route::middleware(['auth:sanctum', 'verified'])->get('/view/detail/{id}',[RequestController::class,'viewDetail'])->name("view-detail");
Route::middleware(['auth:sanctum', 'verified'])->post('/submit/reference/{id}',[RequestController::class,'reference'])->name("view-detail");
Route::middleware(['auth:sanctum', 'verified'])->get('/item/request',[RequestController::class,'request'])->name('item-request');
Route::middleware(['auth:sanctum', 'verified'])->post('/send/request',[RequestController::class,'sendRequest'])->name("request");
Route::middleware(['auth:sanctum', 'verified'])->get('/print/request',[RequestController::class,'printRequest'])->name('print-request');
Route::middleware(['auth:sanctum', 'verified'])->get('/head/approve/{id}',[RequestController::class,'headApprove'])->name("approve");
Route::middleware(['auth:sanctum', 'verified'])->get('/head/disapprove/{id}',[RequestController::class,'headDisApprove'])->name("disapprove");
Route::middleware(['auth:sanctum', 'verified'])->get('/my/request',[RequestController::class,'myRequest'])->name("my-request");
Route::middleware(['auth:sanctum', 'verified'])->get('/delete/myrequest/{id}',[RequestController::class,'deleteMyRequest'])->name("delete-myrequest");

Route::middleware(['auth:sanctum', 'verified'])->get('/approve/request',[RequestController::class,'approveRequest'])->name('approve-request');
Route::middleware(['auth:sanctum', 'verified'])->get('/delete/request/{id}',[RequestController::class,'deleteRequest'])->name('delete-request');
Route::middleware(['auth:sanctum', 'verified'])->get('/print/approval',[RequestController::class,'printApproval'])->name('print-approval');
Route::middleware(['auth:sanctum', 'verified'])->get('/all/requests',[RequestController::class,'allRequest'])->name('all-approval');
Route::middleware(['auth:sanctum', 'verified'])->get('/withdraw/requests',[RequestController::class,'keepRequest'])->name('keep-request');
//department routes
Route::middleware(['auth:sanctum', 'verified'])->get('/departments',[DepartmentController::class,'department'])->name('all-department');
Route::middleware(['auth:sanctum', 'verified'])->post('/add/department',[DepartmentController::class,'addDepartment'])->name('new-department');
Route::middleware(['auth:sanctum', 'verified'])->get('/delete/department/{id}',[DepartmentController::class,'delete'])->name('delete-department');
//withdraw routes
Route::middleware(['auth:sanctum', 'verified'])->get('/withdraw/{id}',[WithdrawController::class,'withdrawItem'])->name('withdraw-item');
Route::middleware(['auth:sanctum', 'verified'])->get('/withdraw/detail/{id}',[WithdrawController::class,'withdrawDetail'])->name('withdraw-item');
Route::middleware(['auth:sanctum', 'verified'])->post('/admin/print/request/{id}',[WithdrawController::class,'adminPrint'])->name('admin-print');
Route::middleware(['auth:sanctum', 'verified'])->get('/read/withdrawal', [WithdrawController::class,'readWithdraw'])->name("read-withdraw");

//admin controller routes
Route::middleware(['auth:sanctum', 'verified'])->get('/withdraw/notification',[AdminController::class,'withdraw'])->name('withdraw-notice');
Route::middleware(['auth:sanctum', 'verified'])->get('/count/warehouse',[AdminController::class,'warehouse'])->name('count-warehouse');
Route::middleware(['auth:sanctum', 'verified'])->get('/count/category',[AdminController::class,'category'])->name('count-warehouse');
Route::middleware(['auth:sanctum', 'verified'])->get('/count/item',[AdminController::class,'item'])->name('count-item');
Route::middleware(['auth:sanctum', 'verified'])->get('/count/department',[AdminController::class,'department'])->name('count-dep');
Route::middleware(['auth:sanctum', 'verified'])->get('/count/user',[AdminController::class,'user'])->name('count-user');
Route::middleware(['auth:sanctum', 'verified'])->get('/profile/show/{id}',[AdminController::class,'profile'])->name('profile-show');
Route::middleware(['auth:sanctum', 'verified'])->post('/update/profile/{id}',[AdminController::class,'update'])->name('update-profile');
Route::middleware(['auth:sanctum', 'verified'])->post('/update/password',[AdminController::class,'password'])->name('update-password');
Route::middleware(['auth:sanctum', 'verified'])->get('/assign/head/{id}',[AdminController::class,'head'])->name('assign-head');
Route::middleware(['auth:sanctum', 'verified'])->post('/upload/profile/{id}',[AdminController::class,'photo'])->name('upload-profile');
//search controller
Route::middleware(['auth:sanctum', 'verified'])->post('/search/withdraw/',[SearchController::class,'withdrawSearch'])->name('withdraw-search');
Route::middleware(['auth:sanctum', 'verified'])->post('/admin/search/item',[SearchController::class,'itemSearch'])->name('item-search');
Route::middleware(['auth:sanctum', 'verified'])->post('/head/search/item',[SearchController::class,'headSearch'])->name('head-search');
Route::middleware(['auth:sanctum', 'verified'])->post('/keeper/search/items',[SearchController::class,'keeperSearch'])->name('keeper-search');
Route::middleware(['auth:sanctum', 'verified'])->post('/clerk/search/items',[SearchController::class,'clerkSearch'])->name('clerk-search');
Route::middleware(['auth:sanctum', 'verified'])->post('/admin/search/employee',[SearchController::class,'empSearch'])->name('emp-search');
Route::middleware(['auth:sanctum', 'verified'])->post('/admin/search/user',[SearchController::class,'userSearch'])->name('user-search');
//mail controller
Route::middleware(['auth:sanctum', 'verified'])->get('/send/mail',[MailController::class,'sendMail'])->name('send-mail');
