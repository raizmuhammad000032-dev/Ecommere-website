<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\MyController;
use App\Http\Controllers\FrontEndController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\CetagoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\InstagramController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\DescriptionController;
use App\Http\Controllers\OurservicesController;
use League\CommonMark\Extension\FrontMatter\FrontMatterParser;

 Route::group(['middleware'=>'user2'], function(){
    Route::get('admin/ourservices/list',[OurservicesController::class, 'list']);
    Route::get('admin/ourservices/create',[OurservicesController::class, 'create']);
    Route::post('admin/ourservices/insert',[OurservicesController::class, 'insert']);
    Route::get('admin/ourservices/delete/{id}',[OurservicesController::class, 'delete']);
    Route::get('admin/ourservices/edite/{id}',[OurservicesController::class, 'edite']);
    Route::post('admin/ourservices/update/{id}', [OurservicesController::class , 'update']);
 });
 /*
|--------------------------------------------------------------------------
|                      services  Routes End
|--------------------------------------------------------------------------
*/
 /*
|--------------------------------------------------------------------------
|                      About description  Routes start here 
|--------------------------------------------------------------------------
*/
 Route::group(['middleware'=>'user2'], function(){
    Route::get('admin/aboutdescription/create', [DescriptionController::class , 'create']);
    Route::get('admin/aboutdescription/list', [DescriptionController::class , 'list']);
    Route::post('admin/aboutdescription/insert', [DescriptionController::class , 'insert']);
    Route::get('admin/aboutdescription/edite/{id}', [DescriptionController::class , 'edite']);
    Route::get('admin/aboutdescription/delete/{id}', [DescriptionController::class , 'delete']);
    Route::post('admin/aboutdescription/update/{id}', [DescriptionController::class , 'update']);
 });
 /*
|--------------------------------------------------------------------------
|                      About description  Routes End
|--------------------------------------------------------------------------
*/
 /*
|--------------------------------------------------------------------------
|                     Team   Routes start here
|--------------------------------------------------------------------------
*/
 Route::group(['middleware'=>'user2'], function(){
    Route::get('admin/ourteam/list',[TeamController::class, 'list']);
    Route::get('admin/ourteam/create',[TeamController::class, 'create']);
    Route::post('admin/ourteam/insert',[TeamController::class, 'insert']);
    Route::get('admin/ourteam/delete/{id}',[TeamController::class, 'delete']);
    Route::get('admin/ourteam/edite/{id}',[TeamController::class, 'edite']);
    Route::post('admin/ourteam/update/{id}',[TeamController::class, 'update']);
 });
 /*
|--------------------------------------------------------------------------
|                     Team   Routes End
|--------------------------------------------------------------------------
*/

 /*
|--------------------------------------------------------------------------
|                     about   Routes start here
|--------------------------------------------------------------------------
*/
 Route::group(['middleware'=>'user2'], function(){
    Route::get('admin/about/list', [AboutController::class, 'list']);
    Route::get('admin/about/create', [AboutController::class, 'create']);
    Route::post('admin/about/insert', [AboutController::class, 'insert']);
    Route::get('admin/about/delete/{id}', [AboutController::class, 'delete']);
    Route::get('admin/about/edite/{id}', [AboutController::class, 'edite']);
    Route::post('admin/about/update/{id}', [AboutController::class, 'update']);

 });
 /*
|--------------------------------------------------------------------------
|                     about   Routes End
|--------------------------------------------------------------------------
*/

 /*
|--------------------------------------------------------------------------
|                     setting   Routes start here 
|--------------------------------------------------------------------------
*/
Route::group(['middleware'=>'user2'], function(){
    Route::get('admin/setting/list',[SettingController::class,'list']);
    Route::get('admin/setting/create',[SettingController::class,'create']);
    Route::post('admin/setting/insert',[SettingController::class,'insert']);
    Route::get('admin/setting/edite/{id}',[SettingController::class,'edite']);
    Route::post('admin/setting/update/{id}',[SettingController::class,'update']);
    Route::get('admin/setting/delete/{id}',[SettingController::class,'delete']);
});

 /*
|--------------------------------------------------------------------------
|                     setting   Routes End
|--------------------------------------------------------------------------
*/

 /*
|--------------------------------------------------------------------------
|                     instagram   Routes start here 
|--------------------------------------------------------------------------
*/
 Route::group(['middleware'=>'user2'], function(){
    Route::get('admin/instagram/list',[InstagramController::class,'list']);
    Route::get('admin/instagram/create',[InstagramController::class,'create']);
    Route::post('admin/instagram/insert',[InstagramController::class,'insert']);
    Route::get('admin/instagram/delete/{id}',[InstagramController::class,'delete']);
    Route::get('admin/instagram/edite/{id}',[InstagramController::class,'edite']);
    Route::post('admin/instagram/update/{id}',[InstagramController::class,'update']);

 });
 /*
|--------------------------------------------------------------------------
|                     instagram   Routes End
|--------------------------------------------------------------------------
*/

 /*
|--------------------------------------------------------------------------
|                     blogs  Routes start here 
|--------------------------------------------------------------------------
*/
 Route::group(['middleware'=>'user2'], function(){
    Route::get('admin/blogs/list',[BlogController::class,'list']);
    Route::get('admin/blogs/create',[BlogController::class,'create']);
    Route::post('admin/blogs/insert',[BlogController::class,'insert']);
    Route::get('admin/blogs/edite/{id}',[BlogController::class,'edite']);
    Route::post('admin/blogs/update/{id}',[BlogController::class,'update']);
    Route::get('admin/blogs/delete/{id}',[BlogController::class, 'delete']);
 });
 /*
|--------------------------------------------------------------------------
|                     blogs  Routes End
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
|                     product  Routes start here 
|--------------------------------------------------------------------------
*/
 Route::group(['middleware'=>'user2'], function(){
    Route::get('admin/products/list',[ProductController::class, 'list']);
    Route::get('admin/products/product_detail/{id}',[ProductController::class, 'details']);
    Route::get('admin/products/detail_delete/{id}',[ProductController::class, 'detail_delete']);
    Route::get('admin/products/create',[ProductController::class, 'create']);
    // Route::post('admin/products/insert',[ProductController::class, 'insert']);
    Route::post('admin/products/insert',[ProductController::class, 'insert']);
    Route::get('admin/products/delete/{id}',[ProductController::class, 'delete']);
    Route::get('admin/products/edite/{id}',[ProductController::class, 'edite']);
    Route::post('admin/products/update/{id}',[ProductController::class, 'update']);
 });

