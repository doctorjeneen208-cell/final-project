<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Task;

class TaskController extends Controller
{
    public function index(){

       // $tasks = DB::table( table: 'tasks')->get();
        $tasks = Task::all();

    return view('tasks', compact('tasks'));

    }


   public function create(Request $request)
{
    //DB::table(table: 'tasks')->insert(values: ['name'=> $task_name]);
    $request->validate([
        'name' => 'required|max:10'
    ],[
        'name.required' => 'Task name is required.',
        'name.max' => 'Task name must not exceed 10 characters.'
    ]);

    $task = new Task;
    $task->name = $request->name;
    $task->save();

    return redirect()->back();
}

    public function destroy($id){
         DB::table('tasks')->where('id', $id)->delete();

    return redirect()->back();

    }

    public function edit($id){
         $task = DB::table('tasks')->where('id', $id)->first();
         $tasks = DB::table('tasks')->get();
         return view('tasks', compact('tasks', 'task'));

    }


public function update(Request $request, $id)
{
      //DB::table('tasks')->where('id','=', $id)->update(['name' => $_POST['name'] ]);
    $request->validate([
        'name' => 'required|max:10'
    ],[
        'name.required' => 'Task name is required.',
        'name.max' => 'Task name must not exceed 10 characters.'
    ]);

    DB::table('tasks')
        ->where('id', $id)
        ->update([
            'name' => $request->name
        ]);

    return redirect('tasks');
}


}
