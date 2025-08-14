<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\AboutController;
use App\Http\Controllers\FronTController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HeroController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\ServicesController;
use Symfony\Component\HttpFoundation\ServerBag;
use App\Http\Controllers\SkillsController;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\BlogsController;
use App\Http\Controllers\ContactController;

/*
---------------------------------------------------------- 
---------------------Contact Route--------------------------
----------------------------------------------------------
*/
Route::group(['middleware'=>'admin'],function(){
    Route::get('contact/list', [ContactController::class, 'list']);
    Route::get('contact/create', [ContactController::class, 'create']);
    Route::post('contact/insert', [ContactController::class, 'insert']);
    Route::get('contact/delete/{id}', [ContactController::class, 'delete']);
    Route::get('contact/edite/{id}', [ContactController::class, 'edite']);
    Route::post('contact/update/{id}', [ContactController::class, 'update']);
});
/*
---------------------------------------------------------- 
---------------------Blogs Route--------------------------
----------------------------------------------------------
*/
Route::group(['middleware'=>'admin'],function(){
    Route::get('blogs/list', [BlogsController::class, 'list']);
    Route::get('blogs/create', [BlogsController::class, 'create']);
    Route::post('blogs/insert', [BlogsController::class, 'insert']);
    Route::get('blogs/delete/{id}', [BlogsController::class, 'delete']);
    Route::get('blogs/edite/{id}', [BlogsController::class, 'edite']);
    Route::get('blogs/status/{id}', [BlogsController::class, 'status']);
    Route::post('blogs/update/{id}', [BlogsController::class, 'update']);
});
/*
---------------------------------------------------------- 
---------------------Projects Route--------------------------
----------------------------------------------------------
*/
Route::group(['middleware'=>'admin'],function(){
    Route::get('projects/list', [ProjectsController::class, 'list']);
    Route::get('projects/create', [ProjectsController::class, 'create']);
    Route::post('projects/insert', [ProjectsController::class, 'insert']);
    Route::get('projects/delete/{id}', [ProjectsController::class, 'delete']);
    Route::get('projects/edite/{id}', [ProjectsController::class, 'edite']);
    Route::get('projects/status/{id}', [ProjectsController::class, 'status']);
    Route::post('projects/update/{id}', [ProjectsController::class, 'update']);
});
/*
---------------------------------------------------------- 
---------------------Skills Route--------------------------
----------------------------------------------------------
*/
Route::group(['middleware'=>'admin'],function(){
    Route::get('skills/list', [SkillsController::class, 'list']);
    Route::get('skills/create', [SkillsController::class, 'create']);
    Route::post('skills/insert', [SkillsController::class, 'insert']);
    Route::get('skills/status/{id}', [SkillsController::class, 'status']);
    Route::get('skills/delete/{id}', [SkillsController::class, 'delete']);
    Route::get('skills/edite/{id}', [SkillsController::class, 'edite']);
    Route::post('skills/update/{id}', [SkillsController::class, 'update']);
});
/*
---------------------------------------------------------- 
---------------------Services Route--------------------------
----------------------------------------------------------
*/
Route::group(['middleware'=>'admin'],function(){
    Route::get('services/list', [ServicesController::class, 'list']);
    Route::get('services/create', [ServicesController::class, 'create']);
    Route::post('services/insert', [ServicesController::class, 'insert']);
    Route::get('services/status/{id}', [ServicesController::class, 'status']);
    Route::get('services/delete/{id}', [ServicesController::class, 'delete']);
    Route::get('services/edite/{id}', [ServicesController::class, 'edite']);
    Route::post('services/update/{id}', [ServicesController::class, 'update']);
});
/*
---------------------------------------------------------- 
---------------------Resume Route--------------------------
----------------------------------------------------------
*/
Route::group(['middleware'=>'admin'],function(){

    Route::get('resume/list', [ResumeController::class, 'list']);
    Route::get('resume/create', [ResumeController::class, 'create']);
    Route::post('resume/insert', [ResumeController::class, 'insert']);
    Route::get('resume/delete/{id}', [ResumeController::class, 'delete']);
    Route::get('resume/edite/{id}', [ResumeController::class, 'edite']);
    Route::post('resume/update/{id}', [ResumeController::class, 'update']);
    Route::get('resume/status/{id}', [ResumeController::class, 'status']);

});
/*
---------------------------------------------------------- 
---------------------User Route--------------------------
----------------------------------------------------------
*/
Route::group(['middleware'=>'admin'],function(){
    Route::get('user/list', [UserController::class, 'list']);
    Route::get('user/create', [UserController::class, 'create']);
    Route::post('user/insert', [UserController::class, 'insert']);
    Route::get('user/status/{id}', [UserController::class, 'status']);
    Route::get('user/delete/{id}', [UserController::class, 'delete']);
    Route::get('user/edite/{id}', [UserController::class, 'edite']);
    Route::post('user/update/{id}', [UserController::class, 'update']);
});
/*
---------------------------------------------------------- 
---------------------About Route--------------------------
----------------------------------------------------------
*/
Route::group(['middleware'=>'admin'],function(){
    Route::get('about/list', [AboutController::class , 'list']);
    Route::get('about/create', [AboutController::class , 'create']);
    Route::post('about/insert', [AboutController::class , 'insert']);
    Route::get('about/status/{id}', [AboutController::class, 'status']);
    Route::get('about/delete/{id}', [AboutController::class, 'delete']);
    Route::get('about/edite/{id}', [AboutController::class, 'edite']);
    Route::post('about/update/{id}', [AboutController::class, 'update']);
});
/*
---------------------------------------------------------- 
---------------------Hero Route--------------------------
----------------------------------------------------------
*/
Route::group(['middleware'=>'admin'],function(){
    Route::get('hero/list', [HeroController::class, 'list']);
    Route::get('hero/create', [HeroController::class, 'create']);
    Route::post('hero/insert', [HeroController::class, 'insert']);
    Route::get('hero/status/{id}', [HeroController::class, 'status']);
    Route::get('hero/delete/{id}', [HeroController::class, 'delete']);
    Route::get('hero/edite/{id}', [HeroController::class, 'edite']);
    Route::post('hero/update/{id}', [HeroController::class, 'update']);
});
/*
---------------------------------------------------------- 
---------------------Admin Route--------------------------
----------------------------------------------------------
*/
Route::get('admin/index', [AdminController::class, 'index']);
Route::get('login', [AdminController::class, 'login']);
Route::post('login', [AdminController::class, 'user_login']);
Route::get('logout', [AdminController::class, 'logout']);
Route::get('signin', [AdminController::class, 'signin']);


/*
---------------------------------------------------------- 
---------------------Front Route--------------------------
----------------------------------------------------------
*/

    Route::get('frontend/index', [FronTController::class, 'index']);
    Route::get('frontend/single/{id}', [FronTController::class, 'single']);
    Route::post('insert', [FronTController::class, 'insert']);
    Route::get('message/list', [FronTController::class, 'message_list']);
    Route::get('message/delete/{id}', [FronTController::class, 'delete']);
    Route::post('comments_insert', [FronTController::class, 'comments_insert']);
    Route::get('comment/list', [FronTController::class, 'comment_list']);
    Route::get('comment_delete/{id}', [FronTController::class, 'comment_delete']);