/*
|--------------------------------------------------------------------------
|                     product  Routes End
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
|                        Cetagory start Routes
|--------------------------------------------------------------------------
*/
 Route::group(['middleware'=>'user2'], function(){
    Route::get('admin/cetagory/list',[CetagoryController::class,'list']);
    Route::post('admin/cetagory/insert',[CetagoryController::class,'insert']);
    Route::get('admin/cetagory/create',[CetagoryController::class,'create']);
    Route::get('admin/cetagory/edite/{id}',[CetagoryController::class,'edite']);
    Route::post('admin/cetagory/update/{id}',[CetagoryController::class,'update']);
    Route::get('admin/cetagory/delete/{id}',[CetagoryController::class,'delete']);
 });
/*
|--------------------------------------------------------------------------
|                        Cetagory e  Routes End
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
|                        Banner  Routes
|--------------------------------------------------------------------------
*/
 Route::group(['middleware'=>'user2'], function(){
// banner  route start here 
    Route::get('admin/banner/list',[BannerController::class,'list']);
    Route::get('admin/banner/create',[BannerController::class,'create']);
    Route::post('admin/banner/insert',[BannerController::class,'insert']);
    Route::get('admin/banner/delete/{id}',[BannerController::class,'delete']);
    Route::get('admin/banner/edite/{id}',[BannerController::class,'edite']);
    Route::post('admin/banner/update/{id}',[BannerController::class,'update']);
 });
