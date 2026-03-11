<x-layout>
    <form action="/register" method="POST">
        @csrf

        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4 mx-auto">
        <legend class="fieldset-legend font-bold font-l">Register</legend>

        <label class="label">Name</label>
        <input class="input" name="name" placeholder="Your name" required />

        <label class="label">Email</label>
        <input type="email" name="email" class="input" placeholder="Your Email" required/>


        <label class="label">Password</label>
        <input type="password" name="password" class="input" placeholder="Your Password" required />

        <button class="btn btn-secondary mt-4">Register</button>
        </fieldset>
    </form>
</x-layout>
