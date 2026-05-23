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
    $tasks = DB::table( table: 'tasks')->get();

    return view('tasks', compact('tasks'));
});

Route::post('create', function(){

    $task_name = $_POST['name'];
    DB::table(table: 'tasks')->insert(values: ['name'=> $task_name]);

    return redirect()->back();
});
Route::post('delete/{id}', function($id){
    DB::table('tasks')->where('id', $id)->delete();

    return redirect()->back();

});
Route::get('edit/{id}', function($id){
  $task = DB::table('tasks')->where('id', $id)->first();
  $tasks = DB::table('tasks')->get();
  return view('tasks', compact('tasks', 'task'));
});
Route::post('update', function(){
    $id = $_POST['id'];

DB::table('tasks')->where('id','=', $id)->update(['name' => $_POST['name'] ]);

return redirect(to: 'tasks');
});