// banner  route end here 

/*
|--------------------------------------------------------------------------
|                        Banner   Routes End
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
|                        Front  Routes
|--------------------------------------------------------------------------
*/
 Route::group(['middleware'=>'frontlogin'], function(){
    Route::get('frontend/index',[FrontEndController::class,'index']);
    Route::get('frontend/about',[FrontEndController::class,'about']);
    Route::post('insert',[FrontEndController::class,'insert']);
    Route::get('frontend/contact_us',[FrontEndController::class,'contact_us']);
    Route::get('frontend/checkout',[FrontEndController::class,'checkout']);
    Route::post('checkout',[FrontEndController::class,'check']);
    Route::get('frontend/service',[FrontEndController::class,'service']);
    Route::get('frontend/my_account',[FrontEndController::class,'my_account']);
    Route::get('frontend/cart',[FrontEndController::class,'cart']);
    Route::post('add_to_cart',[FrontEndController::class,'add_to_cart']);
    Route::get('item_remove/{id}',[FrontEndController::class,'remove_item']);
    Route::get('frontend/shop_detail/{id}',[FrontEndController::class,'shop_detail']);
    Route::get('frontend/shop',[FrontEndController::class,'shop']);
    Route::get('frontend/wishlist',[FrontEndController::class,'wishlist']);
 });    
    Route::get('tem_login', [FrontEndController::class, 'tem_login']);
    Route::post('tem_login', [FrontEndController::class, 'temp_login']);
    Route::get('temp_logout', [FrontEndController::class, 'logout']);
    Route::post('insert_user', [FrontEndController::class, 'insert_user']);
 
/*
|--------------------------------------------------------------------------
|                        Front  Routes End
|--------------------------------------------------------------------------
*/


Route::get('first',[StudentController::class,'abc']);
Route::get('two',[MyController::class,'users1']);
// user records start here
Route::get('user/add',[MyController::class, 'add']);
Route::post('user/insert',[MyController::class, 'insert']);
Route::get('user/list',[MyController::class,'list']);
Route::get('user/list',[MyController::class,'list']);
Route::get('user/delete/{id}',[MyController::class,'delete']);
Route::get('user/edite/{id}',[MyController::class,'edite']);
Route::post('user/update/{id}',[MyController::class,'update']);

/*
|--------------------------------------------------------------------------
|                        admin  Routes
|--------------------------------------------------------------------------
*/

Route::get('admin/message/list',[AdminController::class, 'messagelist']);
Route::get('login',[AdminController::class, 'login']);
Route::post('login',[AdminController::class, 'user_login']);
Route::get('forget',[AdminController::class, 'forget']);
Route::post('forget',[AdminController::class, 'forget_check']);
Route::get('newpassword',[AdminController::class, 'new_password']);
Route::post('password_update',[AdminController::class, 'passwordupdate']);
Route::get('logout',[AdminController::class, 'logout']);
Route::group(['prefix'=>'admin'], function(){

    Route::get('index',[AdminController::class,'index']);
    Route::group(['middleware'=>'user2','prefix'=>'user'], function(){
        
        Route::get('create',[AdminController::class,'create']);
        Route::post('insert',[AdminController::class, 'insert']);
        Route::get('list',[AdminController::class,'list']);
        Route::get('delete/{id}',[AdminController::class,'delete']);
        Route::get('edit/{id}',[AdminController::class,'edit']);
        Route::post('update/{id}',[AdminController::class,'update']);
    });
});

/*
|--------------------------------------------------------------------------
|                        Email sending   Routes
|--------------------------------------------------------------------------
*/
// Route::get('send-mail', function () {

   

//     $details = [

//         'title' => 'Mail from ItSolutionStuff.com',

//         'body' => 'This is for testing email using smtp'

//     ];

//     \Mail::to('riazmuhammad000032@gmail.com')->send(new \App\Mail\MyTestMail($details));

   

//     dd("Email is Sent.");

// });