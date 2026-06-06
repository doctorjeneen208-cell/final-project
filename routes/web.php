 <?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;


Route::get('/',  function()  {
    return view('welcome');
});

Route::get('/about', function() {
    $name = 'Jeneen';
      $departments = [
        '1' => 'Tichnical',
        '2' => 'Financial',
        '3' => 'Sales',
    ];
   // return view('about',['name' => $name]);
   // return view('about')->with(key: 'name',value:  $name);
    return view('about', data: compact( 'name', 'departments'));
});
Route::post('/about', function() {
    $name = $_POST['name'];

    $departments = [
        '1' => 'Tichnical',
        '2' => 'Financial',
        '3' => 'Sales',
    ];
    return view(view: 'about', data: compact('name', 'departments'));
});

Route::get('tasks', [TaskController::class , 'index']);

Route::post('create', [TaskController::class , 'create']);


Route::post('delete/{id}', [TaskController::class , 'destroy']);

Route::get('edit/{id}', [TaskController::class , 'edit']);


Route::put('update/{id}', [TaskController::class , 'update']);

Route::get('app' , function(){
    return view('layouts.app');
});

Route::get('users', [UserController::class, 'index']);

Route::post('user/create', [UserController::class, 'create']);

Route::post('user/delete/{id}', [UserController::class, 'delete']);

Route::get('/user/edit/{id}', [UserController::class, 'edit']);

Route::post('user/update', [UserController::class, 'update']);
