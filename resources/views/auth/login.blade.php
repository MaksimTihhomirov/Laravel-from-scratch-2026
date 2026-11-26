<x-layout title="Log In">

    <form action="/login" method="POST">

        @csrf

        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4 mx-auto">

            <legend class="fieldset-legend">Log In</legend>

            <label class="label" for="email">Email</label>

            <input class="input"
                   type="email"
                   id="email"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="Your Email"
                   required />

            @error('email')
                <p class="text-error">{{ $message }}</p>
            @enderror

            <label class="label" for="password">Password</label>

            <input class="input"
                   type="password"
                   id="password"
                   name="password"
                   placeholder="Password"
                   required />

            @error('password')
                <p class="text-error">{{ $message }}</p>
            @enderror

            <button class="btn btn-neutral mt-4">
                Log In
            </button>

        </fieldset>

    </form>

</x-layout>