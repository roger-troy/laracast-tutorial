<x-layout>

    @if($ideas->count())
        <div class="mx-auto">
            <h1 class="font-bold">Your Ideas</h1>
            <ul class="mt-6 grid grid-cols-2 gap-x-6 gap-y-4">
                @foreach($ideas as $idea)
                    <x-idea-card href="/ideas/{{$idea->id}}" class="hover:text-slate-50">
                            <h2 class="card-title">
                            Idea {{$idea->id}}
                            </h2>
                            <p>{{$idea->description}}</p>

                    </x-idea-card>
                @endforeach
            </ul>
        </div>

    @else
        <p>
            No Ideas Yet
        </p>
    @endif

    <a href="/ideas/create" class="btn btn-primary mt-5">
        Create
    </a>







</x-layout>
