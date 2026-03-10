<x-layout>
    <div class="card bg-neutral p-6 mt-2">
        <h2 class="card-title">Idea {{$idea->id}}</h2>

        @if($idea->count())
            <div>
                {{$idea->description}}
            </div>
        @endif


        <div class="mt-6">
            <a href="/ideas/{{$idea->id}}/edit"
                class="btn btn-primary">
                Edit
            </a>
        </div>
    </div>

    <x-idea-card href="/ideas/{{$idea->id}}" class="m-2">
         <h2 class="card-title">
        Card Sample
        </h2>
        <p>Related Card Example</p>

    </x-idea-card>






</x-layout>
