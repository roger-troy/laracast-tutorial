{{-- <div class="card w-96 bg-primary-100 card-sm shadow-sm mx-auto">
    <div class="card-body">
        <h2 class="card-title">
            <a {{$attributes->merge([])}}>Card </a>
        </h2>
        <p>{{$slot}}</p>
    </div>
</div> --}}

<div class="card bg-primary text-primary-content w-96 mt-5 p-1">
    <a {{$attributes->merge([])}}>
    <div class="card-body">
        {{$slot}}
    </p>
    </div>
    </a>
</div>
