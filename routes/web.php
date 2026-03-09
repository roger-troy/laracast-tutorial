<?php

use App\Http\Controllers\IdeaController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Laravel\Mcp\Request;
use App\Models\Idea;

// Route::get('/', function () {
//     return view('hi');
// });

// Route::get('about', function () {
// 	return view('about');
// });

// Route::get('contact', function () {
// 	return view('contact');
// });

Route::view('/','hi');
Route::view('about','about');
Route::view('contact','contact');



Route::get('form', function() {
    return view('form', [
    'greeting' => 'Hello World',
    'person' => request('person', 'John')
    ]);

});


Route::get('ideas', [IdeaController::class, 'index']);
Route::get('ideas/create', [IdeaController::class, 'create']);
Route::get('ideas/{idea}', [IdeaController::class, 'show']);
Route::get('ideas/{idea}/edit', [IdeaController::class, 'edit']);
Route::patch('ideas/{idea}', [IdeaController::class, 'update']);
Route::post('ideas', [IdeaController::class, 'store']);
Route::delete('ideas/{idea}', [IdeaController::class, 'destroy']);


// //Show
// Route::get('ideas/{id}', function($id) {
//     //dd($id);

//     //$ideas = Idea::all();
//     //$ideas = Idea::where('id', $id)->get();
//     $ideas = Idea::findOrFail($id);



//     return view('ideas.show', [
//     'ideas' => $ideas

//     ]);
// });

Route::get('tasks', function() {
    return view('tasks', [
        'tasks' => [
            'Task 1',
            'Task 2',
            'Task 3',

        ],

        'notasks' => [
        ]

    ]);

});

Route::get('/delete-all', function() {

    Idea::truncate();

    return redirect('ideas'); //Redirect back to home

});
