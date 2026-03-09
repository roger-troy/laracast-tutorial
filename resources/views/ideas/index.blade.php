<x-layout>

    @if($ideas->count())
        <div>
            <h2>Your Ideas</h2>
            @foreach($ideas as $idea)
                <li>
                    <a href="/ideas/{{$idea->id}}" class="text-sm">{{$idea->description}}
                    </a>
                </li>
            @endforeach
        </div>

    @else
        <p>
            No Ideas Yet
        </p>
    @endif

    <a href="/ideas/create" class="text-sm underline">
        Create
    </a>




</x-layout>
