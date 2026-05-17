 <?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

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

Route::get('tasks', function(){
    return view(view: 'tasks');
});

Route::post('create', function(){

    $task_name = $_POST['name'];
    DB::table(table: 'tasks')->insert(values: ['name'=> $task_name]);

    return view(view: 'tasks');
});
