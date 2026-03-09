<x-layout>


    @dump($tasks)

    @if (count($tasks))
    <p> Yes, we have <?= count($tasks)?> </p>
    @endif

    @foreach($tasks as $task)
    <li>{{$task}}</li>
    @endforeach

    @unless(count($notasks))
        <p>No no tasks</p>
    @endunless

    @forelse($tasks as $task)
        <li>{{$task}}</li>
    @empty
        <p>No tasks</p>
    @endforelse



</x-layout>
