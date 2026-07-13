<?php

use Illuminate\Support\Facades\Route;

use\App\Http\Controllers\FrontendController;
use\App\Http\Controllers\AdminController;
use\App\Http\Controllers\BannerController;
use\App\Http\Controllers\postController;
use\App\Http\Controllers\CategoryController;
use\App\Http\Controllers\ProductController;
use\App\Http\Controllers\AboutController;
use\App\Http\Controllers\TeamController;
use\App\Http\Controllers\Contactcontroller;
use\App\Http\Controllers\Ordercontroller;




                // the fronted area of rk brnad
                // ********-------**********
        Route::group(['prefix'=>'fronted'], function(){
                    
                    Route::get('index',[FrontendController::class,'index']);
                    Route::get('about',[FrontendController::class, 'about']); 
                    Route::get('shop',[frontendController::class,'shop']);
                    Route::get('shop_detail/{id}',[FrontendController::class,'shop_detail']);
                    Route::post('addtocart',[frontendController::class,'add_to_cart']);
                    Route::get('cart',[frontendController::class,'cart']);
                    Route::get('remove/{id}',[frontendController::class,'remove']);
                    Route::get('checkout',[frontendController::class,'checkout']);
                    Route::post('check',[frontendController::class,'check']);
                    Route::get('add_to_wish/{id}',[frontendController::class,'add_to_wish']);
                    Route::get('wishlist',[frontendController::class,'whishlist']);
                    Route::get('removewish/{id}',[frontendController::class,'removewish']);
                    Route::get('contact',[frontendController::class,'contact']);

                    Route::get('comment/{id}',[frontendController::class,'comment']);
                    Route::post('add_comment',[frontendController::class,'insertcomment']);
                    Route::get('deletecomment/{id}',[frontendController::class,'deletecomment']);
                    Route::get('category/{id}',[frontendController::class,'category']);

                    Route::get('post_comment/{id}',[frontendController::class,'add_post_comnt']);
                    Route::post('save_comment',[frontendController::class,'save_comnt']);
                    Route::get('postdelete/{id}',[frontendController::class,'postdelete']);

                    Route::get('fronted/like/{id}', [FrontController::class, 'like']);

                 
        });

            
                    // the templated fronted area is end 
                    // *********--------******
                //   ******************* backend area is start here***************
           Route::get('login',[AdminController:: class,'login']);
           Route::post('insertlogin',[AdminController:: class,'insertlog']);
           Route::get('forgot',[AdminController::class,'forgot']);
           Route::get('register',[AdminController::class,'register']);
           Route::post('insert',[AdminController::class,'userinsert']);

        Route::group(['middleware'=>'rkbrand'], function(){

        Route::group(['prefix'=>'admin'],function(){
               
                Route::group(['prefix'=>'inc'],function(){
                    Route::get('sidbar',[AdminController::class,'sidbar']);
                    Route::get('profile',[AdminController::class,'profile']);
                    Route::get('dashboard',[AdminController::class,'dashboard']);
                    Route::get('search',[AdminController::class,'search']);

                });

                Route::group(['prefix'=>'contact'],function(){
                        Route::post('insert',[contactController::class,'insert']);
                        Route::get('index',[contactController::class,'index']);
                        Route::get('edit/{id}',[contactController::class,'edit']);
                        Route::post('update/{id}',[contactController::class,'update']);
                        Route::get('delete/{id}',[contactController::class,'delete']);
                });

                Route::group(['prefix'=>'banner'] , function(){
                        Route::get('create',[BannerController::class,'create']);
                        Route::post('insert',[BannerController::class,'insert']);
                        Route::get('index',[BannerController::class,'index']);
                        Route::get('edit/{id}',[BannerController::class,'edit']);
                        Route::post('update/{id}' ,[BannerController::class,'update']);
                        Route::get('delete/{id}' ,[BannerController::class,'delete']);
                });
                Route::group(['prefix'=>'about'], function(){
                        Route::get('create',[AboutController::class,'create']);
                        Route::post('insert',[AboutController::class,'insert']);
                        Route::get('index',[AboutController::class, 'index']);
                        Route::get('edit/{id}',[AboutController::class, 'edit']);
                        Route::post('update/{id}',[AboutController::class, 'update']);
                        Route::get('delete/{id}',[AboutController::class, 'delete']);
                });
                Route::group(['prefix'=>'team'], function(){
                        Route::get('create',[TeamController::class,'create']);
                        Route::post('insert',[TeamController::class,'insert']);
                        Route::get('index',[TeamController::class, 'index']);
                        Route::get('edit/{id}',[TeamController::class, 'edit']);
                        Route::post('update/{id}',[TeamController::class, 'update']);
                        Route::get('delete/{id}',[TeamController::class, 'delete']);
                });
                Route::group(['prefix'=>'post'] , function(){
                        Route::get('create',[postController::class,'create']);
                        Route::post('insert',[postController::class,'insert']);
                        Route::get('index',[postController::class,'index']);
                        Route::get('edit/{id}',[postController::class,'edit']);
                        Route::post('update/{id}' ,[postController::class,'update']);
                        Route::get('delete/{id}' ,[postController::class,'delete']);
                });
                 
                Route::group(['prefix'=>'category'], function(){
                        Route::get('create',[categoryController::class,'create']);
                        Route::post('insert',[CategoryController::class,'insert']);
                        Route::get('/',[CategoryController::class,'index']);
                        Route::get('edit/{id}',[CategoryController::class,'edit']);
                        Route::post('update/{id}',[CategoryController::class,'update']);
                        Route::get('delete/{id}',[CategoryController::class,'delete']);
                });
                 
                Route::group(['prefix'=>'product'] ,function(){
                        Route::get('create',[ProductController::class,'create']);
                        Route::post('insert',[ProductController::class,'insert']);
                        Route::get('index',[ProductController::class,'index']);
                        Route::get('edit/{id}',[ProductController::class,'edit']);
                        Route::post('update/{id}' ,[ProductController::class,'update']);
                        Route::get('delete/{id}',[ProductController::class,'delete']);
                        Route::get('status/{id}',[ProductController::class, 'status']);
                        Route::get('detail/{id}',[ProductController::class, 'detail']);

                });
                Route::group(['prefix'=>'order'], function(){
                        Route::get('order',[OrderController::class,'order']);
                        Route::get('view/{id}',[OrderController::class,'view']);
                        Route::post('update/{id}',[OrderController::class,'update']);

                });
        });
});


