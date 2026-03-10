<x-layout>

    <form method="POST" action="/ideas/{{$idea->id}}" >
        @csrf
        @method('PATCH')
        <div class="col-span-full">
          <label for="idea" class="text-bold">Edit</label>
          <div class="mt-2">
            <textarea id="idea" name="description" rows="3" class="textarea w-full"> {{$idea->description}}</textarea>
          </div>
          <p class="mt-3 text-sm/6 text-gray-400">Write an idea.</p>
        </div>

        <x-forms.error name='description'/>



        <div class="mt-6 flex items-center gap-x-6">
            <button type="submit" class="btn btn-primary">Update</button>


        <button type="submit"
            form="delete-idea-form"
            class="btn btn-error">Delete
        </button>

        </div>
    </form>

    <form id="delete-idea-form" method="POST" action="/ideas/{{$idea->id}}" >
        @csrf
        @method('DELETE')
    </form>

</x-layout>
