<?php

use App\Http\Controllers\Auth\RegisterUserController;
use App\Http\Controllers\Auth\SessionsController;
use App\Http\Controllers\IdeaController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Laravel\Mcp\Request;
use App\Models\Idea;
use Illuminate\Support\Facades\Gate;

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

Route::middleware('auth')->group(function(){

    Route::get('ideas', [IdeaController::class, 'index'])->middleware('auth');
    Route::get('ideas/create', [IdeaController::class, 'create']);
    Route::get('ideas/{idea}', [IdeaController::class, 'show'])->name('idea.show');
    Route::get('ideas/{idea}/edit', [IdeaController::class, 'edit']);
    Route::patch('ideas/{idea}', [IdeaController::class, 'update']);
    Route::post('ideas', [IdeaController::class, 'store']);
    Route::delete('ideas/{idea}', [IdeaController::class, 'destroy']);

    Route::delete('logout', [SessionsController::class, 'destroy']);
});


Route::middleware('guest')->group(function(){

Route::get('register', [RegisterUserController::class, 'create'])->middleware('guest');
Route::post('register', [RegisterUserController::class, 'store']);

Route::get('login', [SessionsController::class, 'create'])->name('login');
Route::post('login', [SessionsController::class, 'store']);
});

Route::get('/admin', function() {
    Gate::authorize('view-admin');
    return 'private area';

});//->can('view-admin');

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
