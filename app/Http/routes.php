<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the controller to call when that URI is requested.
|
*/

Route::get('/', 'TaskController@index');
Route::resource('api/tasks', 'TaskController');
Route::post('api/tasks/reorder', 'TaskController@reorder');
Route::get('api/projects', 'ProjectController@index');
Route::post('api/projects', 'ProjectController@store');