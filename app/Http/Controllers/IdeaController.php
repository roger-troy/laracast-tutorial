<?php

namespace App\Http\Controllers;

use App\Http\Requests\IdeaRequest;
use App\Models\Idea;
use App\Notifications\IdeaPublished;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class IdeaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //$ideas = session()->get('ideas',[]);

        //$ideas= DB::table('ideas')->get();

        //$ideas = Idea::where('state', 'N/A')->get();

        // $ideas = Idea::query()
        //     ->when(request('state'), function($query, $state) {
        //         $query->where('state', $state);
        //     })
        //     ->get();


        //$ideas = Idea::all();
        // $ideas = Idea::query()->where([
        //     'user_id'=> Auth::id(),
        // ])->get();

        $ideas = Auth::user()->ideas;




        //dd($ideas);
        //return $ideas[0]->description;
        //return $ideas;

        return view('ideas.index', [
        'ideas' => $ideas

        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //Gate::authorize('create',Idea::class);
        return view('ideas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(IdeaRequest $request)
    {
        //$idea = request('idea');
        //session()->push('ideas', $idea);

        //$request->validate([
        //    'description'=>['required', 'min:10'] //Laravel Validation Rules
        //]);


        $idea = Auth::user()->ideas()->create([

            'description' => request('description'),
            'state' => 'N/A',
            'user_id' => Auth::id()

        ]);

        //notify user
        Auth::user()->
        notify(new IdeaPublished($idea));

        return redirect('ideas'); //Redirect back to home

    }

    /**
     * Display the specified resource.
     */
    public function show(Idea $idea)
    {

        Gate::authorize('update', $idea);


        return view('ideas.show', [
        'idea' => $idea
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Idea $idea)
    {
        return view('ideas.edit', [
        'idea' => $idea
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(IdeaRequest $request, Idea $idea)
    {
        Gate::authorize('update', $idea);

        $idea->update([
            'description' => request('description')
        ]);

        return redirect("/ideas/{$idea->id}");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Idea $idea)
    {
        $idea->delete();
        return redirect('ideas'); //Redirect back to home
    }
}
